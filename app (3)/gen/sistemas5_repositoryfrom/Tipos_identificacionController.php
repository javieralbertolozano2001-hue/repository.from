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
        case 'list': 
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data = $db->executeSQL("SELECT * FROM tipos_identificacion LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM tipos_identificacion");
            $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'], 'recordsFiltered' => $total['data'][0]['count'], 'data' => $data['data'] ?? []];
            break;
        case 'create': unset($input['action'], $input['id']);
            $res = $db->insert('tipos_identificacion', $input); break;
        case 'update': $id=$input['id']; unset($input['action'], $input['id']);
            $res = $db->update('tipos_identificacion', ['id'=>$id], $input); break;
        case 'delete': $res = $db->delete('tipos_identificacion', ['id'=>$input['id']]); break;
        case 'options': $data = $db->executeSQL("SELECT id, nombre as text FROM tipos_identificacion LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        case 'search_modal': $data = $db->executeSQL("SELECT * FROM tipos_identificacion LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        default: $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    ob_clean();
    echo json_encode($res);
} catch(Exception $e) {
    ob_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;
