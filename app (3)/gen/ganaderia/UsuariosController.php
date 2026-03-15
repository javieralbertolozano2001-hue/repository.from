<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

// Si hay una acción AJAX, procesar el JSON
if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $res = ['success'=>false, 'error'=>'Sin acción'];
        switch($action) {
            case 'list': 
                $start = isset($input['start']) ? (int)$input['start'] : 0;
                $length = isset($input['length']) ? (int)$input['length'] : 10;
                
                // 1. LÓGICA DE FILTROS AÑADIDA
                $where = ["1=1"]; // Condición base
                
                // Búsqueda global (si usa la caja de búsqueda principal)
                if (!empty($input['search']['value'])) {
                    $s = $input['search']['value'];
                    $where[] = "(nombre LIKE '%$s%' OR numero_documento LIKE '%$s%' OR rol LIKE '%$s%' OR estados LIKE '%$s%')";
                }

                // Búsquedas por columna específica
                if (isset($input['columns'])) {
                    foreach ($input['columns'] as $col) {
                        if (!empty($col['search']['value'])) {
                            $colName = $col['data']; 
                            $colSearch = $col['search']['value'];
                            $where[] = "$colName LIKE '%$colSearch%'";
                        }
                    }
                }

                $whereSql = implode(' AND ', $where);

                // Consulta con los filtros aplicados
                $data = $db->executeSQL("SELECT t1.* FROM usuarios AS t1 WHERE $whereSql LIMIT $start, $length");
                
                // Conteo total para la paginación
                $totalFiltered = $db->executeSQL("SELECT COUNT(*) as count FROM usuarios WHERE $whereSql");
                $total = $db->executeSQL("SELECT COUNT(*) as count FROM usuarios");
                
                $res = [
                    'success' => true, 
                    'draw' => (int)($input['draw'] ?? 0), 
                    'recordsTotal' => $total['data'][0]['count'] ?? 0, 
                    'recordsFiltered' => $totalFiltered['data'][0]['count'] ?? 0, 
                    'data' => $data['data'] ?? []
                ];
                break;
                
            case 'create': 
                unset($input['action'], $input['id']);
                if(!empty($input['passwords'])) {
                    $input['passwords'] = ($input['passwords']);
                } else { unset($input['passwords']); }
                $res = $db->insert('usuarios', $input); 
                break;
                
            case 'update': 
                $id=$input['id']; unset($input['action'], $input['id']);
                if(!empty($input['passwords'])) {
                    $input['passwords'] = ($input['passwords']);
                } else { unset($input['passwords']); }
                $res = $db->update('usuarios', ['id'=>$id], $input); 
                break;
                
            case 'delete': 
                $res = $db->delete('usuarios', ['id'=>$input['id']]); 
                break;
                
            case 'options': 
                $data = $db->executeSQL("SELECT id, nombre as text FROM usuarios LIMIT 50"); 
                $res = ['success'=>true, 'data'=> $data['data'] ?? []]; 
                break;
                
            case 'search_modal': 
                $data = $db->executeSQL("SELECT * FROM usuarios LIMIT 50"); 
                $res = ['success'=>true, 'data'=> $data['data'] ?? []]; 
                break;

            case 'get_user_stats':
                // ¡CORREGIDO! GROUP BY estados (con 's')
                $sql = "SELECT estados, COUNT(*) as cantidad FROM usuarios GROUP BY estados";
                $data = $db->executeSQL($sql);
                
                $activos = 0; $inactivos = 0;
                
                if (!empty($data['data'])) {
                    foreach ($data['data'] as $row) {
                        $estado = strtolower(trim($row['estados'])); // Corregido aquí también
                        
                        if (in_array($estado, ['activo', 'activa', '1', 'true', 'a', 'si'])) {
                            $activos += (int)$row['cantidad'];
                        } else {
                            $inactivos += (int)$row['cantidad'];
                        }
                    }
                }

                $res = ['success' => true, 'activos' => $activos, 'inactivos' => $inactivos, 'total' => $activos + $inactivos];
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
}
ob_end_clean();
?>