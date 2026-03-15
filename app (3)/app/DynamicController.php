<?php
// DynamicController.php
ob_start();
error_reporting(0); 

require_once 'SchemaController.php'; 
require_once 'ViewSchemaController.php'; // Motor XML

header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;

$action = $input['action'] ?? '';
$dbName = $input['db'] ?? '';

if (empty($dbName)) {
    if (ob_get_length()) ob_clean();
    echo json_encode(['success' => false, 'error' => 'No se especificó la BD.']);
    exit;
}

// ====================================================================
// FUNCIONES TRADUCTORAS (CORE DEL SISTEMA)
// ====================================================================

// 1. Desarma el nombre complejo que envía el JS en partes limpias
function parseComplexName($complexName) {
    if (in_array($complexName, ['id', 'created_at', 'updated_at', 'created_by'])) {
        return ['clean_name' => $complexName, 'xml_type' => 'text', 'required' => false, 'fk' => null, 'db_type' => 'LONGTEXT'];
    }

    $isReq = false;
    if (substr($complexName, -5) === '__req') {
        $isReq = true;
        $complexName = substr($complexName, 0, -5);
    }

    $parts = explode('__', $complexName);
    $cleanName = $parts[0]; // Nombre LIMPIO para MySQL
    $uiType = $parts[1] ?? 'text';
    
    // Traducir a tipos que scheme.php entiende
    $xmlType = $uiType;
    if ($uiType === 'relation_table') $xmlType = 'select_tabla';
    elseif ($uiType === 'relation_select') $xmlType = 'select2';
    elseif ($uiType === 'img') $xmlType = 'imagen';

    $fk = null;
    $meta = "ui:$uiType"; // Guardamos la config del UI en un string comprimido
    
    if (strpos($uiType, 'relation') === 0 && count($parts) >= 4) {
        $fk = ['tabla' => $parts[2]];
        $meta .= "|disp:{$parts[3]}";
    } elseif ($uiType === 'select' && isset($parts[2])) {
        $meta .= "|opts:{$parts[2]}";
    }
    if ($isReq) $meta .= "|req:1";

    return [
        'clean_name' => $cleanName,
        'xml_type' => $xmlType,
        'required' => $isReq,
        'fk' => $fk,
        'db_type' => "LONGTEXT|{$meta}" // Guardamos metadatos ocultos aquí
    ];
}

// 2. Reconstruye el nombre complejo leyendo el XML para que el Frontend funcione
function buildComplexNameFromXML($cleanName, $xmlCol) {
    if (in_array($cleanName, ['id', 'created_at', 'updated_at', 'created_by'])) return $cleanName;

    $dbType = $xmlCol['db_type'] ?? '';
    $meta = [];
    foreach (explode('|', $dbType) as $p) {
        if (strpos($p, ':') !== false) {
            list($k, $v) = explode(':', $p, 2);
            $meta[$k] = $v;
        }
    }

    if (empty($meta['ui'])) return $cleanName; // Si es una columna vieja, la devolvemos limpia

    $complex = $cleanName . '__' . $meta['ui'];

    if (strpos($meta['ui'], 'relation') === 0 && isset($xmlCol['fk']['tabla'])) {
        $disp = $meta['disp'] ?? 'id';
        $complex .= '__' . $xmlCol['fk']['tabla'] . '__' . $disp;
    } elseif ($meta['ui'] === 'select') {
        $opts = $meta['opts'] ?? 'Opcion1';
        $complex .= '__' . $opts;
    }

    if (!empty($meta['req'])) $complex .= '__req';

    return $complex;
}

// 3. Extrae el esquema XML mapeado
function getCurrentXMLSchemaMapped($dbName, $xmlDb) {
    $raw = $xmlDb->getEsquemaBD($dbName);
    $mapped = ['tables' => []];
    if ($raw && isset($raw['tablas'])) {
        foreach ($raw['tablas'] as $t) {
            $newT = [
                'name' => $t['nombre'], 'crud' => $t['crud'] ?? 'true',
                'x' => (int)($t['x'] ?? rand(100, 800)), 'y' => (int)($t['y'] ?? rand(100, 800)),
                'api' => $t['api'] ?? 'true', 'ws' => $t['ws'] ?? 'false',
                'local' => $t['local'] ?? 'true', 'web' => $t['web'] ?? 'true',
                'columns' => []
            ];
            if (isset($t['columnas'])) {
                foreach ($t['columnas'] as $c) {
                    $newC = ['name' => $c['nombre'], 'type' => $c['tipo'], 'db_type' => $c['db_type'] ?? 'LONGTEXT', 'required' => $c['required'] ?? false];
                    if (!empty($c['fk'])) $newC['fk'] = $c['fk'];
                    $newT['columns'][] = $newC;
                }
            }
            $mapped['tables'][] = $newT;
        }
    }
    return $mapped;
}

try {
    $db = new SchemaController();
    $db->setDatabase($dbName);
    $xmlDb = new ViewSchemaController(); 

    $res = ['success' => false, 'error' => 'Acción no válida'];
    $tableName = $input['table_name'] ?? '';

    switch ($action) {
        
        // ====================================================================
        // GESTIÓN DE ESTRUCTURA (Afecta MySQL y XML al mismo tiempo)
        // ====================================================================

        case 'get_tables':
            $res = $db->getTables();
            // MAGIA: Interceptamos las tablas de MySQL y les inyectamos los datos del XML
            if ($res['success']) {
                $xmlData = $xmlDb->getEsquemaBD($dbName);
                $xmlMap = [];
                if ($xmlData && isset($xmlData['tablas'])) {
                    foreach ($xmlData['tablas'] as $t) {
                        foreach ($t['columnas'] as $c) {
                            // Mapeo: nombre_limpio => nombre_complejo
                            $xmlMap[$t['nombre']][$c['nombre']] = buildComplexNameFromXML($c['nombre'], $c);
                        }
                    }
                }
                
                foreach ($res['tables'] as &$table) {
                    $tName = $table['name'];
                    foreach ($table['columns'] as &$col) {
                        $cName = $col['name'];
                        if (isset($xmlMap[$tName][$cName])) {
                            $col['name'] = $xmlMap[$tName][$cName]; // Frontend feliz :)
                        }
                    }
                }
            }
            break;

        case 'create_table':
            if (empty($tableName)) throw new Exception("Nombre de tabla requerido.");
            
            $fields = $input['fields'] ?? []; 
            $columns = [['name' => 'id', 'type' => 'INT AUTO_INCREMENT PRIMARY KEY']];
            $xmlColumns = [['name' => 'id', 'type' => 'pk', 'db_type' => 'INT AUTO_INCREMENT PRIMARY KEY', 'required' => false]];

            foreach ($fields as $field) {
                $parsed = parseComplexName($field['name']);
                
                // MySQL SOLO recibe el nombre limpio (ej. cliente_id)
                $columns[] = ['name' => $parsed['clean_name'], 'type' => 'LONGTEXT', 'nullable' => true];
                
                // XML recibe toda la configuración
                $xmlCol = ['name' => $parsed['clean_name'], 'type' => $parsed['xml_type'], 'db_type' => $parsed['db_type'], 'required' => $parsed['required'] ? 'true' : 'false'];
                if ($parsed['fk']) $xmlCol['fk'] = $parsed['fk'];
                $xmlColumns[] = $xmlCol;
            }
            
            $res = $db->createTable($tableName, $columns);

            if ($res['success']) {
                $mappedSchema = getCurrentXMLSchemaMapped($dbName, $xmlDb);
                $mappedSchema['tables'][] = [
                    'name' => $tableName, 'crud' => 'true', 'x' => rand(100, 800), 'y' => rand(100, 800), 'api' => 'true', 'ws' => 'false', 'local' => 'true', 'web' => 'true',
                    'columns' => $xmlColumns
                ];
                $xmlDb->guardarEsquemaCompleto($dbName, $mappedSchema);
            }
            break;

        case 'add_column':
            if (empty($tableName)) throw new Exception("Nombre de tabla requerido.");
            $columnName = $input['column_name'] ?? '';
            if (empty($columnName)) throw new Exception("Nombre de columna requerido.");
            
            $parsed = parseComplexName($columnName);
            
            // MySQL SOLO recibe el nombre limpio
            $res = $db->addColumn($tableName, $parsed['clean_name'], 'LONGTEXT');

            if ($res['success']) {
                $mappedSchema = getCurrentXMLSchemaMapped($dbName, $xmlDb);
                $xmlCol = ['name' => $parsed['clean_name'], 'type' => $parsed['xml_type'], 'db_type' => $parsed['db_type'], 'required' => $parsed['required'] ? 'true' : 'false'];
                if ($parsed['fk']) $xmlCol['fk'] = $parsed['fk'];

                foreach ($mappedSchema['tables'] as &$t) {
                    if ($t['name'] === $tableName) {
                        $t['columns'][] = $xmlCol;
                        break;
                    }
                }
                $xmlDb->guardarEsquemaCompleto($dbName, $mappedSchema);
            }
            break;

        case 'drop_column':
            if (empty($tableName)) throw new Exception("Nombre de tabla requerido.");
            $columnName = $input['column_name'] ?? '';
            if (empty($columnName)) throw new Exception("Nombre de columna requerido.");
            
            $parsed = parseComplexName($columnName);
            
            $res = $db->dropColumn($tableName, $parsed['clean_name']);

            if ($res['success']) {
                $mappedSchema = getCurrentXMLSchemaMapped($dbName, $xmlDb);
                foreach ($mappedSchema['tables'] as &$t) {
                    if ($t['name'] === $tableName) {
                        foreach ($t['columns'] as $k => $c) {
                            if ($c['name'] === $parsed['clean_name']) {
                                unset($t['columns'][$k]);
                            }
                        }
                        $t['columns'] = array_values($t['columns']);
                        break;
                    }
                }
                $xmlDb->guardarEsquemaCompleto($dbName, $mappedSchema);
            }
            break;

        // ====================================================================
        // GESTIÓN DE REGISTROS (CRUD DE DATOS)
        // ====================================================================

        case 'get_records': 
            if (empty($tableName)) throw new Exception("Tabla requerida.");
            $data = $db->executeSQL("SELECT * FROM `$tableName` ORDER BY id DESC");
            $records = $data['data'] ?? [];

            // MAGIA: Traducimos los nombres limpios de MySQL a los nombres complejos para el UI
            $xmlData = $xmlDb->getEsquemaBD($dbName);
            $xmlMap = [];
            if ($xmlData && isset($xmlData['tablas'])) {
                foreach ($xmlData['tablas'] as $t) {
                    if ($t['nombre'] === $tableName) {
                        foreach ($t['columnas'] as $c) {
                            $xmlMap[$c['nombre']] = buildComplexNameFromXML($c['nombre'], $c);
                        }
                        break;
                    }
                }
            }

            foreach ($records as &$row) {
                $newRow = [];
                foreach ($row as $k => $v) {
                    $complexKey = $xmlMap[$k] ?? $k;
                    $newRow[$complexKey] = $v;
                }
                $row = $newRow;
            }

            $res = ['success' => true, 'data' => $records];
            break;

        case 'insert_record': 
            if (empty($tableName)) throw new Exception("Tabla requerida.");
            $data = $input['data'] ?? [];
            $cleanData = [];
            
            foreach ($data as $key => $value) {
                if ($value === '' || $value === null || $value === 'null') $value = null;
                $cleanName = explode('__', $key)[0]; // Quitamos la basura del nombre
                $cleanData[$cleanName] = $value;
            }
            
            $res = $db->insert($tableName, $cleanData);
            break;

        case 'update_record':
            if (empty($tableName)) throw new Exception("Tabla requerida.");
            $id = $input['id'] ?? '';
            if (empty($id)) throw new Exception("ID requerido.");
            
            $data = $input['data'] ?? [];
            $cleanData = [];
            
            foreach ($data as $key => $value) {
                if ($value === '' || $value === null || $value === 'null') $value = null;
                $cleanName = explode('__', $key)[0]; 
                $cleanData[$cleanName] = $value;
            }
            
            $res = $db->update($tableName, ['id' => $id], $cleanData);
            break;

        case 'delete_record':
            if (empty($tableName)) throw new Exception("Tabla requerida.");
            $id = $input['id'] ?? '';
            if (empty($id)) throw new Exception("ID requerido.");
            $res = $db->delete($tableName, ['id' => $id]);
            break;
    }

    if (ob_get_length()) ob_clean();
    echo json_encode($res);

} catch (Exception $e) {
    if (ob_get_length()) ob_clean();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
exit;