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
        // 1. LISTAR CON FILTROS (para la tabla principal de la vista)
        // ====================================================================
        case 'list_filtrado':
            $start  = isset($input['start'])  ? (int)$input['start']  : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 20;
            $desde  = isset($input['desde'])  ? addslashes($input['desde'])  : '';
            $hasta  = isset($input['hasta'])  ? addslashes($input['hasta'])  : '';
            $estado = isset($input['estado']) ? addslashes($input['estado']) : '';

            $where = "WHERE 1=1";
            if ($desde  !== '') $where .= " AND ac.fecha >= '$desde'";
            if ($hasta  !== '') $where .= " AND ac.fecha <= '$hasta'";
            if ($estado !== '') $where .= " AND ac.estado = '$estado'";

            $sql = "SELECT ac.*
                    FROM asientos_contables ac
                    $where
                    ORDER BY ac.id DESC
                    LIMIT $start, $length";

            $sqlTotal = "SELECT COUNT(*) AS total FROM asientos_contables ac $where";

            $data     = $db->executeSQL($sql);
            $totalRes = $db->executeSQL($sqlTotal);

            $res = [
                'success' => true,
                'data'    => $data['data']              ?? [],
                'total'   => (int)($totalRes['data'][0]['total'] ?? 0),
            ];
            break;

        // ====================================================================
        // 2. ESTADÍSTICAS CONTABLES (para tarjetas y balance)
        // ====================================================================
        case 'stats_contable':
            $anioActual = date('Y');
            $mesActual  = date('m');

            $sqlStats = "SELECT
                COUNT(*)                                                                       AS total,
                SUM(CASE WHEN YEAR(fecha) = $anioActual AND MONTH(fecha) = $mesActual THEN 1 ELSE 0 END) AS mes_actual,
                SUM(CASE WHEN YEAR(fecha) = $anioActual AND MONTH(fecha) = $mesActual THEN total_debito  ELSE 0 END) AS sum_debito,
                SUM(CASE WHEN YEAR(fecha) = $anioActual AND MONTH(fecha) = $mesActual THEN total_credito ELSE 0 END) AS sum_credito,
                SUM(CASE WHEN estado = 'CERRADO' THEN 1 ELSE 0 END)                           AS cerrados,
                SUM(CASE WHEN ABS(CAST(total_debito AS DECIMAL(18,2)) - CAST(total_credito AS DECIMAL(18,2))) > 0.01 THEN 1 ELSE 0 END) AS descuadrados
            FROM asientos_contables";

            $dataStats = $db->executeSQL($sqlStats);
            $stats = $dataStats['data'][0] ?? [];

            // Histórico últimos 6 meses para el gráfico
            $sqlHist = "SELECT
                DATE_FORMAT(fecha, '%Y-%m') AS mes,
                SUM(total_debito)           AS db,
                SUM(total_credito)          AS cr
            FROM asientos_contables
            WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(fecha, '%Y-%m')
            ORDER BY mes ASC";

            $hist = $db->executeSQL($sqlHist);

            $res = [
                'success'   => true,
                'data'      => $stats,
                'historico' => $hist['data'] ?? [],
            ];
            break;

        // ====================================================================
        // 3. OBTENER ASIENTO CON SUS DETALLES (para el drawer)
        // ====================================================================
        case 'get_with_detalles':
            $id = isset($input['id']) ? (int)$input['id'] : 0;
            if ($id <= 0) throw new Exception("ID no válido.");

            $cab = $db->executeSQL("SELECT * FROM asientos_contables WHERE id = $id LIMIT 1");
            if (empty($cab['data'])) throw new Exception("Asiento no encontrado.");

            $dets = $db->executeSQL(
                "SELECT ad.*,
                        puc.codigo AS puc_codigo,
                        puc.nombre AS puc_nombre,
                        COALESCE(t.razon_social,
                            CONCAT(COALESCE(t.primer_nombre,''), ' ', COALESCE(t.primer_apellido,''))
                        ) AS tercero_nombre
                 FROM asientos_detalles ad
                 LEFT JOIN puc           ON ad.puc_id      = puc.id
                 LEFT JOIN terceros t    ON ad.tercero_id   = t.id
                 WHERE ad.asiento_id = $id
                 ORDER BY ad.id ASC"
            );

            $res = [
                'success'  => true,
                'asiento'  => $cab['data'][0],
                'detalles' => $dets['data'] ?? [],
            ];
            break;

        // ====================================================================
        // 4. CREAR ASIENTO COMPLETO (encabezado + líneas)
        // ====================================================================
        case 'create_full':
            $db->executeSQL("START TRANSACTION");
            try {
                $asiento = $input['asiento'];
                $lineas  = $input['lineas'] ?? [];

                if (empty($asiento['fecha']))   throw new Exception("La fecha es obligatoria.");
                if (empty($asiento['concepto'])) throw new Exception("El concepto es obligatorio.");
                if (empty($lineas))              throw new Exception("Debe agregar al menos una línea contable.");

                // Campos opcionales null-safe
                foreach (['movimiento_id','nomina_id'] as $c) {
                    if (isset($asiento[$c]) && ($asiento[$c] === '' || $asiento[$c] === 'null')) {
                        $asiento[$c] = null;
                    }
                }

                $resA = $db->insert('asientos_contables', $asiento);
                if (!$resA['success']) throw new Exception("Error al crear asiento: " . $resA['error']);
                $idAsiento = (int)$db->executeSQL("SELECT LAST_INSERT_ID() AS id")['data'][0]['id'];

                foreach ($lineas as $linea) {
                    $linea['asiento_id'] = $idAsiento;
                    foreach (['tercero_id'] as $c) {
                        if (isset($linea[$c]) && ($linea[$c] === '' || $linea[$c] === 'null')) {
                            $linea[$c] = null;
                        }
                    }
                    $resL = $db->insert('asientos_detalles', $linea);
                    if (!$resL['success']) throw new Exception("Error al insertar línea: " . $resL['error']);
                }

                $db->executeSQL("COMMIT");
                $res = ['success' => true, 'id' => $idAsiento];
            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 5. ACTUALIZAR ASIENTO COMPLETO (encabezado + reemplazar líneas)
        // ====================================================================
        case 'update_full':
            $db->executeSQL("START TRANSACTION");
            try {
                $asiento   = $input['asiento'];
                $lineas    = $input['lineas'] ?? [];
                $idAsiento = (int)($asiento['id'] ?? 0);

                if ($idAsiento <= 0) throw new Exception("ID de asiento inválido.");

                // Verificar que no esté cerrado
                $est = $db->executeSQL("SELECT estado FROM asientos_contables WHERE id = $idAsiento LIMIT 1");
                if (!empty($est['data']) && $est['data'][0]['estado'] === 'CERRADO') {
                    throw new Exception("No se puede modificar un asiento cerrado.");
                }

                unset($asiento['id']);
                foreach (['movimiento_id','nomina_id'] as $c) {
                    if (isset($asiento[$c]) && ($asiento[$c] === '' || $asiento[$c] === 'null')) {
                        $asiento[$c] = null;
                    }
                }

                $resA = $db->update('asientos_contables', ['id' => $idAsiento], $asiento);
                if (!$resA['success']) throw new Exception("Error al actualizar asiento: " . $resA['error']);

                // Reemplazar líneas
                $db->executeSQL("DELETE FROM asientos_detalles WHERE asiento_id = $idAsiento");

                foreach ($lineas as $linea) {
                    $linea['asiento_id'] = $idAsiento;
                    foreach (['tercero_id'] as $c) {
                        if (isset($linea[$c]) && ($linea[$c] === '' || $linea[$c] === 'null')) {
                            $linea[$c] = null;
                        }
                    }
                    $resL = $db->insert('asientos_detalles', $linea);
                    if (!$resL['success']) throw new Exception("Error al insertar línea: " . $resL['error']);
                }

                $db->executeSQL("COMMIT");
                $res = ['success' => true, 'id' => $idAsiento];
            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 6. IMPORTAR UN MOVIMIENTO ESPECÍFICO (genera su asiento)
        // ====================================================================
        case 'importar_movimiento':
            $db->executeSQL("START TRANSACTION");
            try {
                $movId = isset($input['movimiento_id']) ? (int)$input['movimiento_id'] : 0;
                if ($movId <= 0) throw new Exception("Se requiere movimiento_id.");

                // Verificar que no tenga asiento ya
                $existente = $db->executeSQL("SELECT id FROM asientos_contables WHERE movimiento_id = $movId LIMIT 1");
                if (!empty($existente['data'])) throw new Exception("Este movimiento ya tiene un asiento contable (#" . $existente['data'][0]['id'] . ").");

                // Cargar movimiento y su tipo
                $mov = $db->executeSQL(
                    "SELECT m.*, tm.naturaleza_contable, tm.codigo_puc, tm.nombre AS tipo_nombre
                     FROM movimientos m
                     LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                     WHERE m.id = $movId LIMIT 1"
                );
                if (empty($mov['data'])) throw new Exception("Movimiento #$movId no encontrado.");
                $m = $mov['data'][0];

                // Cargar detalles
                $dets = $db->executeSQL("SELECT * FROM movimientos_detalles WHERE movimiento_id = $movId");
                $detalles = $dets['data'] ?? [];

                // Usar la misma lógica que MovimientosController.php
                $resA = _generarAsientoDesdeMovimiento($db, $m, $detalles);
                if (!$resA['success']) throw new Exception($resA['error']);

                $db->executeSQL("COMMIT");
                $res = ['success' => true, 'asiento_id' => $resA['id']];
            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 7. IMPORTAR MÚLTIPLES MOVIMIENTOS SELECCIONADOS
        // ====================================================================
        case 'importar_movimientos':
            $db->executeSQL("START TRANSACTION");
            try {
                $ids = $input['ids'] ?? [];
                if (empty($ids)) throw new Exception("No se enviaron IDs.");

                $importados = 0;
                $errores    = [];

                foreach ($ids as $movId) {
                    $movId = (int)$movId;
                    try {
                        $existente = $db->executeSQL("SELECT id FROM asientos_contables WHERE movimiento_id = $movId LIMIT 1");
                        if (!empty($existente['data'])) continue; // Ya existe, saltar

                        $mov = $db->executeSQL(
                            "SELECT m.*, tm.naturaleza_contable, tm.codigo_puc, tm.nombre AS tipo_nombre
                             FROM movimientos m
                             LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                             WHERE m.id = $movId LIMIT 1"
                        );
                        if (empty($mov['data'])) continue;
                        $m = $mov['data'][0];

                        $dets     = $db->executeSQL("SELECT * FROM movimientos_detalles WHERE movimiento_id = $movId");
                        $detalles = $dets['data'] ?? [];

                        $resA = _generarAsientoDesdeMovimiento($db, $m, $detalles);
                        if ($resA['success']) $importados++;
                        else $errores[] = "Mov #$movId: " . $resA['error'];

                    } catch (Exception $ex) {
                        $errores[] = "Mov #$movId: " . $ex->getMessage();
                    }
                }

                $db->executeSQL("COMMIT");
                $res = [
                    'success'    => true,
                    'importados' => $importados,
                    'errores'    => $errores,
                ];
            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 8. IMPORTAR TODOS LOS PENDIENTES
        // ====================================================================
        case 'importar_todos':
            $db->executeSQL("START TRANSACTION");
            try {
                // Movimientos COMPLETADOS sin asiento contable
                $movSinAsiento = $db->executeSQL(
                    "SELECT m.*, tm.naturaleza_contable, tm.codigo_puc, tm.nombre AS tipo_nombre
                     FROM movimientos m
                     LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                     LEFT JOIN asientos_contables ac ON ac.movimiento_id = m.id
                     WHERE ac.id IS NULL AND m.estado = 'COMPLETADO'
                     ORDER BY m.id ASC
                     LIMIT 500"
                );

                $importados = 0;
                foreach ($movSinAsiento['data'] ?? [] as $m) {
                    $dets     = $db->executeSQL("SELECT * FROM movimientos_detalles WHERE movimiento_id = " . (int)$m['id']);
                    $detalles = $dets['data'] ?? [];
                    $resA     = _generarAsientoDesdeMovimiento($db, $m, $detalles);
                    if ($resA['success']) $importados++;
                }

                $db->executeSQL("COMMIT");
                $res = ['success' => true, 'importados' => $importados];
            } catch (Exception $e) {
                $db->executeSQL("ROLLBACK");
                $res = ['success' => false, 'error' => $e->getMessage()];
            }
            break;

        // ====================================================================
        // 9. CIERRE MENSUAL (marca todos los asientos del mes como CERRADO)
        // ====================================================================
        case 'cierre_mensual':
            $anio = isset($input['anio']) ? (int)$input['anio'] : (int)date('Y');
            $mes  = isset($input['mes'])  ? (int)$input['mes']  : (int)date('m');

            if ($anio < 2000 || $anio > 2099) throw new Exception("Año inválido.");
            if ($mes  < 1    || $mes  > 12)   throw new Exception("Mes inválido.");

            $mesStr  = str_pad($mes,  2, '0', STR_PAD_LEFT);
            $ultDia  = date('t', mktime(0,0,0,$mes,1,$anio));
            $fechaIni = "$anio-$mesStr-01";
            $fechaFin = "$anio-$mesStr-$ultDia";

            // Verificar si ya está cerrado
            $yaCerrado = $db->executeSQL(
                "SELECT COUNT(*) AS c FROM asientos_contables WHERE fecha BETWEEN '$fechaIni' AND '$fechaFin' AND estado = 'CERRADO'"
            );
            if (($yaCerrado['data'][0]['c'] ?? 0) > 0) {
                throw new Exception("Este período ya tiene asientos cerrados.");
            }

            $resClose = $db->executeSQL(
                "UPDATE asientos_contables SET estado = 'CERRADO' WHERE fecha BETWEEN '$fechaIni' AND '$fechaFin' AND estado = 'ACTIVO'"
            );

            $contados = $db->executeSQL(
                "SELECT COUNT(*) AS c FROM asientos_contables WHERE fecha BETWEEN '$fechaIni' AND '$fechaFin' AND estado = 'CERRADO'"
            );

            $res = [
                'success'  => true,
                'cerrados' => (int)($contados['data'][0]['c'] ?? 0),
                'periodo'  => "$mesStr/$anio",
            ];
            break;

        // ====================================================================
        // 10. OBTENER CIERRES (resumen por mes para el panel lateral)
        // ====================================================================
        case 'get_cierres':
            $sql = "SELECT
                        YEAR(fecha)           AS anio,
                        MONTH(fecha)          AS mes,
                        DATE_FORMAT(fecha, '%M %Y') AS periodo,
                        COUNT(*)              AS total_asientos,
                        SUM(total_debito)     AS total_debito,
                        SUM(total_credito)    AS total_credito,
                        SUM(CASE WHEN estado = 'CERRADO' THEN 1 ELSE 0 END) AS cerrados_count,
                        (SUM(CASE WHEN estado = 'CERRADO' THEN 1 ELSE 0 END) = COUNT(*) AND COUNT(*) > 0) AS cerrado
                    FROM asientos_contables
                    WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                    GROUP BY YEAR(fecha), MONTH(fecha)
                    ORDER BY YEAR(fecha) DESC, MONTH(fecha) DESC
                    LIMIT 6";

            $data = $db->executeSQL($sql);
            $res  = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        // ====================================================================
        // 11. CRUD BÁSICO
        // ====================================================================
        case 'list':
            $start  = isset($input['start'])  ? (int)$input['start']  : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data   = $db->executeSQL("SELECT * FROM asientos_contables ORDER BY id DESC LIMIT $start, $length");
            $total  = $db->executeSQL("SELECT COUNT(*) AS count FROM asientos_contables");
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
            $res = $db->insert('asientos_contables', $input);
            break;

        case 'update':
            $id = (int)$input['id'];
            unset($input['action'], $input['id']);
            $res = $db->update('asientos_contables', ['id' => $id], $input);
            break;

        case 'delete':
            $id = (int)$input['id'];
            $db->executeSQL("DELETE FROM asientos_detalles WHERE asiento_id = $id");
            $res = $db->delete('asientos_contables', ['id' => $id]);
            break;

        case 'options':
            $data = $db->executeSQL(
                "SELECT id, CONCAT('#', id, ' - ', COALESCE(concepto,''), ' (', COALESCE(fecha,''), ')') AS text
                 FROM asientos_contables ORDER BY id DESC LIMIT 100"
            );
            $res  = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        case 'search_modal':
            $q     = isset($input['q']) ? addslashes($input['q']) : '';
            $where = $q !== '' ? "WHERE id LIKE '%$q%' OR concepto LIKE '%$q%' OR fecha LIKE '%$q%'" : '';
            $data  = $db->executeSQL("SELECT * FROM asientos_contables $where ORDER BY id DESC LIMIT 50");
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

// ====================================================================
// FUNCIÓN HELPER: Genera asiento desde un movimiento
// ====================================================================
function _generarAsientoDesdeMovimiento($db, $m, $detalles) {
    $pucTipoId          = $m['codigo_puc']          ?? null;
    $naturalezaContable = $m['naturaleza_contable']  ?? null;

    if (empty($pucTipoId)) {
        return ['success' => false, 'error' => 'El tipo de movimiento no tiene PUC configurado.'];
    }

    $totalDebito  = 0;
    $totalCredito = 0;
    $lineas       = [];

    foreach ($detalles as $det) {
        $valorMov = floatval($det['subtotal']      ?? 0);
        $impVal   = floatval($det['impuesto_valor'] ?? 0);
        $totalLin = floatval($det['total_linea']    ?? 0);

        if ($naturalezaContable === 'DEBITO') {
            $totalDebito += $valorMov;
            $lineas[] = [
                'puc_id'        => (int)$pucTipoId,
                'tercero_id'    => !empty($m['tercero_id']) ? (int)$m['tercero_id'] : null,
                'debito'        => round($valorMov, 2),
                'credito'       => 0,
                'base_gravable' => round($valorMov, 2),
            ];
        } else {
            $totalCredito += $valorMov;
            $lineas[] = [
                'puc_id'        => (int)$pucTipoId,
                'tercero_id'    => !empty($m['tercero_id']) ? (int)$m['tercero_id'] : null,
                'debito'        => 0,
                'credito'       => round($valorMov, 2),
                'base_gravable' => round($valorMov, 2),
            ];
        }

        // IVA
        if ($impVal > 0) {
            $pucIva = $db->executeSQL("SELECT id FROM puc WHERE codigo LIKE '2408%' LIMIT 1");
            if (!empty($pucIva['data'])) {
                $pucIvaId = (int)$pucIva['data'][0]['id'];
                if ($naturalezaContable === 'DEBITO') {
                    $totalDebito += $impVal;
                    $lineas[] = ['puc_id' => $pucIvaId, 'tercero_id' => null, 'debito' => round($impVal,2), 'credito' => 0, 'base_gravable' => round($valorMov,2)];
                } else {
                    $totalCredito += $impVal;
                    $lineas[] = ['puc_id' => $pucIvaId, 'tercero_id' => null, 'debito' => 0, 'credito' => round($impVal,2), 'base_gravable' => round($valorMov,2)];
                }
            }
        }
    }

    // Contrapartida
    $totalPagar   = floatval($m['total_pagar'] ?? 0);
    $codigoContra = ($naturalezaContable === 'DEBITO') ? '2205%' : '1305%';
    $pucContra    = $db->executeSQL("SELECT id FROM puc WHERE codigo LIKE '$codigoContra' LIMIT 1");
    if (!empty($pucContra['data'])) {
        $pucContraId = (int)$pucContra['data'][0]['id'];
        if ($naturalezaContable === 'DEBITO') {
            $totalCredito += $totalPagar;
            $lineas[] = ['puc_id' => $pucContraId, 'tercero_id' => !empty($m['tercero_id'])?(int)$m['tercero_id']:null, 'debito' => 0, 'credito' => round($totalPagar,2), 'base_gravable' => round($totalPagar,2)];
        } else {
            $totalDebito += $totalPagar;
            $lineas[] = ['puc_id' => $pucContraId, 'tercero_id' => !empty($m['tercero_id'])?(int)$m['tercero_id']:null, 'debito' => round($totalPagar,2), 'credito' => 0, 'base_gravable' => round($totalPagar,2)];
        }
    }

    if (empty($lineas)) return ['success' => false, 'error' => 'No se generaron líneas contables.'];

    $concepto = !empty($m['observaciones'])
        ? $m['observaciones']
        : ($m['tipo_nombre'] ?? 'Movimiento') . ' #' . $m['id'];

    $resA = $db->insert('asientos_contables', [
        'empresa_id'    => $m['empresa_id'] ?? 1,
        'movimiento_id' => (int)$m['id'],
        'nomina_id'     => null,
        'fecha'         => $m['fecha_emision'],
        'concepto'      => $concepto,
        'total_debito'  => round($totalDebito,  2),
        'total_credito' => round($totalCredito, 2),
        'estado'        => 'ACTIVO',
    ]);
    if (!$resA['success']) return ['success' => false, 'error' => 'Error al insertar cabecera: ' . $resA['error']];

    $idAsiento = (int)$db->executeSQL("SELECT LAST_INSERT_ID() AS id")['data'][0]['id'];
    foreach ($lineas as $linea) {
        $linea['asiento_id'] = $idAsiento;
        $db->insert('asientos_detalles', $linea);
    }

    return ['success' => true, 'id' => $idAsiento];
}

exit;