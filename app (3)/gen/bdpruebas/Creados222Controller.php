<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('bdpruebas');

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
            $data = $db->executeSQL("SELECT t1.*, t2.id AS hago22_display FROM creados222 AS t1  LEFT JOIN pruebas112 AS t2 ON t1.hago22 = t2.id LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM creados222");
            $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'], 'recordsFiltered' => $total['data'][0]['count'], 'data' => $data['data'] ?? []];
            break;
        case 'create': unset($input['action'], $input['id']);
            $res = $db->insert('creados222', $input); break;
        case 'update': $id=$input['id']; unset($input['action'], $input['id']);
            $res = $db->update('creados222', ['id'=>$id], $input); break;
        case 'delete': $res = $db->delete('creados222', ['id'=>$input['id']]); break;
        case 'search_modal': $data = $db->executeSQL("SELECT * FROM creados222 LIMIT 100"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        default: $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    ob_clean();
    echo json_encode($res);
} catch(Exception $e) {
    ob_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;
