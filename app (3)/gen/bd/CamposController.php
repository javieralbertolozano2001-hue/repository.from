<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
header('Content-Type: application/json');

$db = new SchemaController();
$db->setDatabase('bd');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

try {
    $res = ['success'=>false, 'error'=>'Sin acción'];
    switch($action) {
        case 'list': 
            $start = isset($input['start']) ? (int)$input['start'] : 0;
            $length = isset($input['length']) ? (int)$input['length'] : 10;
            $data = $db->executeSQL("SELECT * FROM campos LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM campos");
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
// Encriptar contraseñas
            if(!empty($input['campo2'])) {
                $input['campo2'] = password_hash($input['campo2'], PASSWORD_DEFAULT);
            } else {
                unset($input['campo2']); // No actualizar si viene vacio
            }
            $res = $db->insert('campos', $input); 
            break;
        case 'update': 
            $id=$input['id'];
            unset($input['action'], $input['id']);
// Encriptar contraseñas
            if(!empty($input['campo2'])) {
                $input['campo2'] = password_hash($input['campo2'], PASSWORD_DEFAULT);
            } else {
                unset($input['campo2']); // No actualizar si viene vacio
            }
            $res = $db->update('campos', ['id'=>$id], $input); 
            break;
        case 'delete': $res = $db->delete('campos', ['id'=>$input['id']]); break;
        case 'options':
            $data = $db->executeSQL("SELECT id, id as text FROM campos LIMIT 50");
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
