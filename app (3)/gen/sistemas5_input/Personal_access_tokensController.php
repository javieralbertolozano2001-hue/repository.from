<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
header('Content-Type: application/json');

$db = new SchemaController();
$db->setDatabase('sistemas5_input');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

try {
    $res = ['success'=>false, 'error'=>'Sin acción'];
    switch($action) {
        case 'list': 
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data = $db->executeSQL("SELECT * FROM personal_access_tokens LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM personal_access_tokens");
            $res = [
                'success' => true, 
                'draw' => (int)($input['draw'] ?? 0),
                'recordsTotal' => $total['data'][0]['count'],
                'recordsFiltered' => $total['data'][0]['count'],
                'data' => $data['data'] ?? []
            ];
            break;
        case 'create': 
            unset($input['action'], $input['id']);
            $res = $db->insert('personal_access_tokens', $input); 
            break;
        case 'update': 
            $id=$input['id'];
            unset($input['action'], $input['id']);
            $res = $db->update('personal_access_tokens', ['id'=>$id], $input); 
            break;
        case 'delete': $res = $db->delete('personal_access_tokens', ['id'=>$input['id']]); break;
        case 'options':
            $data = $db->executeSQL("SELECT id, name as text FROM personal_access_tokens LIMIT 50");
            $res = ['success'=>true, 'data'=> $data['data'] ?? []];
            break;
        default: $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    if (ob_get_length()) ob_end_clean();
    echo json_encode($res);
} catch(Exception $e) {
    if (ob_get_length()) ob_end_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;
