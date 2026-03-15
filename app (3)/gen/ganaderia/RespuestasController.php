<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('ganaderia');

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
            $data = $db->executeSQL("SELECT t1.*, t2.id AS usuario_id_display, t3.id AS pregunta_id_display, t4.id AS opcion_id_display FROM respuestas AS t1  LEFT JOIN usuarios AS t2 ON t1.usuario_id = t2.id LEFT JOIN preguntas AS t3 ON t1.pregunta_id = t3.id LEFT JOIN opciones AS t4 ON t1.opcion_id = t4.id LIMIT $start, $length");
            $total = $db->executeSQL("SELECT COUNT(*) as count FROM respuestas");
            $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'], 'recordsFiltered' => $total['data'][0]['count'], 'data' => $data['data'] ?? []];
            break;
        case 'create': unset($input['action'], $input['id']);
            $res = $db->insert('respuestas', $input); break;
        case 'update': $id=$input['id']; unset($input['action'], $input['id']);
            $res = $db->update('respuestas', ['id'=>$id], $input); break;
        case 'delete': $res = $db->delete('respuestas', ['id'=>$input['id']]); break;
        case 'options': $data = $db->executeSQL("SELECT id, id as text FROM respuestas LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        case 'search_modal': $data = $db->executeSQL("SELECT * FROM respuestas LIMIT 50"); $res = ['success'=>true, 'data'=> $data['data'] ?? []]; break;
        default: $res = ['success'=>false, 'error'=>'Acción no válida'];
    }
    ob_clean();
    echo json_encode($res);
} catch(Exception $e) {
    ob_clean();
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
}
exit;
