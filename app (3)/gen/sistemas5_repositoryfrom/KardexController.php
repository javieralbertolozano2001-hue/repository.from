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
    $res = ['success'=>false, 'error'=>'Sin acción'];
    switch($action) {
        
        case 'list_filtrado':
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 15;

            $producto_id = $input['producto_id'] ?? '';
            $bodega_id   = $input['bodega_id'] ?? '';
            $fecha_desde = $input['fecha_desde'] ?? '';
            $fecha_hasta = $input['fecha_hasta'] ?? '';

            $where = "WHERE 1=1";

            if ($producto_id !== '') $where .= " AND k.producto_id = '" . addslashes($producto_id) . "'";
            if ($bodega_id !== '')   $where .= " AND k.bodega_id = '" . addslashes($bodega_id) . "'";
            if ($fecha_desde !== '') $where .= " AND k.fecha >= '" . addslashes($fecha_desde) . "'";
            if ($fecha_hasta !== '') $where .= " AND k.fecha <= '" . addslashes($fecha_hasta) . "'";

            $sql = "SELECT 
                        k.*, 
                        p.nombre as producto_nombre, 
                        p.codigo_estandar_dian as producto_codigo,
                        b.nombre as bodega_nombre,
                        m.prefijo,
                        m.consecutivo,
                        m.id as movimiento_id,
                        tm.nombre as tipo_movimiento
                    FROM kardex k
                    LEFT JOIN productos p ON k.producto_id = p.id
                    LEFT JOIN bodegas b ON k.bodega_id = b.id
                    LEFT JOIN movimientos_detalles md ON k.movimiento_detalle_id = md.id
                    LEFT JOIN movimientos m ON md.movimiento_id = m.id
                    LEFT JOIN tipos_movimiento tm ON m.tipo_movimiento_id = tm.id
                    $where 
                    ORDER BY k.id DESC 
                    LIMIT $start, $length";

            $sqlTotal = "SELECT COUNT(k.id) as total FROM kardex k $where";

            $data = $db->executeSQL($sql);
            $totalRes = $db->executeSQL($sqlTotal);

            $res = [
                'success' => true,
                'data'    => $data['data'] ?? [],
                'recordsTotal' => $totalRes['data'][0]['total'] ?? 0,
                'recordsFiltered' => $totalRes['data'][0]['total'] ?? 0,
                'draw' => (int)($input['draw'] ?? 0)
            ];
            break;

        case 'stats':
            $producto_id = $input['producto_id'] ?? '';
            $bodega_id   = $input['bodega_id'] ?? '';

            $where_k = "WHERE 1=1";
            if ($producto_id !== '') $where_k .= " AND k.producto_id = '" . addslashes($producto_id) . "'";
            if ($bodega_id !== '')   $where_k .= " AND k.bodega_id = '" . addslashes($bodega_id) . "'";

            // 1. Obtener entradas y salidas
            $sqlSum = "SELECT 
                        SUM(CASE WHEN k.tipo_accion = 'ENTRADA' THEN k.cantidad_mov ELSE 0 END) as total_entradas,
                        SUM(CASE WHEN k.tipo_accion = 'SALIDA' THEN k.cantidad_mov ELSE 0 END) as total_salidas
                       FROM kardex k $where_k";
            
            // 2. Obtener saldo actual
            $sqlSaldo = "SELECT 
                            SUM(k.saldo_cantidad) as saldo_total, 
                            SUM(k.saldo_total_valor) as valor_total
                         FROM kardex k
                         INNER JOIN (
                             SELECT producto_id, bodega_id, MAX(id) as max_id
                             FROM kardex k
                             $where_k
                             GROUP BY producto_id, bodega_id
                         ) ultimos ON k.id = ultimos.max_id";

            $dataSum = $db->executeSQL($sqlSum);
            $dataSaldo = $db->executeSQL($sqlSaldo);

            // 3. NUEVO: Obtener los límites del producto (Solo si se filtra por 1 producto)
            $stock_minimo = 0;
            $stock_maximo = 0;
            
            if ($producto_id !== '') {
                $sqlProd = "SELECT stock_minimo, stock_maximo FROM productos WHERE id = '" . addslashes($producto_id) . "'";
                $dataProd = $db->executeSQL($sqlProd);
                if (!empty($dataProd['data'])) {
                    $stock_minimo = (float)$dataProd['data'][0]['stock_minimo'];
                    $stock_maximo = (float)$dataProd['data'][0]['stock_maximo'];
                }
            }

            $stats = [
                'entradas' => (float)($dataSum['data'][0]['total_entradas'] ?? 0),
                'salidas'  => (float)($dataSum['data'][0]['total_salidas'] ?? 0),
                'saldo_actual' => (float)($dataSaldo['data'][0]['saldo_total'] ?? 0),
                'valor_inventario' => (float)($dataSaldo['data'][0]['valor_total'] ?? 0),
                'stock_minimo' => $stock_minimo,
                'stock_maximo' => $stock_maximo
            ];

            $res = ['success' => true, 'data' => $stats];
            break;

        case 'chart_data':
            $producto_id = $input['producto_id'] ?? '';
            $bodega_id   = $input['bodega_id'] ?? '';
            $fecha_desde = $input['fecha_desde'] ?? '';
            $fecha_hasta = $input['fecha_hasta'] ?? '';

            $where = "WHERE 1=1";
            if ($producto_id !== '') $where .= " AND k.producto_id = '" . addslashes($producto_id) . "'";
            if ($bodega_id !== '')   $where .= " AND k.bodega_id = '" . addslashes($bodega_id) . "'";
            if ($fecha_desde !== '') $where .= " AND k.fecha >= '" . addslashes($fecha_desde) . "'";
            if ($fecha_hasta !== '') $where .= " AND k.fecha <= '" . addslashes($fecha_hasta) . "'";

            $sql = "SELECT k.fecha, k.tipo_accion, SUM(k.cantidad_mov) as total_cantidad
                    FROM kardex k
                    $where
                    GROUP BY k.fecha, k.tipo_accion
                    ORDER BY k.fecha ASC";
            
            $data = $db->executeSQL($sql);
            $res = ['success' => true, 'data' => $data['data'] ?? []];
            break;

        case 'list': 
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data = $db->executeSQL("SELECT * FROM kardex LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM kardex");
            $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'], 'recordsFiltered' => $total['data'][0]['count'], 'data' => $data['data'] ?? []];
            break;

        case 'create': unset($input['action'], $input['id']); $res = $db->insert('kardex', $input); break;
        case 'update': $id=$input['id']; unset($input['action'], $input['id']); $res = $db->update('kardex', ['id'=>$id], $input); break;
        case 'delete': $res = $db->delete('kardex', ['id'=>$input['id']]); break;
        case 'options': $data = $db->executeSQL("SELECT id, id as text FROM kardex LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        case 'search_modal': $data = $db->executeSQL("SELECT * FROM kardex LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        
        default: 
            $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    ob_clean();
    echo json_encode($res);
} catch(Exception $e) {
    ob_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;