<?php
// app/CRUDGeneratorController.php

// 1. CAZADOR DE ERRORES: Si PHP muere, esto te dirá por qué en formato JSON
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && ($error['type'] === E_ERROR || $error['type'] === E_PARSE || $error['type'] === E_CORE_ERROR)) {
        ob_clean(); // Limpiar cualquier salida corrupta
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Error Fatal PHP: ' . $error['message'] . ' en línea ' . $error['line']]);
        exit;
    }
});

ob_start();

require_once 'ConfiguradorController.php';
require_once 'ViewSchemaController.php';

class CRUDGeneratorController
{
    private $basePath;
    private $viewSchema;

    public function __construct()
    {
        $this->basePath = dirname(__DIR__) . '/gen/';
        $this->viewSchema = new ViewSchemaController();
    }

    public function generateAll($database)
    {
        if (empty($database)) $this->jsonResponse(['success' => false, 'error' => 'Base de datos no especificada']);

        $schema = $this->viewSchema->getEsquemaBD($database);
        if (!$schema) $this->jsonResponse(['success' => false, 'error' => 'Esquema no encontrado.']);

        $dbPath = $this->basePath . $database . '/';
        if (!is_dir($dbPath)) {
            if (!mkdir($dbPath, 0777, true)) {
                $this->jsonResponse(['success' => false, 'error' => 'No se pudo crear la carpeta: ' . $dbPath]);
            }
        }

        $generated = [];
        $activeTables = [];

        foreach ($schema['tablas'] as $tabla) {
            $genCrud = $tabla['gen_crud'] ?? 'true';

            if ($genCrud === 'true') {
                $this->generateApiController($dbPath, $tabla, $database, $schema);
                $this->generateSmartView($dbPath, $tabla);
                $this->generateGeminiApi($dbPath);
                $generated[] = $tabla['nombre'];
                $activeTables[] = $tabla;
            }
        }

        if (!empty($activeTables)) {
            $this->generateDashboard($dbPath, $activeTables, $database);
        }

        $this->generateExports($dbPath, $schema, $database);
        
        return ['success' => true, 'tables' => $generated];
    }
    
    /**
     * Genera archivos schema.json y schema.xml en la carpeta de destino
     */
    private function generateExports($path, $schema, $dbName)
    {
        $jsonContent = json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($path . 'schema.json', $jsonContent);

        $xml = new SimpleXMLElement("<?xml version=\"1.0\" encoding=\"UTF-8\"?><database></database>");
        $xml->addAttribute('name', $dbName);
        $xml->addAttribute('generated_at', date('Y-m-d H:i:s'));

        if (isset($schema['tablas'])) {
            foreach ($schema['tablas'] as $tablaData) {
                $tablaNode = $xml->addChild('table');
                $tablaNode->addAttribute('name', $tablaData['nombre']);
                
                if (isset($tablaData['columnas'])) {
                    $colsNode = $tablaNode->addChild('columns');
                    foreach ($tablaData['columnas'] as $colData) {
                        $colNode = $colsNode->addChild('column');
                        $colNode->addAttribute('name', $colData['nombre']);
                        $colNode->addAttribute('type', $colData['tipo']);
                        
                        if(isset($colData['label'])) $colNode->addAttribute('label', $colData['label']);
                        if (isset($colData['required']) && $colData['required']) $colNode->addAttribute('required', 'true');
                    }
                }
            }
        }

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        file_put_contents($path . 'schema.xml', $dom->saveXML());
    }

    /**
     * LÓGICA DE REEMPLAZO ROBUSTA (SIN REGEX)
     * Usa strpos para evitar errores de memoria o recursión en archivos grandes.
     */
   /**
     * LÓGICA DE REEMPLAZO ROBUSTA
     * Corrección: Se definieron los tags HTML que estaban vacíos.
     */
    /**
     * LÓGICA DE REEMPLAZO ROBUSTA (CORREGIDA)
     */
   private function updateSegment($content, $markerName, $newContent) {
        $startTagHTML = "";
        $endTagHTML   = "";
        
        $startTagJS   = "// MARKER_{$markerName}_START";
        $endTagJS     = "// MARKER_{$markerName}_END";

        $posStart = strpos($content, $startTagHTML);
        $posEnd   = strpos($content, $endTagHTML);

        if ($posStart !== false && $posEnd !== false && $posEnd > $posStart) {
            $before = substr($content, 0, $posStart + strlen($startTagHTML));
            $after  = substr($content, $posEnd);
            return $before . "\n" . $newContent . "\n" . $after;
        }

        $posStartJS = strpos($content, $startTagJS);
        $posEndJS   = strpos($content, $endTagJS);

        if ($posStartJS !== false && $posEndJS !== false && $posEndJS > $posStartJS) {
            $before = substr($content, 0, $posStartJS + strlen($startTagJS));
            $after  = substr($content, $posEndJS);
            return $before . "\n" . $newContent . "\n" . $after;
        }

        return $content;
    }
  private function generateDashboard($path, $tablas, $dbName)
    {
        if (file_exists($path . 'index.php')) return;

        $menuItems = "";
        $firstTable = "";

        foreach ($tablas as $t) {
            $name = ucfirst(str_replace('_', ' ', $t['nombre']));
            $link = ucfirst($t['nombre']) . '_view.php';
            if (empty($firstTable)) $firstTable = $link;

            $menuItems .= "
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='$link' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> $name
                </a>
            </li>";
        }

        $html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | $dbName</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sb-width: 260px; --sb-width-collapsed: 70px; --header-h: 65px; --primary: #4f46e5; --bg-body: #f1f5f9; --bg-sidebar: #0f172a; --text-sidebar: #94a3b8; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); overflow: hidden; margin: 0; display: flex; height: 100vh; }
        #sidebar { width: var(--sb-width); background: var(--bg-sidebar); display: flex; flex-direction: column; transition: width 0.3s; z-index: 50; flex-shrink: 0; white-space: nowrap; }
        #sidebar.collapsed { width: var(--sb-width-collapsed); }
        .brand { height: var(--header-h); display: flex; align-items: center; padding: 0 1.5rem; color: white; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.05); overflow: hidden; }
        .brand i { min-width: 30px; font-size: 1.25rem; color: var(--primary); }
        .collapsed .brand span { opacity: 0; }
        .menu-scroll { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 1rem 0.75rem; }
        .menu-scroll::-webkit-scrollbar { width: 5px; }
        .menu-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .nav-header { font-size: 0.75rem; text-transform: uppercase; color: #475569; margin: 1rem 0 0.5rem 0.5rem; font-weight: 700; }
        .collapsed .nav-header { display: none; }
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: var(--text-sidebar); border-radius: 0.5rem; transition: all 0.2s; margin-bottom: 2px; cursor: pointer; position: relative; }
        .nav-link i { min-width: 24px; font-size: 1.1rem; margin-right: 12px; text-align: center; }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #e2e8f0; }
        .nav-link.active { background: rgba(79, 70, 229, 0.15); color: #818cf8; font-weight: 500; }
        .nav-link.active::before { content: ''; position: absolute; left: 0; top: 15%; height: 70%; width: 3px; background: var(--primary); border-radius: 0 4px 4px 0; }
        .collapsed .nav-link { justify-content: center; padding: 0.75rem 0; }
        .collapsed .nav-link i { margin-right: 0; }
        .collapsed .nav-link span { display: none; }
        #main-content { flex: 1; display: flex; flex-direction: column; position: relative; min-width: 0; }
        header { height: var(--header-h); background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 1.5rem; border-bottom: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 40; }
        .btn-toggle { background: transparent; border: none; font-size: 1.2rem; color: #334155; cursor: pointer; padding: 5px; border-radius: 5px; }
        .btn-toggle:hover { background: #f1f5f9; }
        .iframe-wrapper { flex: 1; position: relative; background: white; overflow: hidden; }
        iframe { width: 100%; height: 100%; border: none; display: block; }
    </style>
</head>
<body>
    <nav id="sidebar">
        <div class="brand"><i class="fas fa-database"></i><span class="ms-2 fs-5 text-truncate">$dbName</span></div>
        <div class="menu-scroll" id="menuContainer">
            <div class="nav-header">Tablas</div>
            $menuItems
            <div class="nav-header mt-4">Sistema</div>
            <a href="../../views/dashboard.php" class="nav-link text-danger"><i class="fas fa-power-off"></i><span>Salir</span></a>
        </div>
    </nav>
    <main id="main-content">
        <header>
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle" id="toggleBtn"><i class="fas fa-bars"></i></button>
                <h5 class="m-0 fw-bold text-secondary" id="pageTitle">Panel Principal</h5>
            </div>
        </header>
        <div class="iframe-wrapper">
            <iframe name="contentFrame" id="contentFrame" src="$firstTable"></iframe>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const menuContainer = document.getElementById('menuContainer');
            const pageTitle = document.getElementById('pageTitle');

            if (window.innerWidth > 768 && localStorage.getItem('sidebarState') === 'collapsed') {
                sidebar.classList.add('collapsed');
            }

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
            });

            menuContainer.addEventListener('click', (e) => {
                const link = e.target.closest('.nav-link');
                if (!link || link.href.includes('dashboard.php')) return;
                
                if (link.getAttribute('target') === 'contentFrame') {
                    document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
                    link.classList.add('active');
                    const text = link.querySelector('span')?.innerText;
                    if(text) pageTitle.innerText = text;
                }
            });
        });
    </script>
</body>
</html>
HTML;
        file_put_contents($path . 'index.php', $html);
    }
   private function generateApiController($path, $tabla, $dbName, $schema = null)
    {
        $name = ucfirst($tabla['nombre']);
        $tableName = $tabla['nombre'];
        $passwordCols = [];
        $displayCol = 'id';
        
        $selectCols = "t1.*";
        $joins = "";
        $joinIdx = 2; 

        foreach ($tabla['columnas'] as $c) {
            if ($c['tipo'] === 'password') $passwordCols[] = $c['nombre'];
            if (in_array(strtolower($c['nombre']), ['nombre', 'name', 'titulo', 'descripcion', 'email', 'razon_social'])) $displayCol = $c['nombre'];
            
            $targetTable = $c['fk']['tabla'] ?? ($c['target'] ?? null);
            $isFkType = in_array($c['tipo'], ['select', 'select2', 'select_tabla']);

            if ($targetTable && $isFkType) {
                $fkCol = $c['nombre'];
                $alias = "t" . $joinIdx;
                $targetDisplayCol = 'id'; 

                if ($schema && isset($schema['tablas'])) {
                    foreach ($schema['tablas'] as $st) {
                        if ($st['nombre'] === $targetTable) {
                            foreach ($st['columnas'] as $sc) {
                                if (in_array(strtolower($sc['nombre']), ['nombre', 'name', 'titulo', 'descripcion', 'email', 'razon_social'])) {
                                    $targetDisplayCol = $sc['nombre'];
                                    break;
                                }
                            }
                            break;
                        }
                    }
                }
                $selectCols .= ", $alias.$targetDisplayCol AS {$fkCol}_display";
                $joins .= " LEFT JOIN $targetTable AS $alias ON t1.$fkCol = $alias.id";
                $joinIdx++;
            }
        }

        $passwordLogic = "";
        if (!empty($passwordCols)) {
            foreach ($passwordCols as $col) {
                $passwordLogic .= "            if(!empty(\$input['$col'])) {\n";
                $passwordLogic .= "                \$input['$col'] = password_hash(\$input['$col'], PASSWORD_DEFAULT);\n";
                $passwordLogic .= "            } else {\n";
                $passwordLogic .= "                unset(\$input['$col']);\n";
                $passwordLogic .= "            }\n";
            }
        }

        $php = "<?php\nob_start();\nerror_reporting(0);\n";
        $php .= "require_once '../../app/SchemaController.php';\n";
        $php .= "\$db = new SchemaController();\n\$db->setDatabase('$dbName');\n\n";
        $php .= "\$input = json_decode(file_get_contents('php://input'), true);\nif (!\$input) \$input = \$_REQUEST;\n\$action = \$input['action'] ?? '';\n\n";
        $php .= "header('Content-Type: application/json; charset=utf-8');\n\n";
        $php .= "try {\n    \$res = ['success'=>false, 'error'=>'Sin acción'];\n    switch(\$action) {\n";
        $php .= "        case 'list': \n";
        $php .= "            \$start = isset(\$input['start']) ? (int)\$input['start'] : 0;\n";
        $php .= "            \$length = isset(\$input['length']) ? (int)\$input['length'] : 10;\n";
        $php .= "            \$data = \$db->executeSQL(\"SELECT $selectCols FROM $tableName AS t1 $joins LIMIT \$start, \$length\");\n";
        $php .= "            \$total = \$db->executeSQL(\"SELECT COUNT(*) as count FROM $tableName\");\n";
        $php .= "            \$res = ['success' => true, 'draw' => (int)(\$input['draw'] ?? 0), 'recordsTotal' => \$total['data'][0]['count'], 'recordsFiltered' => \$total['data'][0]['count'], 'data' => \$data['data'] ?? []];\n";
        $php .= "            break;\n";
        $php .= "        case 'create': unset(\$input['action'], \$input['id']);\n$passwordLogic            \$res = \$db->insert('$tableName', \$input); break;\n";
        $php .= "        case 'update': \$id=\$input['id']; unset(\$input['action'], \$input['id']);\n$passwordLogic            \$res = \$db->update('$tableName', ['id'=>\$id], \$input); break;\n";
        $php .= "        case 'delete': \$res = \$db->delete('$tableName', ['id'=>\$input['id']]); break;\n";
        $php .= "        case 'search_modal': \$data = \$db->executeSQL(\"SELECT * FROM $tableName LIMIT 100\"); \$res = ['success'=>true, 'data'=> \$data['data'] ?? []]; break;\n";
        $php .= "        default: \$res = ['success'=>false, 'error'=>'Acción no válida'];\n    }\n";
        $php .= "    ob_clean();\n    echo json_encode(\$res);\n} catch(Exception \$e) {\n    ob_clean();\n    echo json_encode(['success'=>false, 'error'=>\$e->getMessage()]);\n}\nexit;\n";

        file_put_contents($path . $name . 'Controller.php', $php);
    }

   private function generateSmartView($path, $tabla)
    {
        $name = ucfirst($tabla['nombre']);
        $controllerName = $name . 'Controller.php';
        $filePath = $path . $name . '_view.php';

        $formFields = "";
        $dtColumns = "";
        $jsInit = "";

        foreach ($tabla['columnas'] as $col) {
            $type = $col['tipo'];
            $colName = $col['nombre'];
            $label = ucfirst($col['label'] ?? str_replace('_', ' ', $colName));
            $isRequired = (isset($col['required']) && ($col['required'] === 'true' || $col['required'] === true));
            $reqAttr = $isRequired ? 'required' : '';
            $star = $isRequired ? '<span class="req-asterisk text-danger">*</span>' : '';

            // 1. CONFIGURACIÓN DE DATATABLES
            if ($type === 'pk') {
                $dtColumns .= "{ data: '$colName', title: 'ID', width: '50px', className: 'fw-bold' },\n";
                $formFields .= "<input type='hidden' id='$colName' name='$colName'>\n";
                continue;
            } elseif ($type === 'imagen' || $type === 'img') {
                $dtColumns .= "{ data: '$colName', title: '$label', render: d => d && d.startsWith('data:') ? `<img src='\${d}' height='40' class='rounded border cursor-pointer' onclick='Swal.fire({imageUrl: \"\${d}\", showConfirmButton: false})'>` : '<span class=\"text-muted\">-</span>' },\n";
            } elseif ($type === 'password') {
                $dtColumns .= "{ data: '$colName', title: '$label', render: () => '******' },\n";
            } elseif ($type === 'file') {
                $dtColumns .= "{ data: '$colName', title: '$label', render: d => d ? `<a href='\${d}' download class='text-primary'><i class='fas fa-download'></i></a>` : '-' },\n";
            } elseif ($type === 'checkbox' || $type === 'boolean') {
                $dtColumns .= "{ data: '$colName', title: '$label', render: d => (d==1||d=='1') ? '<span class=\"badge bg-success\">SÍ</span>' : '<span class=\"badge bg-secondary\">NO</span>' },\n";
            } elseif (in_array($type, ['select', 'select2', 'select_tabla'])) {
                // Mostramos la columna _display que crea el controlador
                $dtColumns .= "{ data: '{$colName}_display', title: '$label', defaultContent: '<span class=\"text-muted\">-</span>' },\n";
            } else {
                $dtColumns .= "{ data: '$colName', title: '$label', defaultContent: '<span class=\"text-muted\">-</span>', render: d => (typeof d === 'string' && d.length>40) ? d.substring(0,37)+'...' : d },\n";
            }

            // 2. CONFIGURACIÓN DEL FORMULARIO (ESTILO GOOGLE FORMS)
            $formFields .= "<div class='g-card group mb-3'>\n";
            $formFields .= "    <div class='g-card-indicator'></div>\n";
            $formFields .= "    <div class='d-flex justify-content-between align-items-center mb-2'>\n";
            $formFields .= "        <label class='fw-bold mb-0 text-dark'>$label $star</label>\n";
            $formFields .= "        <button type='button' class='btn btn-link text-muted p-0 text-decoration-none' onclick=\"speakText('Por favor responde: $label', this)\" title='Escuchar'><i class='fas fa-volume-up'></i></button>\n";
            $formFields .= "    </div>\n";

            switch ($type) {
                case 'select_tabla': // Equivalente al TableBox Modal
                    $targetTable = $col['fk']['tabla'] ?? 'desconocida';
                    $formFields .= "
                    <div class='d-flex gap-2 align-items-center mt-2'>
                        <input type='hidden' id='hidden_$colName' name='$colName' $reqAttr>
                        <input type='text' id='display_$colName' class='g-input bg-light cursor-pointer' placeholder='Haz clic en Buscar ->' readonly onclick=\"openTableBox('$targetTable', 'id', 'hidden_$colName', 'display_$colName')\">
                        <button type='button' class='btn btn-outline-primary btn-sm' onclick=\"openTableBox('$targetTable', 'id', 'hidden_$colName', 'display_$colName')\"><i class='fas fa-search'></i> Buscar</button>
                    </div>\n";
                    break;

                case 'select':
                case 'select2':
                    $targetTable = $col['target'] ?? ($col['fk']['tabla'] ?? null);
                    if ($targetTable) {
                        $formFields .= "<select class='g-input select2-relation' id='$colName' name='$colName' data-table='$targetTable' data-display='nombre' style='width:100%' $reqAttr><option value=''>Cargando...</option></select>\n";
                    } else {
                        // Select estático si no hay target
                        $formFields .= "<select class='g-input' id='$colName' name='$colName' $reqAttr><option value=''>- Seleccione -</option></select>\n";
                    }
                    break;

                case 'imagen':
                case 'img':
                case 'file':
                    $accept = ($type === 'file') ? '*/*' : 'image/*';
                    $formFields .= "<input type='file' accept='$accept' class='g-input form-control-sm' onchange=\"encodeFileAsBase64(this, '$colName')\" $reqAttr>\n";
                    $formFields .= "<input type='hidden' id='hidden_$colName' name='$colName'>\n";
                    $formFields .= "<div id='preview_$colName' class='mt-2 small text-muted'></div>\n";
                    break;

                case 'password':
                    $formFields .= "<input type='password' class='g-input' id='$colName' name='$colName' placeholder='Dejar vacío para no cambiar'>\n";
                    break;

                case 'boolean':
                case 'checkbox':
                    $formFields .= "<div class='form-check mt-2'><input class='form-check-input' type='checkbox' id='$colName' name='$colName' value='1' $reqAttr><label class='form-check-label' for='$colName'>Marcar esta opción</label></div>\n";
                    break;

                case 'textarea':
                    $formFields .= "
                    <div class='position-relative'>
                        <textarea class='g-input pe-4' id='$colName' name='$colName' rows='2' placeholder='Tu respuesta...' $reqAttr></textarea>
                        <button type='button' class='btn btn-link position-absolute top-0 end-0 text-muted p-1' onclick=\"startDictation('$colName', this)\"><i class='fas fa-microphone'></i></button>
                    </div>\n";
                    break;

                default:
                    $itype = in_array($type, ['number', 'date', 'time', 'color', 'email']) ? $type : 'text';
                    $formFields .= "
                    <div class='position-relative d-flex align-items-center'>
                        <input type='$itype' class='g-input pe-4' id='$colName' name='$colName' placeholder='Tu respuesta...' $reqAttr>
                        <button type='button' class='btn btn-link position-absolute end-0 text-muted p-1' onclick=\"startDictation('$colName', this)\"><i class='fas fa-microphone'></i></button>
                    </div>\n";
                    break;
            }
            $formFields .= "</div>\n";
        }

        $dtColumns .= "{ data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '90px', render: row => { const b64 = btoa(unescape(encodeURIComponent(JSON.stringify(row)))); return `<div class='btn-group'><button class='btn btn-sm btn-light border text-primary' onclick=\"editItem('\${b64}')\"><i class='fas fa-edit'></i></button><button class='btn btn-sm btn-light border text-danger' onclick=\"deleteItem('\${row.id}')\"><i class='fas fa-trash'></i></button></div>`; } }";

        if (file_exists($filePath)) {
            $currentContent = file_get_contents($filePath);
            $currentContent = $this->updateSegment($currentContent, 'FORM', $formFields);
            $currentContent = $this->updateSegment($currentContent, 'COLUMNS', $dtColumns);
            file_put_contents($filePath, $currentContent);
        } else {
            $html = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión $name</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #4f46e5; --secondary-bg: #f8fafc; }
        body { background-color: var(--secondary-bg); font-family: 'Inter', sans-serif; color: #334155; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px 12px 0 0 !important; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #4338ca; border-color: #4338ca; }
        
        /* Modal Estilo Google Forms */
        .modal-content { background-color: #f0f4f8; border: none; border-radius: 16px; }
        .modal-header { background: white; border-bottom: 1px solid #e2e8f0; color: #1e293b; border-radius: 16px 16px 0 0; }
        .modal-footer { background: white; border-top: 1px solid #e2e8f0; border-radius: 0 0 16px 16px; }
        
        .g-card { background: white; border-radius: 12px; padding: 1.5rem; border: 1px solid #e2e8f0; position: relative; overflow: hidden; transition: box-shadow 0.2s; }
        .g-card:focus-within { box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: #c7d2fe; }
        .g-card-indicator { position: absolute; left: 0; top: 0; bottom: 0; width: 0; background-color: var(--primary-color); transition: width 0.2s; }
        .g-card:focus-within .g-card-indicator { width: 5px; }
        
        .g-input { width: 100%; background: transparent; border: none; border-bottom: 1px solid #cbd5e1; padding: 0.5rem 0; font-size: 0.95rem; color: #1e293b; outline: none !important; box-shadow: none !important; transition: border-color 0.2s; }
        .g-input:focus { border-bottom: 2px solid var(--primary-color); }
        
        .select2-container--default .select2-selection--single { background: transparent; border: none; border-bottom: 1px solid #cbd5e1; border-radius: 0; height: 38px; outline: none !important; }
        .select2-container--default.select2-container--focus .select2-selection--single { border-bottom: 2px solid var(--primary-color); }
        
        .mic-listening { animation: pulse-red 1.5s infinite; color: #ef4444 !important; }
        @keyframes pulse-red { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.2); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body class="p-4">
<div class="container-fluid max-w-7xl mx-auto">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-light p-3 rounded-circle me-3 text-primary"><i class="fas fa-table fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">$name</h4><small class="text-muted">Gestión de registros</small></div>
            </div>
            <button class="btn btn-primary shadow-sm rounded-pill px-4" onclick="openModal()"><i class="fas fa-plus me-2"></i> Nuevo Registro</button>
        </div>
        <div class="card-body"><table id="table" class="table table-hover w-100 nowrap align-middle"></table></div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2 text-primary"></i> Formulario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="bg-white rounded-3 p-4 mb-4 border shadow-sm border-top border-primary border-4">
                    <h3 class="fw-bold text-dark mb-1">Completar Datos</h3>
                    <p class="text-muted small mb-0">Rellena los campos a continuación. Los campos con <span class="text-danger">*</span> son obligatorios.</p>
                </div>
                
                <form id="form" onsubmit="return false;">
                    $formFields
                    </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary px-4" id="btn-save" onclick="save()">
                    <i class="fas fa-save me-1"></i> Guardar Respuestas
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = '$controllerName';
    let table, modal;
    
    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json" },
            columns: [
                // MARKER_COLUMNS_START
                $dtColumns
                // MARKER_COLUMNS_END
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
        
        fetchRelationsForForm();
    });

    async function fetchRelationsForForm() {
        const selects = document.querySelectorAll('.select2-relation');
        for(let select of selects) {
            const targetTable = select.getAttribute('data-table');
            const displayField = select.getAttribute('data-display') || 'id';
            try {
                const res = await fetch(targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + 'Controller.php', { 
                    method: 'POST', body: JSON.stringify({action:'search_modal'})
                });
                const json = await res.json();
                let html = '<option value="">Elige una opción...</option>';
                if(json.success && json.data) {
                    json.data.forEach(row => {
                        let val = row[displayField] || row.nombre || row.name || row.id;
                        html += `<option value="\${row.id}">\${val}</option>`;
                    });
                }
                select.innerHTML = html;
                $(select).select2({ dropdownParent: $('#modal') });
            } catch(e){ console.error(e); }
        }
    }

    function openTableBox(targetTable, displayField, hiddenInputId, displayInputId) {
        Swal.fire({
            title: `<div class="text-start fs-5 fw-bold"><i class="fas fa-search text-primary me-2"></i> Buscar en \${targetTable}</div>`,
            html: `<div class="text-start mt-3 border rounded p-2"><table id="swal-tablebox" class="table table-sm table-hover w-100"></table></div>`,
            width: '800px', showConfirmButton: false, showCloseButton: true,
            didOpen: async () => {
                Swal.showLoading();
                try {
                    const ctrl = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + 'Controller.php';
                    const res = await fetch(ctrl, { method: 'POST', body: JSON.stringify({action:'search_modal'}) });
                    const json = await res.json();
                    Swal.hideLoading();
                    
                    if (json.success && json.data.length > 0) {
                        let cols = Object.keys(json.data[0]).filter(k => !['created_at','updated_at','created_by'].includes(k));
                        let theadHtml = '<tr>';
                        let dtCols = cols.map(c => { theadHtml += `<th>\${c}</th>`; return {data: c}; });
                        theadHtml += '<th>Acción</th></tr>';
                        dtCols.push({ data: null, orderable: false, render: function(d,t,r) {
                            let safeId = r.id; let safeText = r[displayField] || r.nombre || r.name || r.id;
                            return `<button onclick="selectTb('\${hiddenInputId}','\${displayInputId}','\${safeId}','\${safeText}')" class="btn btn-sm btn-primary">Elegir</button>`;
                        }});
                        
                        document.getElementById('swal-tablebox').innerHTML = `<thead>\${theadHtml}</thead><tbody></tbody>`;
                        $('#swal-tablebox').DataTable({ data: json.data, columns: dtCols, pageLength: 5, lengthChange: false });
                    } else {
                        document.getElementById('swal-tablebox').innerHTML = '<tr><td class="text-center p-4">Sin datos</td></tr>';
                    }
                } catch(e) { Swal.showValidationMessage('Error al cargar'); }
            }
        });
    }

    window.selectTb = function(hid, did, val, txt) {
        $('#'+hid).val(val);
        $('#'+did).val(txt).addClass('fw-bold text-primary bg-light');
        Swal.close();
    }

    function encodeFileAsBase64(input, id) {
        if(input.files[0]) {
            const r = new FileReader();
            $('#preview_'+id).html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
            r.onload = e => { 
                $('#hidden_'+id).val(e.target.result); 
                $('#preview_'+id).html('<i class="fas fa-check text-success"></i> Archivo listo');
            };
            r.readAsDataURL(input.files[0]);
        }
    }

    function speakText(text, btn) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel(); 
        const u = new SpeechSynthesisUtterance(text); u.lang = 'es-ES';
        const i = btn.querySelector('i'); i.classList.replace('text-muted', 'text-primary'); i.classList.add('fa-beat');
        u.onend = () => { i.classList.replace('text-primary', 'text-muted'); i.classList.remove('fa-beat'); };
        window.speechSynthesis.speak(u);
    }

    function startDictation(id, btn) {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) return Swal.fire('Error','Navegador no soporta voz','info');
        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        const rec = new SR(); rec.lang = 'es-ES';
        rec.onstart = () => btn.classList.add('mic-listening');
        rec.onresult = e => { 
            let t = e.results[0][0].transcript; let inp = $('#'+id);
            inp.val(inp.is('textarea') && inp.val() ? inp.val()+' '+t : t); 
        };
        rec.onend = () => btn.classList.remove('mic-listening');
        rec.onerror = () => btn.classList.remove('mic-listening');
        rec.start();
    }

    function openModal() { 
        $('#form')[0].reset(); $('#record-id').val(''); 
        $('.select2-relation').val('').trigger('change');
        $('input[type="hidden"]').val('');
        $('div[id^="preview_"]').html('');
        $('input[id^="display_"]').removeClass('fw-bold text-primary bg-light');
        $('#mTitle').html('<i class="fas fa-plus-circle me-2 text-primary"></i> Nuevo Registro'); 
        modal.show(); 
    }
    
    function editItem(b64) { 
        const row = JSON.parse(decodeURIComponent(escape(atob(b64))));
        openModal();
        $('#mTitle').html(`<i class="fas fa-edit me-2 text-primary"></i> Editar Registro #\${row.id}`);
        $('#record-id').val(row.id);
        
        Object.keys(row).forEach(k => {
            const el = document.getElementById(k);
            const hid = document.getElementById('hidden_'+k);
            const dis = document.getElementById('display_'+k);
            
            if(hid && dis) { 
                hid.value = row[k]; dis.value = 'ID Asignado: ' + row[k]; dis.classList.add('fw-bold','text-primary'); 
            } else if(hid && k.includes('img') || k.includes('file')) {
                hid.value = row[k]; $('#preview_'+k).html('<i class="fas fa-check text-success"></i> Archivo guardado');
            } else if(el) {
                if(el.type === 'checkbox') el.checked = (row[k] == 1);
                else if(el.type === 'date' && row[k]) $(el).val(row[k].split(' ')[0]);
                else $(el).val(row[k]);
                if($(el).hasClass('select2-relation')) $(el).trigger('change');
            }
        });
    }

    async function save() { 
        if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }
        
        const btn = document.getElementById('btn-save');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...'; btn.disabled = true;
        
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create';
        
        // Limpieza de nulos
        Object.keys(data).forEach(k => { if(data[k] === '') data[k] = null; });
        
        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { Swal.fire({icon:'success', title:'Guardado', timer:1500, showConfirmButton:false}); modal.hide(); table.ajax.reload(); } 
            else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Error de red', 'error'); } 
        finally { btn.innerHTML = '<i class="fas fa-save"></i> Guardar Respuestas'; btn.disabled = false; }
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true, confirmButtonColor: '#ef4444' }).then(async r => { 
            if(r.isConfirmed) { await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); table.ajax.reload(); } 
        }); 
    }
</script>
</body>
</html>
HTML;
            file_put_contents($filePath, $html);
        }
    }

    private function jsonResponse($data) {
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    

/**
     * Genera el archivo puente para edición remota (Gemini API)
     */
    private function generateGeminiApi($path)
    {
        // Usamos NOWDOC (<<<'PHP') para que no interprete las variables $
        $content = <<<'PHP'
<?php
/**
 * gemini_api.php
 * * API BRIDGE PARA EDICIÓN REMOTA (GEMINI / EXTERNAL APPS)
 * -------------------------------------------------------
 * Este script permite listar, leer y escribir archivos en el servidor
 * mediante peticiones HTTP GET y POST.
 * * USO:
 * - Navegador (sin params): Muestra esta documentación.
 * - GET ?bd=nombre_bd: Lista archivos.
 * - GET ?bd=nombre_bd&file=archivo.php: Lee contenido.
 * - POST (JSON body): Escribe contenido.
 */

// CONFIGURACIÓN DE SEGURIDAD (¡CAMBIA ESTO!)
$API_SECRET = "12345"; // Token simple para evitar ediciones no autorizadas

// HEADERS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, X-Token");

// 1. VALIDACIÓN DE PARÁMETROS BÁSICOS
$database = $_GET['bd'] ?? null;
$token    = $_GET['token'] ?? $_SERVER['HTTP_X_TOKEN'] ?? null;
$method   = $_SERVER['REQUEST_METHOD'];

// 2. SI NO HAY BASE DE DATOS, MOSTRAMOS LA DOCUMENTACIÓN
if (!$database && $method === 'GET') {
    mostrarDocumentacion();
    exit;
}

// 3. SEGURIDAD: VERIFICAR TOKEN (Opcional: comenta si estás en local y confías)
// if ($token !== $API_SECRET) {
//     http_response_code(403);
//     die(json_encode(["error" => "Acceso denegado: Token inválido"]));
// }

// 4. DEFINIR RUTA
$baseDir = __DIR__ . "/../../gen/"; // Ajusta según tu estructura de carpetas
$path    = realpath($baseDir . $database . "/");

if (!$path || !is_dir($path)) {
    http_response_code(404);
    die(json_encode(["error" => "Base de datos '$database' no encontrada en: $baseDir"]));
}

// 5. LÓGICA DE LA API

// --- MODO LECTURA (GET) ---
if ($method === 'GET') {
    $file = $_GET['file'] ?? null;

    if ($file) {
        // A. LEER ARCHIVO ESPECÍFICO
        $filePath = realpath($path . "/" . $file);
        
        // Seguridad: Evitar Path Traversal (../)
        if ($filePath && strpos($filePath, $path) === 0 && file_exists($filePath)) {
            header('Content-Type: text/plain; charset=utf-8');
            echo file_get_contents($filePath);
        } else {
            http_response_code(404);
            echo "Error: Archivo no encontrado.";
        }
    } else {
        // B. LISTAR ARCHIVOS
        header('Content-Type: application/json');
        $files = array_values(array_diff(scandir($path), ['.', '..']));
        echo json_encode([
            "status" => "success",
            "database" => $database,
            "count" => count($files),
            "files" => $files
        ]);
    }
} 

// --- MODO ESCRITURA (POST) ---
elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $fileName = $input['file'] ?? null;
    $content  = $input['content'] ?? null;

    if ($fileName && $content !== null) {
        // Validar extensión por seguridad (opcional)
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        if (!in_array($ext, ['php', 'html', 'css', 'js', 'json', 'sql'])) {
            die(json_encode(["error" => "Tipo de archivo no permitido."]));
        }

        $filePath = $path . "/" . $fileName;
        
        if (file_put_contents($filePath, $content) !== false) {
            echo json_encode(["success" => true, "message" => "Archivo guardado."]);
        } else {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => "Error de escritura."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Faltan datos (file, content)."]);
    }
}

// ==========================================
// FUNCIÓN DE DOCUMENTACIÓN (VISTA HTML)
// ==========================================
function mostrarDocumentacion() {
    $urlActual = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gemini API Bridge</title>
        <style>
            body { font-family: system-ui, -apple-system, sans-serif; background: #f4f4f9; color: #333; line-height: 1.6; max-width: 900px; margin: 40px auto; padding: 20px; }
            h1 { color: #2563eb; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px; }
            h2 { margin-top: 30px; font-size: 1.2rem; color: #1e293b; }
            .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
            code { background: #1e293b; color: #a5f3fc; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
            pre { background: #1e293b; color: #f8fafc; padding: 15px; border-radius: 8px; overflow-x: auto; font-size: 0.9rem; }
            .tag { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
            .get { background: #dbeafe; color: #1e40af; }
            .post { background: #dcfce7; color: #166534; }
            .param { font-weight: bold; color: #db2777; }
        </style>
    </head>
    <body>
        <h1>🔌 Gemini API Bridge</h1>
        <p>Interfaz REST ligera para leer y escribir archivos remotamente. Úsala para conectar LLMs (Gemini, GPT) o scripts externos a tu servidor.</p>
        
        <div class="card">
            <h2>1. Listar Archivos</h2>
            <p><span class="tag get">GET</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Devuelve un JSON con la lista de archivos en la carpeta.</p>
        </div>

        <div class="card">
            <h2>2. Leer Archivo</h2>
            <p><span class="tag get">GET</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span>&file=<span class="param">archivo.php</span></code></p>
            <p>Devuelve el contenido del archivo en texto plano (Raw).</p>
        </div>

        <div class="card">
            <h2>3. Guardar / Crear Archivo</h2>
            <p><span class="tag post">POST</span> <code><?php echo $urlActual; ?>?bd=<span class="param">NOMBRE_BD</span></code></p>
            <p>Envía un JSON en el cuerpo (Body) de la petición:</p>
            <pre>{
  "file": "UserController.php",
  "content": "&lt;?php echo 'Editado desde API'; ?&gt;"
}</pre>
        </div>

        <div class="card">
            <h2>Ejemplo de uso (JavaScript / Fetch)</h2>
            <pre>
// Guardar archivo remotamente
fetch('<?php echo $urlActual; ?>?bd=mi_proyecto', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        file: 'test.php',
        content: '&lt;?php phpinfo(); ?&gt;'
    })
})
.then(res => res.json())
.then(console.log);</pre>
        </div>
        
        <footer style="text-align:center; font-size:0.8rem; color:#888; margin-top:40px;">
            API Bridge v1.2 | Protegido (Token opcional)
        </footer>
    </body>
    </html>
    <?php
}
?>

PHP;

        file_put_contents($path . 'conexionIA.php', $content);
    }
    public function handleRequest()
    {
        ob_clean(); 
        header('Content-Type: application/json');

        try {
            $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            $action = $input['action'] ?? '';
            $database = $input['database'] ?? '';

            if ($action === 'generate_all') {
                $res = $this->generateAll($database);
                echo json_encode($res);
            } else {
                echo json_encode(['success' => false, 'error' => 'Acción inválida']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }
}


if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $gen = new CRUDGeneratorController();
    $gen->handleRequest();
}
?>