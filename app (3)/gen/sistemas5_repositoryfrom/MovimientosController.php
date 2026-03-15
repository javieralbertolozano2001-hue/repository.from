<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('sistemas5_repositoryfrom');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

header('Content-Type: application/json; charset=utf-8');
try {
    $res = ['success' => false, 'error' => 'Sin acción'];
    switch ($action) {

        // ====================================================================
        // 1. GUARDAR O ACTUALIZAR MOVIMIENTO COMPLETO
        //    Flujo: Encabezado → Detalles → Kardex → Asiento Contable
        // ====================================================================
        case 'guardar_movimiento_master':
            $db->executeSQL("START TRANSACTION");
            try {
                $encabezado = $input['encabezado'];
                $detalles   = $input['detalles'];

                // ── Sanitizar campos opcionales del encabezado ──
                $camposOpcionales = [
                    'tercero_id', 'resolucion_dian_id', 'prefijo',
                    'fecha_vencimiento', 'estado_dian', 'observaciones', 'consecutivo'
                ];
                foreach ($camposOpcionales as $campo) {
                    if (isset($encabezado[$campo]) && ($encabezado[$campo] === '' || $encabezado[$campo] === 'null')) {
                        $encabezado[$campo] = null;
                    }
                }

                $es_actualizacion = isset($encabezado['id']) && !empty($encabezado['id']);
                $idMovimiento     = 0;

                // ── MODO EDICIÓN ──────────────────────────────────────────
                if ($es_actualizacion) {
                    $idMovimiento = (int)$encabezado['id'];
                    unset($encabezado['id']);

                    $resEncabezado = $db->update('movimientos', ['id' => $idMovimiento], $encabezado);
                    if (!$resEncabezado['success']) {
                        throw new Exception("Error al actualizar encabezado: " . $resEncabezado['error']);
                    }

                    // Revertir todo lo generado por el movimiento anterior
                    $db->executeSQL("DELETE FROM kardex WHERE movimiento_detalle_id IN (SELECT id FROM movimientos_detalles WHERE movimiento_id = $idMovimiento)");
                    $db->executeSQL("DELETE FROM movimientos_detalles WHERE movimiento_id = $idMovimiento");
                    $db->executeSQL("DELETE FROM asientos_detalles WHERE asiento_id IN (SELECT id FROM asientos_contables WHERE movimiento_id = $idMovimiento)");
                    $db->executeSQL("DELETE FROM asientos_contables WHERE movimiento_id = $idMovimiento");

                // ── MODO CREACIÓN / CONVERSIÓN ────────────────────────────
                } else {
                    // AUTO-CONSECUTIVO
                    if (empty($encabezado['consecutivo'])) {
                        $prefijoBuscar = !empty($encabezado['prefijo']) ? addslashes($encabezado['prefijo']) : '';
                        $tipoIdBuscar  = (int)$encabezado['tipo_movimiento_id'];

                        $sqlConsec = $prefijoBuscar !== ''
                            ? "SELECT COALESCE(MAX(consecutivo), 0) + 1 AS sig FROM movimientos WHERE tipo_movimiento_id = $tipoIdBuscar AND prefijo = '$prefijoBuscar'"
                            : "SELECT COALESCE(MAX(consecutivo), 0) + 1 AS sig FROM movimientos WHERE tipo_movimiento_id = $tipoIdBuscar";

                        $resConsec = $db->executeSQL($sqlConsec);
                        $encabezado['consecutivo'] = (int)($resConsec['data'][0]['sig'] ?? 1);
                    }

                    $resEncabezado = $db->insert('movimientos', $encabezado);
                    if (!$resEncabezado['success']) {
                        throw new Exception("Error al guardar encabezado: " . $resEncabezado['error']);
                    }
                    $idMovimiento = (int)$db->executeSQL("SELECT LAST_INSERT_ID() AS id")['data'][0]['id'];
                }

                // ── Datos del tipo de movimiento (kardex + contable) ──────
                $tipoMovData = $db->executeSQL(
                    "SELECT naturaleza_stock, naturaleza_contable, afecta_costo_promedio, codigo_puc
                     FROM tipos_movimiento WHERE id = " . (int)$encabezado['tipo_movimiento_id']
                );
                $naturaleza         = $tipoMovData['data'][0]['naturaleza_stock']    ?? 'NEUTRO';
                $naturalezaContable = $tipoMovData['data'][0]['naturaleza_contable'] ?? null;
                $afectaCosto        = (int)($tipoMovData['data'][0]['afecta_costo_promedio'] ?? 0);
                $pucTipoId          = $tipoMovData['data'][0]['codigo_puc']           ?? null;

                // ── Acumuladores para el asiento contable ─────────────────
                $totalDebitoAsiento  = 0;
                $totalCreditoAsiento = 0;
                $lineasAsiento       = [];

                // ── LOOP DETALLES ─────────────────────────────────────────
                foreach ($detalles as $detalle) {
                    $detalle['movimiento_id'] = $idMovimiento;

                    // Lote y vencimiento
                    $lote_detalle  = (isset($detalle['lote'])             && trim($detalle['lote'])             !== '') ? trim($detalle['lote'])             : null;
                    $vence_detalle = (isset($detalle['fecha_vencimiento']) && trim($detalle['fecha_vencimiento']) !== '') ? trim($detalle['fecha_vencimiento']) : null;

                    // Quitar campos del frontend que NO van en movimientos_detalles
                    $camposExtra = [
                        'idFila', 'id_detalle_db', 'lote', 'fecha_vencimiento',
                        'nombre_producto', 'nombre_bodega',
                        'subtotal_bruto', 'descuento_valor', 'porcentaje_impuesto'
                    ];
                    foreach ($camposExtra as $ce) { unset($detalle[$ce]); }

                    $detalle['lote']             = $lote_detalle;
                    $detalle['fecha_vencimiento'] = $vence_detalle;

                    $resDetalle = $db->insert('movimientos_detalles', $detalle);
                    if (!$resDetalle['success']) {
                        throw new Exception("Error al guardar detalle de producto: " . $resDetalle['error']);
                    }
                    $idDetalle = (int)$db->executeSQL("SELECT LAST_INSERT_ID() AS id")['data'][0]['id'];

                    $cantMov  = floatval($detalle['cantidad']);
                    $precioU  = floatval($detalle['precio_unitario']);
                    $valorMov = floatval($detalle['subtotal']);       // neto sin impuesto
                    $impVal   = floatval($detalle['impuesto_valor']);
                    $totalLin = floatval($detalle['total_linea']);

                    // ── KARDEX ────────────────────────────────────────────
                    if ($naturaleza === 'ENTRADA' || $naturaleza === 'SALIDA') {

                        $saldoAnt = $db->executeSQL(
                            "SELECT saldo_cantidad, saldo_total_valor FROM kardex
                             WHERE producto_id = " . (int)$detalle['producto_id'] . "
                               AND bodega_id   = " . (int)$detalle['bodega_id'] . "
                             ORDER BY id DESC LIMIT 1"
                        );
                        $saldoAntCant  = !empty($saldoAnt['data']) ? floatval($saldoAnt['data'][0]['saldo_cantidad'])    : 0;
                        $saldoAntValor = !empty($saldoAnt['data']) ? floatval($saldoAnt['data'][0]['saldo_total_valor']) : 0;

                        if ($naturaleza === 'ENTRADA') {
                            $nuevoSaldoCant  = $saldoAntCant  + $cantMov;
                            $nuevoSaldoValor = $saldoAntValor + $valorMov;
                        } else {
                            $nuevoSaldoCant  = $saldoAntCant  - $cantMov;
                            $nuevoSaldoValor = $saldoAntValor - $valorMov;
                        }
                        $nuevoCosto = $nuevoSaldoCant > 0 ? round($nuevoSaldoValor / $nuevoSaldoCant, 6) : 0;

                        $resKardex = $db->insert('kardex', [
                            'producto_id'           => (int)$detalle['producto_id'],
                            'bodega_id'             => (int)$detalle['bodega_id'],
                            'lote'                  => $lote_detalle,
                            'fecha_vencimiento'     => $vence_detalle,
                            'movimiento_detalle_id' => $idDetalle,
                            'fecha'                 => $encabezado['fecha_emision'],
                            'tipo_accion'           => $naturaleza,
                            'cantidad_mov'          => $cantMov,
                            'costo_unitario_mov'    => $precioU,
                            'costo_total_mov'       => $valorMov,
                            'saldo_cantidad'        => $nuevoSaldoCant,
                            'saldo_costo_unitario'  => $nuevoCosto,
                            'saldo_total_valor'     => $nuevoSaldoValor,
                        ]);
                        if (!$resKardex['success']) {
                            throw new Exception("Error al registrar Kardex: " . ($resKardex['error'] ?? ''));
                        }

                        // Actualizar costos en el producto si el tipo lo indica
                        if ($afectaCosto && $naturaleza === 'ENTRADA') {
                            $db->update('productos', ['id' => (int)$detalle['producto_id']], [
                                'costo_promedio_global' => round($nuevoCosto, 4),
                                'ultimo_costo_compra'   => $precioU,
                            ]);
                        }
                    }

                    // ── PREPARAR LÍNEAS CONTABLES ─────────────────────────
                    // Solo si el tipo de movimiento tiene PUC asignado
                    if (!empty($pucTipoId) && $naturaleza !== 'NEUTRO') {

                        // Línea principal: inventario / costo / ingreso
                        if ($naturalezaContable === 'DEBITO') {
                            $totalDebitoAsiento += $valorMov;
                            $lineasAsiento[] = [
                                'puc_id'        => (int)$pucTipoId,
                                'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                'debito'        => round($valorMov, 2),
                                'credito'       => 0,
                                'base_gravable' => round($valorMov, 2),
                            ];
                        } else {
                            $totalCreditoAsiento += $valorMov;
                            $lineasAsiento[] = [
                                'puc_id'        => (int)$pucTipoId,
                                'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                'debito'        => 0,
                                'credito'       => round($valorMov, 2),
                                'base_gravable' => round($valorMov, 2),
                            ];
                        }

                        // Línea de IVA (si hay impuesto)
                        if ($impVal > 0) {
                            // Buscar cuenta IVA según tipo: 2408 (generado ventas) o 2367 (retenido)
                            $codigoIva  = ($naturalezaContable === 'CREDITO') ? '2408%' : '2408%';
                            $pucIvaRes  = $db->executeSQL("SELECT id FROM puc WHERE codigo LIKE '$codigoIva' LIMIT 1");

                            if (!empty($pucIvaRes['data'])) {
                                $pucIvaId = (int)$pucIvaRes['data'][0]['id'];
                                if ($naturalezaContable === 'DEBITO') {
                                    // Compra: IVA descontable (débito)
                                    $totalDebitoAsiento += $impVal;
                                    $lineasAsiento[] = [
                                        'puc_id'        => $pucIvaId,
                                        'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                        'debito'        => round($impVal, 2),
                                        'credito'       => 0,
                                        'base_gravable' => round($valorMov, 2),
                                    ];
                                } else {
                                    // Venta: IVA generado (crédito)
                                    $totalCreditoAsiento += $impVal;
                                    $lineasAsiento[] = [
                                        'puc_id'        => $pucIvaId,
                                        'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                        'debito'        => 0,
                                        'credito'       => round($impVal, 2),
                                        'base_gravable' => round($valorMov, 2),
                                    ];
                                }
                            }
                        }
                    }
                } // fin foreach detalles

                // ── ASIENTO CONTABLE FINAL ────────────────────────────────
                if (!empty($pucTipoId) && $naturaleza !== 'NEUTRO' && count($lineasAsiento) > 0) {

                    $totalPagar = floatval($encabezado['total_pagar'] ?? 0);

                    // Contrapartida automática: Cuentas por Pagar (2205) o por Cobrar (1305)
                    $codigoContra = ($naturalezaContable === 'DEBITO') ? '2205%' : '1305%';
                    $pucContraRes = $db->executeSQL("SELECT id FROM puc WHERE codigo LIKE '$codigoContra' LIMIT 1");

                    if (!empty($pucContraRes['data'])) {
                        $pucContraId = (int)$pucContraRes['data'][0]['id'];

                        if ($naturalezaContable === 'DEBITO') {
                            // Compra → contrapartida en crédito (deuda con proveedor)
                            $totalCreditoAsiento += $totalPagar;
                            $lineasAsiento[] = [
                                'puc_id'        => $pucContraId,
                                'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                'debito'        => 0,
                                'credito'       => round($totalPagar, 2),
                                'base_gravable' => round($totalPagar, 2),
                            ];
                        } else {
                            // Venta → contrapartida en débito (lo que nos deben)
                            $totalDebitoAsiento += $totalPagar;
                            $lineasAsiento[] = [
                                'puc_id'        => $pucContraId,
                                'tercero_id'    => !empty($encabezado['tercero_id']) ? (int)$encabezado['tercero_id'] : null,
                                'debito'        => round($totalPagar, 2),
                                'credito'       => 0,
                                'base_gravable' => round($totalPagar, 2),
                            ];
                        }
                    }

                    // Insertar cabecera del asiento
                    $concepto = !empty($encabezado['observaciones'])
                        ? $encabezado['observaciones']
                        : 'Mov. #' . $idMovimiento . ' · ' . ($encabezado['tipo_movimiento_id'] ?? '');

                    $resAsiento = $db->insert('asientos_contables', [
                        'empresa_id'    => $encabezado['empresa_id'] ?? 1,
                        'movimiento_id' => $idMovimiento,
                        'nomina_id'     => null,
                        'fecha'         => $encabezado['fecha_emision'],
                        'concepto'      => $concepto,
                        'total_debito'  => round($totalDebitoAsiento,  2),
                        'total_credito' => round($totalCreditoAsiento, 2),
                        'estado'        => 'ACTIVO',
                    ]);
                    if (!$resAsiento['success']) {
                        throw new Exception("Error al crear asiento contable: " . ($resAsiento['error'] ?? ''));
                    }
                    $idAsiento = (int)$db->executeSQL("SELECT LAST_INSERT_ID() AS id")['data'][0]['id'];

                    // Insertar líneas del asiento
                    foreach ($lineasAsiento as $linea) {
                        $linea['asiento_id'] = $idAsiento;
                        $resLinea = $db->insert('asientos_detalles', $linea);
                        if (!$resLinea['success']) {
                            throw new Exception("Error al crear línea contable: " . ($resLinea['error'] ?? ''));
                        }
                    }
                }

                $db->executeSQL("COMMIT");
                $res = [
                    'success'           => true,
                    'id'                => $idMovimiento,
                    'consecutivo'       => $encabezado['consecutivo'],
                    'asiento_generado'  => (!empty($pucTipoId) && $naturaleza !== 'NEUTRO'),
                ];

            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 2. OBTENER UN MOVIMIENTO (para edición o detalle)
        // ====================================================================
        case 'get':
            $id = isset($input['id']) ? (int)$input['id'] : 0;
            if ($id <= 0) throw new Exception("ID de movimiento no válido.");

            $sql = "SELECT
                        m.*,
                        COALESCE(t.razon_social,
                            CONCAT(COALESCE(t.primer_nombre,''), ' ', COALESCE(t.primer_apellido,''))
                        ) AS tercero_nombre,
                        tm.nombre              AS tipo_nombre,
                        tm.naturaleza_stock,
                        tm.naturaleza_contable,
                        tm.codigo_puc
                    FROM movimientos m
                    LEFT JOIN terceros         t  ON m.tercero_id         = t.id
                    LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                    WHERE m.id = $id
                    LIMIT 1";

            $data = $db->executeSQL($sql);
            if (empty($data['data'])) throw new Exception("El movimiento no existe o fue eliminado.");

            $res = ['success' => true, 'data' => $data['data'][0]];
            break;

        // ====================================================================
        // 3. LISTAR DETALLES DE UN MOVIMIENTO
        // ====================================================================
        case 'list_by_movimiento':
            $movimiento_id = isset($input['movimiento_id']) ? (int)$input['movimiento_id'] : 0;
            $start         = isset($input['start'])         ? (int)$input['start']         : 0;
            $length        = isset($input['length'])        ? (int)$input['length']        : 1000;

            if ($movimiento_id === 0) throw new Exception("Se requiere el ID del movimiento.");

            $sql = "SELECT
                        md.*,
                        p.nombre               AS producto_nombre,
                        p.codigo_estandar_dian AS producto_codigo,
                        b.nombre               AS bodega_nombre
                    FROM movimientos_detalles md
                    LEFT JOIN productos p ON md.producto_id = p.id
                    LEFT JOIN bodegas   b ON md.bodega_id   = b.id
                    WHERE md.movimiento_id = $movimiento_id
                    ORDER BY md.id ASC
                    LIMIT $start, $length";

            $data  = $db->executeSQL($sql);
            $total = $db->executeSQL("SELECT COUNT(*) AS count FROM movimientos_detalles WHERE movimiento_id = $movimiento_id");

            $res = [
                'success'         => true,
                'draw'            => (int)($input['draw'] ?? 0),
                'recordsTotal'    => (int)($total['data'][0]['count'] ?? 0),
                'recordsFiltered' => (int)($total['data'][0]['count'] ?? 0),
                'data'            => $data['data'] ?? [],
            ];
            break;

        // ====================================================================
        // 4. LISTAR CON FILTROS (pantalla principal)
        // ====================================================================
        case 'list_filtrado':
            $start       = isset($input['start'])       ? (int)$input['start']       : 0;
            $length      = isset($input['length'])      ? (int)$input['length']      : 15;
            $buscar      = $input['buscar']      ?? '';
            $tipo_id     = $input['tipo_id']     ?? '';
            $tercero_id  = $input['tercero_id']  ?? '';
            $estado      = $input['estado']      ?? '';
            $fecha_desde = $input['fecha_desde'] ?? '';
            $fecha_hasta = $input['fecha_hasta'] ?? '';
            $naturaleza  = $input['naturaleza']  ?? '';

            $where = "WHERE 1=1";
            if ($buscar !== '') {
                $b      = addslashes($buscar);
                $where .= " AND (m.id = '$b'
                             OR m.prefijo LIKE '%$b%'
                             OR m.consecutivo LIKE '%$b%'
                             OR m.observaciones LIKE '%$b%'
                             OR t.razon_social LIKE '%$b%'
                             OR t.primer_nombre LIKE '%$b%')";
            }
            if ($tipo_id     !== '') $where .= " AND m.tipo_movimiento_id = '"  . addslashes($tipo_id)     . "'";
            if ($tercero_id  !== '') $where .= " AND m.tercero_id = '"          . addslashes($tercero_id)  . "'";
            if ($estado      !== '') $where .= " AND m.estado = '"              . addslashes($estado)      . "'";
            if ($fecha_desde !== '') $where .= " AND m.fecha_emision >= '"      . addslashes($fecha_desde) . "'";
            if ($fecha_hasta !== '') $where .= " AND m.fecha_emision <= '"      . addslashes($fecha_hasta) . "'";
            if ($naturaleza  !== '') $where .= " AND tm.naturaleza_stock = '"   . addslashes($naturaleza)  . "'";

            $sql = "SELECT
                        m.*,
                        COALESCE(t.razon_social,
                            CONCAT(COALESCE(t.primer_nombre,''), ' ', COALESCE(t.primer_apellido,''))
                        ) AS tercero_nombre,
                        tm.nombre           AS tipo_nombre,
                        tm.naturaleza_stock
                    FROM movimientos m
                    LEFT JOIN terceros         t  ON m.tercero_id         = t.id
                    LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                    $where
                    ORDER BY m.id DESC
                    LIMIT $start, $length";

            $sqlTotal = "SELECT COUNT(m.id) AS total
                         FROM movimientos m
                         LEFT JOIN terceros         t  ON m.tercero_id         = t.id
                         LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                         $where";

            $data     = $db->executeSQL($sql);
            $totalRes = $db->executeSQL($sqlTotal);

            $res = [
                'success' => true,
                'data'    => $data['data']              ?? [],
                'total'   => $totalRes['data'][0]['total'] ?? 0,
            ];
            break;

        // ====================================================================
        // 5. SIGUIENTE CONSECUTIVO (para mostrarlo en el formulario en tiempo real)
        // ====================================================================
        case 'get_consecutivo':
            $tipo_id = isset($input['tipo_id']) ? (int)$input['tipo_id'] : 0;
            $prefijo = isset($input['prefijo'])  ? addslashes(trim($input['prefijo'])) : '';
            if ($tipo_id <= 0) throw new Exception("Se requiere tipo_id.");

            $sql = $prefijo !== ''
                ? "SELECT COALESCE(MAX(consecutivo), 0) + 1 AS sig FROM movimientos WHERE tipo_movimiento_id = $tipo_id AND prefijo = '$prefijo'"
                : "SELECT COALESCE(MAX(consecutivo), 0) + 1 AS sig FROM movimientos WHERE tipo_movimiento_id = $tipo_id";

            $data = $db->executeSQL($sql);
            $res  = ['success' => true, 'consecutivo' => (int)($data['data'][0]['sig'] ?? 1)];
            break;

        // ====================================================================
        // 6. BUSCAR PRODUCTO POR CÓDIGO ALTERNO / CÓDIGO DIAN / NOMBRE
        //    Ideal para pistola de código de barras
        // ====================================================================
        case 'buscar_producto':
            $q = isset($input['q']) ? addslashes(trim($input['q'])) : '';
            if ($q === '') throw new Exception("Se requiere el término de búsqueda.");

            // Prioridad: código alterno exacto → código DIAN exacto → nombre parcial
            $sql = "SELECT
                        p.id,
                        p.nombre,
                        p.codigo_estandar_dian,
                        p.precio_venta_base,
                        p.ultimo_costo_compra,
                        p.costo_promedio_global,
                        p.impuesto_codigo,
                        p.controlar_stock,
                        'alterno' AS fuente
                    FROM codigos_alternos ca
                    INNER JOIN productos p ON ca.producto_id = p.id
                    WHERE ca.codigo = '$q' AND (p.estado IS NULL OR p.estado = 1)

                    UNION

                    SELECT
                        p.id, p.nombre, p.codigo_estandar_dian,
                        p.precio_venta_base, p.ultimo_costo_compra, p.costo_promedio_global,
                        p.impuesto_codigo, p.controlar_stock, 'dian' AS fuente
                    FROM productos p
                    WHERE p.codigo_estandar_dian = '$q' AND (p.estado IS NULL OR p.estado = 1)

                    UNION

                    SELECT
                        p.id, p.nombre, p.codigo_estandar_dian,
                        p.precio_venta_base, p.ultimo_costo_compra, p.costo_promedio_global,
                        p.impuesto_codigo, p.controlar_stock, 'nombre' AS fuente
                    FROM productos p
                    WHERE p.nombre LIKE '%$q%' AND (p.estado IS NULL OR p.estado = 1)

                    ORDER BY fuente ASC
                    LIMIT 20";

            $data = $db->executeSQL($sql);
            $res  = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        // ====================================================================
        // 7. STOCK DISPONIBLE DE UN PRODUCTO (por bodega)
        // ====================================================================
        case 'get_stock':
            $producto_id = isset($input['producto_id']) ? (int)$input['producto_id'] : 0;
            $bodega_id   = isset($input['bodega_id'])   ? (int)$input['bodega_id']   : 0;
            if ($producto_id <= 0) throw new Exception("Se requiere producto_id.");

            if ($bodega_id > 0) {
                // Stock en una bodega específica
                $sql = "SELECT k.bodega_id, b.nombre AS bodega_nombre,
                               k.saldo_cantidad, k.saldo_costo_unitario, k.saldo_total_valor
                        FROM kardex k
                        LEFT JOIN bodegas b ON k.bodega_id = b.id
                        WHERE k.producto_id = $producto_id AND k.bodega_id = $bodega_id
                        ORDER BY k.id DESC LIMIT 1";
            } else {
                // Stock en todas las bodegas (último registro por bodega)
                $sql = "SELECT k.bodega_id, b.nombre AS bodega_nombre,
                               k.saldo_cantidad, k.saldo_costo_unitario, k.saldo_total_valor
                        FROM kardex k
                        INNER JOIN (
                            SELECT bodega_id, MAX(id) AS max_id
                            FROM kardex WHERE producto_id = $producto_id
                            GROUP BY bodega_id
                        ) ult ON k.id = ult.max_id
                        LEFT JOIN bodegas b ON k.bodega_id = b.id
                        ORDER BY k.saldo_cantidad DESC";
            }
            $data = $db->executeSQL($sql);
            $res  = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        // ====================================================================
        // 8. ASIENTO CONTABLE DE UN MOVIMIENTO (para ver desde el formulario)
        // ====================================================================
        case 'get_asiento':
            $movimiento_id = isset($input['movimiento_id']) ? (int)$input['movimiento_id'] : 0;
            if ($movimiento_id <= 0) throw new Exception("Se requiere movimiento_id.");

            $cab = $db->executeSQL("SELECT * FROM asientos_contables WHERE movimiento_id = $movimiento_id LIMIT 1");
            if (empty($cab['data'])) {
                $res = ['success' => true, 'asiento' => null, 'detalles' => []];
                break;
            }
            $asientoId = (int)$cab['data'][0]['id'];

            $dets = $db->executeSQL(
                "SELECT
                     ad.*,
                     puc.codigo AS puc_codigo,
                     puc.nombre AS puc_nombre,
                     COALESCE(t.razon_social,
                         CONCAT(COALESCE(t.primer_nombre,''), ' ', COALESCE(t.primer_apellido,''))
                     ) AS tercero_nombre
                 FROM asientos_detalles ad
                 LEFT JOIN puc      ON ad.puc_id     = puc.id
                 LEFT JOIN terceros t ON ad.tercero_id = t.id
                 WHERE ad.asiento_id = $asientoId
                 ORDER BY ad.id ASC"
            );
            $res = [
                'success'  => true,
                'asiento'  => $cab['data'][0],
                'detalles' => $dets['data'] ?? [],
            ];
            break;

        // ====================================================================
        // 9. ESTADÍSTICAS (tarjetas de la pantalla principal)
        // ====================================================================
        case 'stats':
            $sql = "SELECT
                        COUNT(id)                                                           AS total,
                        SUM(CASE WHEN estado = 'COMPLETADO' THEN 1     ELSE 0   END)       AS completado,
                        SUM(CASE WHEN estado = 'BORRADOR'   THEN 1     ELSE 0   END)       AS borrador,
                        SUM(CASE WHEN estado = 'ANULADO'    THEN 1     ELSE 0   END)       AS anulado,
                        SUM(CASE WHEN DATE(fecha_emision) = CURDATE() THEN 1 ELSE 0 END)  AS hoy,
                        SUM(CASE WHEN estado = 'COMPLETADO' THEN total_pagar ELSE 0 END)  AS total_valor
                    FROM movimientos";

            $data  = $db->executeSQL($sql);
            $stats = $data['data'][0] ?? ['total'=>0,'completado'=>0,'borrador'=>0,'anulado'=>0,'hoy'=>0,'total_valor'=>0];
            foreach ($stats as $k => $v) {
                $stats[$k] = is_numeric($v)
                    ? (strpos((string)$v, '.') !== false ? floatval($v) : intval($v))
                    : $v;
            }
            $res = ['success' => true, 'data' => $stats];
            break;

        // ====================================================================
        // 10. CRUD BÁSICO
        // ====================================================================
        case 'list':
            $start  = isset($input['start'])  ? (int)$input['start']  : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data   = $db->executeSQL(
                "SELECT m.*,
                        tm.nombre AS tipo_nombre,
                        COALESCE(t.razon_social,
                            CONCAT(COALESCE(t.primer_nombre,''), ' ', COALESCE(t.primer_apellido,''))
                        ) AS tercero_nombre
                 FROM movimientos m
                 LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                 LEFT JOIN terceros         t  ON m.tercero_id         = t.id
                 ORDER BY m.id DESC
                 LIMIT $start, $length"
            );
            $total  = $db->executeSQL("SELECT COUNT(*) AS count FROM movimientos");
            $res = [
                'success'         => true,
                'draw'            => (int)($input['draw'] ?? 0),
                'recordsTotal'    => (int)$total['data'][0]['count'],
                'recordsFiltered' => (int)$total['data'][0]['count'],
                'data'            => $data['data'] ?? [],
            ];
            break;

        case 'create':
            unset($input['action'], $input['id']);
            $res = $db->insert('movimientos', $input);
            break;

        case 'update':
            $id = (int)$input['id'];
            unset($input['action'], $input['id']);
            $res = $db->update('movimientos', ['id' => $id], $input);
            break;

        case 'delete':
            $id = (int)$input['id'];
            // Eliminar en cascada: asiento → detalles → kardex → detalles_mov → cabecera
            $db->executeSQL("DELETE FROM asientos_detalles WHERE asiento_id IN (SELECT id FROM asientos_contables WHERE movimiento_id = $id)");
            $db->executeSQL("DELETE FROM asientos_contables WHERE movimiento_id = $id");
            $db->executeSQL("DELETE FROM kardex WHERE movimiento_detalle_id IN (SELECT id FROM movimientos_detalles WHERE movimiento_id = $id)");
            $db->executeSQL("DELETE FROM movimientos_detalles WHERE movimiento_id = $id");
            $res = $db->delete('movimientos', ['id' => $id]);
            break;

        case 'options':
            $data = $db->executeSQL(
                "SELECT id,
                        CONCAT(COALESCE(prefijo,''), consecutivo, ' · ', COALESCE(estado,'')) AS text
                 FROM movimientos ORDER BY id DESC LIMIT 100"
            );
            $res  = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        case 'search_modal':
            $q     = isset($input['q']) ? addslashes($input['q']) : '';
            $where = $q !== ''
                ? "WHERE m.id LIKE '%$q%' OR m.observaciones LIKE '%$q%' OR m.consecutivo LIKE '%$q%'"
                : '';
            $data  = $db->executeSQL(
                "SELECT m.*, tm.nombre AS tipo_nombre
                 FROM movimientos m
                 LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                 $where ORDER BY m.id DESC LIMIT 50"
            );
            $res   = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        default:
            $res = ['success' => false, 'error' => 'Acción no válida: ' . $action];
    }

    ob_clean();
    echo json_encode($res);

} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
exit;