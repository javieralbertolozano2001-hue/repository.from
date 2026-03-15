<?php
class ViewSchemaController
{
    // Usamos el mismo archivo para todo, así mantenemos consistencia
    private $xmlFile = __DIR__ . '/esquemas.xml';
    private $logFile = __DIR__ . '/scheme_changes.log';

    public function __construct()
    {
        // Crear XML principal si no existe
        if (!file_exists($this->xmlFile)) {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><bases_datos/>');
            $xml->asXML($this->xmlFile);
        }
        
        // Crear log si no existe
        if (!file_exists($this->logFile)) {
            file_put_contents($this->logFile, "# scheme_changes.log\n");
        }
    }

    private function log($accion, $bd, $tabla = "", $detalles = "")
    {
        $timestamp = date('Y-m-d H:i:s');
        $linea = "[$timestamp] $accion | bd:$bd | table:$tabla | $detalles" . PHP_EOL;
        file_put_contents($this->logFile, $linea, FILE_APPEND);
    }

    public function getTodasBD()
    {
        if (!file_exists($this->xmlFile)) return [];
        $xml = simplexml_load_file($this->xmlFile);
        $bds = [];
        foreach ($xml->bd as $bd) {
            $bds[] = [
                'nombre' => (string)$bd['nombre'],
                'version' => (int)($bd['version'] ?? 1),
                'tablas' => count($bd->tabla)
            ];
        }
        return $bds;
    }

    public function getEsquemaBD($bdNombre)
    {
        if (!file_exists($this->xmlFile)) return null;
        $xml = simplexml_load_file($this->xmlFile);
        
        foreach ($xml->bd as $bd) {
            if ((string)$bd['nombre'] === $bdNombre) {
                $esquema = [
                    'nombre' => (string)$bd['nombre'],
                    'version' => (int)($bd['version'] ?? 1),
                    'tablas' => []
                ];
                
                foreach ($bd->tabla as $tabla) {
                    $tablaData = [
                        'nombre' => (string)$tabla['nombre'],
                        'crud' => (string)$tabla['crud'],
                        'x' => (int)($tabla['x'] ?? 0),
                        'y' => (int)($tabla['y'] ?? 0),
                        'api' => (string)$tabla['api'],
                        'ws' => (string)$tabla['ws'],
                        'columnas' => []
                    ];
                    
                    foreach ($tabla->columna as $col) {
                        $colData = [
                            'nombre' => (string)$col['nombre'],
                            'tipo' => (string)$col['tipo'],
                            'db_type' => (string)($col['db_type'] ?? 'LONGTEXT'),
                            'required' => ((string)$col['requerido'] === 'true')
                        ];
                                       // Buscamos la FK de tres formas para que nunca falle:
                    // ESTA ES LA PARTE CLAVE:
                            if (isset($col->fk)) {
                                $colData['fk'] = [
                                    'tabla' => (string)$col->fk['tabla'] // Forzar (string) evita el error de "Property of array"
                                ];
                            } else {
                                $colData['fk'] = null; // Evita que el índice no exista
                            }
                    // DEBUG: Descomenta esto si quieres ver si está entrando
                    // else { error_log("Columna " . $col['nombre'] . " no tiene FK detectada."); }
                
                    $tablaData['columnas'][] = $colData;
                    }
                    $esquema['tablas'][] = $tablaData;
                }
                return $esquema;
            }
        }
        return null;
    }

    /**
     * CORRECCIÓN IMPORTANTE:
     * Elimina el nodo de la base de datos ESPECÍFICA dentro del archivo esquemas.xml.
     * Esto asegura que el "Reset" funcione con la arquitectura XML.
     */
    public function deleteSchema($database) {
        if (empty($database)) {
            return ['success' => false, 'error' => 'Base de datos obligatoria.'];
        }

        if (!file_exists($this->xmlFile)) {
            return ['success' => true, 'message' => 'Archivo XML no existe, nada que borrar.'];
        }

        $xml = simplexml_load_file($this->xmlFile);
        $encontrado = false;
        $indiceParaBorrar = -1;
        $i = 0;

        // Buscamos el nodo <bd> que coincida con el nombre
        foreach ($xml->bd as $bd) {
            if ((string)$bd['nombre'] === $database) {
                $indiceParaBorrar = $i;
                $encontrado = true;
                break;
            }
            $i++;
        }

        if ($encontrado && $indiceParaBorrar > -1) {
            // Eliminamos el nodo del DOM
            unset($xml->bd[$indiceParaBorrar]);
            
            // Guardamos los cambios en el archivo
            if ($xml->asXML($this->xmlFile)) {
                $this->log("DELETE_SCHEMA", $database, "", "Configuración visual eliminada (Reset)");
                return ['success' => true, 'message' => 'Esquema eliminado del XML.'];
            } else {
                return ['success' => false, 'error' => 'No se pudo guardar el cambio en el XML.'];
            }
        }

        return ['success' => true, 'message' => 'No se encontró configuración para esa BD (ya estaba limpia).'];
    }

   public function guardarEsquemaCompleto($bdNombre, $schemaData) {
    $xml = simplexml_load_file($this->xmlFile);
    
    $bdNode = null;
    foreach ($xml->bd as $bd) {
        if ((string)$bd['nombre'] === $bdNombre) {
            $bdNode = $bd;
            break;
        }
    }

    if (!$bdNode) {
        $bdNode = $xml->addChild('bd');
        $bdNode->addAttribute('nombre', $bdNombre);
        $bdNode->addAttribute('creado', date('Y-m-d H:i:s'));
        $bdNode->addAttribute('version', 1);
    } else {
        unset($bdNode->tabla); 
    }

    if (isset($schemaData['tables']) && is_array($schemaData['tables'])) {
        foreach ($schemaData['tables'] as $t) {
            $tablaNode = $bdNode->addChild('tabla');
            $tablaNode->addAttribute('nombre', $t['name']);
            $tablaNode->addAttribute('crud', $t['crud'] ?? 'true');
            $tablaNode->addAttribute('x', $t['x']);
            $tablaNode->addAttribute('y', $t['y']);
            $tablaNode->addAttribute('api', $t['api'] ?? 'true');
            $tablaNode->addAttribute('ws', $t['ws'] ?? 'false');

            if (isset($t['columns']) && is_array($t['columns'])) {
                foreach ($t['columns'] as $c) {
                    $colNode = $tablaNode->addChild('columna');
                    $colNode->addAttribute('nombre', $c['name']);
                    $colNode->addAttribute('tipo', $c['type']);
                    $colNode->addAttribute('db_type', $c['db_type'] ?? 'LONGTEXT');
                    
                    // Requerido
                    $esRequerido = (isset($c['required']) && ($c['required'] === true || $c['required'] === 'true')) ? 'true' : 'false';
                    $colNode->addAttribute('requerido', $esRequerido);
                    
                    // --- ¡AQUÍ VA LA LÓGICA CORRECTA PARA GUARDAR FK! ---
                    // Verificar si esta columna es una relación (FK)
                    if (isset($c['fk']) && isset($c['fk']['tabla']) && !empty($c['fk']['tabla'])) {
                        // Agregar nodo hijo <fk>
                        $fkNode = $colNode->addChild('fk');
                        $fkNode->addAttribute('tabla', $c['fk']['tabla']);
                        
                        // Opcional: Si quieres guardar también la columna destino
                        if (isset($c['fk']['columna'])) {
                            $fkNode->addAttribute('columna', $c['fk']['columna']);
                        }
                    }
                    
                    // Otra opción: si usas 'target' en lugar de 'fk'
                    if (isset($c['target']) && !empty($c['target'])) {
                        $fkNode = $colNode->addChild('fk');
                        $fkNode->addAttribute('tabla', $c['target']);
                    }
                }
            }
        }
    }

    if($xml->asXML($this->xmlFile)) {
        $this->log("SAVE_SCHEMA", $bdNombre, "ALL", "Guardado completo XML");
        return ['success' => true, 'file' => $this->xmlFile];
    } else {
        throw new Exception("No se pudo escribir en esquemas.xml. Revisa permisos.");
    }
}
    public function guardarTabla($bdNombre, $tablaNombre, $datos)
    {
        return ['success' => true]; 
    }

    // --- MANEJO DE PETICIONES AJAX ---
    public function manejarSolicitud()
    {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json');
        
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $accion = $input['action'] ?? '';
            $bd = $input['database'] ?? '';

            switch ($accion) {
                
                case 'delete_schema':
                    $res = $this->deleteSchema($bd);
                    echo json_encode($res);
                    break;

                case 'save_schema':
                    if (!$bd || !isset($input['schema'])) throw new Exception("Faltan datos (schema/database)");
                    $res = $this->guardarEsquemaCompleto($bd, $input['schema']);
                    echo json_encode($res);
                    break;

                case 'get_database_schema':
                    $esquema = $this->getEsquemaBD($bd);
                    echo json_encode(['success' => true, 'database' => $esquema]);
                    break;
                
                case 'update_table':
                    echo json_encode(['success' => true]);
                    break;

                default:
                    throw new Exception("Acción no válida: " . $accion);
            }

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
        exit;
    }
}

// Bloque unificado de ejecución al final
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    // Si se llama directamente al archivo (AJAX)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['ajax'])) {
        $controller = new ViewSchemaController();
        $controller->manejarSolicitud();
    }
}
?>