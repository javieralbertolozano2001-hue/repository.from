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
        
        case 'list_by_movimiento':
            $movimiento_id = isset($input['movimiento_id']) ? (int)$input['movimiento_id'] : 0;
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 1000;

            if ($movimiento_id === 0) {
                throw new Exception("Se requiere el ID del movimiento.");
            }

            // Hacemos JOIN con productos y bodegas para obtener los nombres reales
            $sql = "SELECT 
                        md.*, 
                        p.nombre as producto_nombre, 
                        p.codigo_estandar_dian as producto_codigo,
                        b.nombre as bodega_nombre
                    FROM movimientos_detalles md
                    LEFT JOIN productos p ON md.producto_id = p.id
                    LEFT JOIN bodegas b ON md.bodega_id = b.id
                    WHERE md.movimiento_id = $movimiento_id
                    ORDER BY md.id ASC
                    LIMIT $start, $length";

            $data = $db->executeSQL($sql);
            
            // Contar el total de detalles de ese movimiento
            $totalSql = "SELECT COUNT(*) as count FROM movimientos_detalles WHERE movimiento_id = $movimiento_id";
            $total = $db->executeSQL($totalSql);

            $res = [
                'success' => true, 
                'draw' => (int)($input['draw'] ?? 0), 
                'recordsTotal' => $total['data'][0]['count'] ?? 0, 
                'recordsFiltered' => $total['data'][0]['count'] ?? 0, 
                'data' => $data['data'] ?? []
            ];
            break;

        // ------------- OTROS MÉTODOS BÁSICOS POR SI LOS NECESITAS -------------
        case 'list': 
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data = $db->executeSQL("SELECT * FROM movimientos_detalles LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM movimientos_detalles");
            $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'], 'recordsFiltered' => $total['data'][0]['count'], 'data' => $data['data'] ?? []];
            break;
            
        case 'create': 
            unset($input['action'], $input['id']);
            $res = $db->insert('movimientos_detalles', $input); 
            break;
            
        case 'update': 
            $id=$input['id']; unset($input['action'], $input['id']);
            $res = $db->update('movimientos_detalles', ['id'=>$id], $input); 
            break;
            
        case 'delete': 
            $res = $db->delete('movimientos_detalles', ['id'=>$input['id']]); 
            break;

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