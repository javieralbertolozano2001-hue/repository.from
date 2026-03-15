<?php
// app/ViewEditorController.php

ob_start();

class ViewEditorController
{
    private $genPath;

    public function __construct()
    {
        $this->genPath = dirname(__DIR__) . '/gen/';
    }

    public function handleRequest()
    {
        ob_clean();
        header('Content-Type: application/json');

        try {
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            $action = $input['action'] ?? '';
            $db = $input['database'] ?? '';

            if (empty($db)) throw new Exception("Base de datos no especificada");

            $dbPath = realpath($this->genPath . $db);
            if (!$dbPath || strpos($dbPath, realpath($this->genPath)) !== 0) {
                throw new Exception("Acceso denegado.");
            }

            switch ($action) {
                case 'list_files':
                    echo json_encode($this->listFiles($dbPath));
                    break;

                case 'read_file':
                    echo json_encode($this->readFile($dbPath, $input['file'] ?? ''));
                    break;

                case 'save_file':
                    echo json_encode($this->saveFile($dbPath, $input['file'] ?? '', $input['content'] ?? ''));
                    break;

                // --- NUEVO: CREAR ARCHIVO ---
                case 'create_file':
                    $file = $input['file'] ?? '';
                    if (empty($file)) throw new Exception("Nombre de archivo vacío");
                    // Validar extensión por seguridad básica
                    if (!preg_match('/\.(php|html|js|css|json|txt)$/i', $file)) {
                        throw new Exception("Extensión no permitida. Use .php, .html, .js, .css");
                    }
                    $fullPath = $dbPath . '/' . $file;
                    if (file_exists($fullPath)) throw new Exception("El archivo ya existe");
                    
                    if (file_put_contents($fullPath, "") !== false) {
                        echo json_encode(['success' => true]);
                    } else {
                        throw new Exception("No se pudo crear el archivo");
                    }
                    break;

                default:
                    throw new Exception("Acción inválida");
            }

        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    // ... (El resto de funciones privadas listFiles, readFile, saveFile se mantienen igual) ...
    private function listFiles($path) {
        $files = []; $items = scandir($path);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') continue;
            if (is_file($path . '/' . $item)) {
                $files[] = ['name' => $item];
            }
        }
        return ['success' => true, 'files' => $files];
    }

    private function readFile($path, $file) {
        $fullPath = $path . '/' . $file;
        if (!file_exists($fullPath)) throw new Exception("Archivo no encontrado");
        return ['success' => true, 'content' => file_get_contents($fullPath)];
    }

    private function saveFile($path, $file, $content) {
        $fullPath = $path . '/' . $file;
        file_put_contents($fullPath, $content);
        return ['success' => true];
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $c = new ViewEditorController();
    $c->handleRequest();
}
?>