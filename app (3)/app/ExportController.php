<?php
// app/ExportController.php

// 1. CARGA DE DEPENDENCIAS (Composer es obligatorio para Excel/Word/PDF modernos)
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    // Fallback manual si no usan composer (No recomendado para Word/Excel)
    if (file_exists(__DIR__ . '/libs/tcpdf/tcpdf.php')) require_once __DIR__ . '/libs/tcpdf/tcpdf.php';
}

require_once 'ConfiguradorController.php';

// Espacios de nombres para librerías comunes
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Html;

class ExportController
{
    private static $exportConfigFile;
    private static $exportDir;
    private static $supportedFormats = [
        'csv'   => ['name' => 'CSV', 'mime' => 'text/csv', 'extension' => 'csv'],
        'excel' => ['name' => 'Excel', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'extension' => 'xlsx'],
        'word'  => ['name' => 'Word', 'mime' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'extension' => 'docx'],
        'pdf'   => ['name' => 'PDF', 'mime' => 'application/pdf', 'extension' => 'pdf'],
        'html'  => ['name' => 'HTML', 'mime' => 'text/html', 'extension' => 'html'],
        'json'  => ['name' => 'JSON', 'mime' => 'application/json', 'extension' => 'json'],
        'sql'   => ['name' => 'SQL', 'mime' => 'text/plain', 'extension' => 'sql']
    ];

    private static function initPaths() {
        self::$exportConfigFile = __DIR__ . '/export_config.xml';
        self::$exportDir = dirname(__DIR__) . '/exports';
        if (!is_dir(self::$exportDir)) mkdir(self::$exportDir, 0755, true);
    }
    public static function deleteExportConfig($id)
    {
        self::initPaths();
        $exports = self::loadExportConfig();
        
        // FILTRADO ESTRICTO (Convertimos ambos a string para asegurar que coincidan)
        $newExports = array_filter($exports, function ($e) use ($id) { 
            return (string)$e['id'] !== (string)$id; 
        });

        // Verificamos si realmente se borró algo (opcional, para depurar)
        if (count($exports) === count($newExports)) {
            // No se encontró el ID, pero devolvemos true porque el resultado final es que "no existe"
            return true; 
        }

        // Regenerar archivo XML
        if (file_exists(self::$exportConfigFile)) {
            unlink(self::$exportConfigFile); // Borramos el viejo para evitar corrupción
        }
        
        // Guardar uno por uno los restantes
        foreach ($newExports as $e) {
            self::saveExportConfig($e);
        }
        
        return true;
    }

    /**
     * MANEJADOR DE PETICIONES
     */
    public function handleRequest()
    {
        // Limpiar buffer de salida para evitar corromper JSON/Archivos
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');

        try {
            $input = json_decode(file_get_contents('php://input'), true);
            if (empty($input) && isset($_GET['action'])) $input = $_GET;

            $action = $input['action'] ?? '';

            switch ($action) {
                case 'list_exports':
                    echo json_encode(['success' => true, 'exports' => self::loadExportConfig()]);
                    break;
                case 'delete_export':
                if (!isset($input['id'])) throw new Exception("ID no especificado para eliminar");
                
                // Ejecutamos la eliminación usando el ID forzado a string
                $res = self::deleteExportConfig((string)$input['id']);
                echo json_encode(['success' => $res]);
                break;
                case 'save_export':
                    if (!isset($input['export'])) throw new Exception("Datos de exportación no recibidos");
                    echo json_encode(['success' => self::saveExportConfig($input['export'])]);
                    break;

               case 'execute_export':
                    set_time_limit(300); 
                    // Pasamos el ID y también el array de variables que viene en el JSON
                    echo json_encode(self::executeExport($input['id'] ?? '', $input['variables'] ?? []));
                    break;

               // En handleRequest
            case 'preview_query':
                if (!isset($input['query'])) throw new Exception('Query requerida');
                // Añadimos $input['variables']
                echo json_encode(self::previewQuery($input['query'], $input['database'] ?? null, $input['limit'] ?? 10, $input['variables'] ?? []));
                break;

                case 'get_databases':
                    echo json_encode(ConfiguradorController::getDatabases());
                    break;

                default:
                    throw new Exception("Acción desconocida: $action");
            }
        } catch (Throwable $e) {
            if (ob_get_length()) ob_clean();
            http_response_code(500); // Error del servidor
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }


    // --- XML CONFIGURATION ---

    public static function loadExportConfig()
    {
        self::initPaths();
        if (!file_exists(self::$exportConfigFile)) return [];

        $content = file_get_contents(self::$exportConfigFile);
        if (empty($content)) return [];

        $xml = simplexml_load_string($content, 'SimpleXMLElement', LIBXML_NOCDATA);
        if ($xml === false) return [];

        $exports = [];
        foreach ($xml->export as $exp) {
            $exports[] = [
                'id' => (string) $exp->id,
                'name' => (string) $exp->name,
                'database' => (string) $exp->database,
                'query' => (string) $exp->query,
                'layout' => (string) $exp->layout,
                'format' => (string) $exp->format,
                // Configuraciones extras (JSON dentro de XML)
                'config' => json_decode((string)$exp->config, true)
            ];
        }
        return $exports;
    }

    public static function saveExportConfig($data)
    {
        self::initPaths();
        $exports = self::loadExportConfig();

        // Actualizar o Insertar
        $exists = false;
        foreach ($exports as &$e) {
            if ($e['id'] === $data['id']) {
                $e = array_merge($e, $data);
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            if (empty($data['id'])) $data['id'] = uniqid('rpt_');
            $exports[] = $data;
        }

        // Guardar XML
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;
        $root = $dom->createElement('exports');
        $dom->appendChild($root);

        foreach ($exports as $exp) {
            $node = $dom->createElement('export');
            
            $node->appendChild($dom->createElement('id', htmlspecialchars($exp['id'])));
            $node->appendChild($dom->createElement('name', htmlspecialchars($exp['name'])));
            $node->appendChild($dom->createElement('database', htmlspecialchars($exp['database'])));
            $node->appendChild($dom->createElement('format', htmlspecialchars($exp['format'])));
            
            // CDATA para contenido HTML/SQL complejo
            $qNode = $dom->createElement('query');
            $qNode->appendChild($dom->createCDATASection($exp['query']));
            $node->appendChild($qNode);

            $lNode = $dom->createElement('layout');
            $lNode->appendChild($dom->createCDATASection($exp['layout'] ?? ''));
            $node->appendChild($lNode);
            
            // Guardar config (JSON stringified)
            $cNode = $dom->createElement('config');
            $configStr = is_array($exp['config']) ? json_encode($exp['config']) : $exp['config'];
            $cNode->appendChild($dom->createCDATASection($configStr));
            $node->appendChild($cNode);

            $root->appendChild($node);
        }
        return $dom->save(self::$exportConfigFile) !== false;
    }

    // --- EJECUCIÓN ---

   public static function executeExport($id, $variables = [])
{
    self::initPaths();
    $exports = self::loadExportConfig();
    $config = null;
    foreach ($exports as $e) { if ($e['id'] === $id) { $config = $e; break; } }

    if (!$config) throw new Exception("Reporte no encontrado (ID: $id)");

    // --- A. PROCESAR SQL CON VARIABLES ---
    $sqlFinal = $config['query'];
    foreach ($variables as $key => $value) {
        // Limpieza básica de seguridad para el valor
        $safeVal = addslashes($value);
        if (!is_numeric($safeVal)) $safeVal = "'$safeVal'";
        
        // Reemplazar {{variable}} en el SQL
        $sqlFinal = str_replace("{{" . $key . "}}", $safeVal, $sqlFinal);
    }

    // 1. Obtener Datos con el SQL ya procesado
    $conn = self::getDbConnection($config['database']);
    $data = self::runQuery($conn, $sqlFinal);

    // --- B. PREPARAR LAYOUT (Reemplazar variables y filas) ---
    $htmlContent = $config['layout'];
    
    if (empty($htmlContent)) {
        $htmlContent = self::generateBasicTableHTML($data);
    } else {
        // 1. Reemplazar variables globales
        $htmlContent = str_replace('{{date}}', date('Y-m-d'), $htmlContent);
        $htmlContent = str_replace('{{report_name}}', $config['name'], $htmlContent);

        // 2. Reemplazar variables enviadas por URL en el HTML
        foreach ($variables as $key => $value) {
            $htmlContent = str_replace("{{" . $key . "}}", htmlspecialchars($value), $htmlContent);
        }

        // 3. PROCESAR EL BUCLE {{rows}}
        if (strpos($htmlContent, '{{rows}}') !== false) {
            $rowsHtml = "";
            foreach ($data as $index => $row) {
                $rowsHtml .= "<tr>";
                foreach ($row as $val) {
                    $rowsHtml .= "<td style='border:1px solid #ddd; padding:5px;'>" . ($val ?? '') . "</td>";
                }
                $rowsHtml .= "</tr>";
            }
            $htmlContent = str_replace('{{rows}}', $rowsHtml, $htmlContent);
        }

        // 4. MODO FICHA: Si no hay rows, reemplazar campos del primer registro
        if (!empty($data) && strpos($htmlContent, '{{rows}}') === false) {
            foreach ($data[0] as $key => $val) {
                $htmlContent = str_replace("{{" . $key . "}}", ($val ?? ''), $htmlContent);
            }
        }
    }

    // 3. Generar Archivo (Esto se mantiene igual en tu código)
    $filename = preg_replace('/[^a-z0-9]/i', '_', $config['name']) . '_' . date('His');
    $ext = self::$supportedFormats[$config['format']]['extension'];
    $filePath = self::$exportDir . "/$filename.$ext";
    $urlPath = "../../exports/$filename.$ext"; 

    switch ($config['format']) {
        case 'excel': self::toExcel($data, $filePath); break;
        case 'word':  self::toWord($htmlContent, $filePath); break;
        case 'pdf':   self::toPDF($htmlContent, $filePath, $config['config'] ?? []); break;
        case 'html':  file_put_contents($filePath, $htmlContent); break;
        case 'json':  file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT)); break;
        case 'csv':   self::toCSV($data, $filePath); break;
        case 'sql':   self::toSQL($data, $filePath, 'export_data'); break;
        default: throw new Exception("Formato '{$config['format']}' no soportado.");
    }

    return [
        'success' => true,
        'download_url' => $urlPath,
        'filename' => "$filename.$ext",
        'export' => ['name' => $config['name'], 'format' => $config['format']] // Para el Viewer
    ];
}

    // --- GENERADORES ---

    private static function toWord($html, $file)
    {
        // INTENTO 1: Usar PhpWord si está instalado
        if (class_exists('PhpOffice\PhpWord\PhpWord')) {
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            $section = $phpWord->addSection();
            // PhpWord no soporta CSS absoluto bien, pero intentará renderizar el HTML básico
            \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html, false, false);
            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($file);
        } 
        else {
            // INTENTO 2: Fallback a "HTML con extensión .doc" (Funciona en la mayoría de Words)
            // Agregamos cabeceras XML para que Word lo reconozca mejor
            $wordHTML = "
            <html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
            <head><meta charset='utf-8'><title>Export</title></head><body>$html</body></html>";
            file_put_contents($file, $wordHTML);
        }
    }

    private static function toExcel($data, $file)
    {
        if (!class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet')) throw new Exception("Instala PhpSpreadsheet con Composer");
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        if (!empty($data)) {
            // Headers
            $headers = array_keys($data[0]);
            $col = 'A';
            foreach ($headers as $h) {
                $sheet->setCellValue($col . '1', $h);
                $sheet->getStyle($col . '1')->getFont()->setBold(true);
                $col++;
            }
            // Datos
            $row = 2;
            foreach ($data as $r) {
                $col = 'A';
                foreach ($r as $val) {
                    $sheet->setCellValue($col . $row, $val);
                    $col++;
                }
                $row++;
            }
        }
        $writer = new Xlsx($spreadsheet);
        $writer->save($file);
    }

    private static function toPDF($html, $file, $config)
    {
        if (!class_exists('TCPDF')) throw new Exception("TCPDF no encontrado");

        // Orientación
        $orient = (isset($config['orientation']) && $config['orientation'] == 'landscape') ? 'L' : 'P';
        $size = (isset($config['size'])) ? strtoupper($config['size']) : 'A4';

        $pdf = new TCPDF($orient, 'mm', $size, true, 'UTF-8', false);
        $pdf->SetMargins(15, 15, 15); // Márgenes base
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // IMPORTANTE: TCPDF necesita estilos inline para posicionamiento absoluto
        // El diseñador visual usa position:absolute, TCPDF lo soporta parcialmente.
        // Convertimos algunos estilos para compatibilidad si es necesario.
        
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output($file, 'F');
    }

    private static function toCSV($data, $file)
    {
        $fp = fopen($file, 'w');
        fputs($fp, "\xEF\xBB\xBF"); // BOM UTF-8 para Excel
        if (!empty($data)) {
            fputcsv($fp, array_keys($data[0]));
            foreach ($data as $row) fputcsv($fp, $row);
        }
        fclose($fp);
    }

    private static function toSQL($data, $file, $table)
    {
        $sql = "";
        foreach ($data as $row) {
            $vals = array_map(function($v) { return "'" . addslashes($v) . "'"; }, array_values($row));
            $sql .= "INSERT INTO `$table` VALUES (" . implode(", ", $vals) . ");\n";
        }
        file_put_contents($file, $sql);
    }

    // --- UTILIDADES ---

    private static function getDbConnection($dbName)
    {
        $conn = ConfiguradorController::getConnection(); // Asumiendo que devuelve mysqli
        if ($dbName && $conn instanceof mysqli) {
            if (!$conn->select_db($dbName)) throw new Exception("Base de datos '$dbName' no existe.");
        }
        return $conn;
    }

    private static function runQuery($conn, $sql)
    {
        // SEGURIDAD BÁSICA: Solo permitir SELECT
        if (stripos(trim($sql), 'SELECT') !== 0) {
            throw new Exception("Por seguridad, solo se permiten consultas SELECT.");
        }

        $result = $conn->query($sql);
        if (!$result) throw new Exception("Error SQL: " . $conn->error);
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public static function previewQuery($sql, $db, $limit)
    {
        try {
            $conn = self::getDbConnection($db);
            // Inyectar LIMIT si no existe para preview rápida
            if (stripos($sql, 'LIMIT') === false) $sql .= " LIMIT " . (int)$limit;
            
            $data = self::runQuery($conn, $sql);
            
            // Extraer columnas
            $columns = [];
            if (!empty($data)) {
                foreach (array_keys($data[0]) as $k) $columns[] = ['name' => $k];
            }
            return ['success' => true, 'preview' => ['columns' => $columns, 'rows' => $data]];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private static function generateBasicTableHTML($data)
    {
        $h = '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;"><thead><tr style="background:#eee;">';
        if (empty($data)) return '<p>Sin resultados</p>';
        foreach (array_keys($data[0]) as $k) $h .= "<th>$k</th>";
        $h .= '</tr></thead><tbody>';
        foreach ($data as $r) {
            $h .= '<tr>';
            foreach ($r as $v) $h .= "<td>$v</td>";
            $h .= '</tr>';
        }
        return $h . '</tbody></table>';
    }
}


// Ejecutar si se llama directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $c = new ExportController();
    $c->handleRequest();
}
?>