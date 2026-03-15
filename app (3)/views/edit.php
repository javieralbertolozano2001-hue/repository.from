<?php
// ==========================================
//  VISUAL STUDIO GEN: HYBRID ULTIMATE 
//  Con Drag & Drop de Reordenamiento (Sortable)
// ==========================================
$database = $_GET['bd'] ?? 'demo';
$targetFile = $_GET['file'] ?? '';
$basePath = realpath(__DIR__ . "/../gen/") . "/$database/";
$fullPath = $basePath . ($targetFile ?: 'index.php');

// BACKEND: API DE GESTIÓN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!is_dir($basePath)) mkdir($basePath, 0777, true);
    
    $action = $input['action'] ?? '';
    $fileName = basename($input['file'] ?? ($targetFile ?: 'index.php'));
    $savePath = $basePath . $fileName;

    // 1. LEER ARCHIVO CRUDO (PARA EL IDE)
    if ($action === 'read_code') {
        if (file_exists($savePath)) {
            echo json_encode(['success' => true, 'content' => file_get_contents($savePath)]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Archivo no encontrado']);
        }
        exit;
    }

    // 2. GUARDAR CÓDIGO CRUDO (MODO IDE)
    if ($action === 'save_code') {
        if (!is_dir($basePath)) mkdir($basePath, 0755, true);
        $content = $input['content'] ?? '';
        if (file_put_contents($savePath, $content) !== false) {
            echo json_encode(['success' => true, 'file' => $fileName, 'msg' => 'Código guardado (Modo IDE)']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al guardar código.']);
        }
        exit;
    }

    // 3. GUARDAR VISUAL (MODO DOM)
    if ($action === 'save') {
        $html = $input['html'] ?? '';
        
        // --- LIMPIEZA EXTREMA: Clases, estilos temporales y restos del Drag&Drop ---
        $html = preg_replace('/(__sel|__hov|__dragging|editor-selected|editor-hover)/', '', $html);
        $html = preg_replace('/draggable="true"/', '', $html); // Quitar draggable
        $html = preg_replace('/<div class="__drop-line"><\/div>/is', '', $html); // Quitar línea azul si quedó pegada
        $html = preg_replace('/class="\s*"/', '', $html);
        $html = preg_replace('/<style id="__vs">.*?<\/style>/is', '', $html);
        $html = preg_replace('/<style id="__show_hidden_css">.*?<\/style>/is', '', $html);

        if (file_exists($savePath)) {
            // LECTURA SEGURA: Solo reemplazamos lo que está dentro de MARKER_FORM_START
            $currentContent = file_get_contents($savePath);
            $startTag = "";
            $endTag   = "";

            $posStart = strpos($currentContent, $startTag);
            $posEnd   = strpos($currentContent, $endTag);

            if ($posStart !== false && $posEnd !== false && $posEnd > $posStart) {
                preg_match('/<form[^>]*>(.*?)<\/form>/is', $html, $matches);
                $formContent = $matches[1] ?? $html;

                $before = substr($currentContent, 0, $posStart + strlen($startTag));
                $after  = substr($currentContent, $posEnd);
                
                $finalContent = $before . "\n" . trim($formContent) . "\n                " . $after;
                
                if (file_put_contents($savePath, $finalContent) !== false) {
                    echo json_encode(['success' => true, 'file' => $fileName, 'msg' => 'Formulario reordenado y guardado']);
                    exit;
                }
            }
        }
        
        // Guardado Libre (si no hay marcadores o archivo nuevo)
        if (file_put_contents($savePath, $html) !== false) {
            echo json_encode(['success' => true, 'file' => $fileName, 'msg' => 'Vista libre guardada']);
        } else {
            echo json_encode(['success' => false, 'error' => 'No se pudo guardar.']);
        }
        exit;
    }

    // 4. CREAR ARCHIVO
    if ($action === 'create') {
        $name = basename($input['name'] ?? 'nuevo.php');
        if (!preg_match('/\.(php|html)$/i', $name)) $name .= '.php';
        $newPath = $basePath . $name;
        if (!file_exists($newPath)) {
            file_put_contents($newPath, "<!DOCTYPE html>\n<html lang=\"es\">\n<head>\n<meta charset=\"UTF-8\">\n<title>$name</title>\n</head>\n<body>\n<h1>Hola desde $name</h1>\n</body>\n</html>");
        }
        echo json_encode(['success' => true, 'file' => $name]);
        exit;
    }

    // 5. ELIMINAR ARCHIVO
    if ($action === 'delete') {
        if (file_exists($savePath)) {
            unlink($savePath);
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'No encontrado']);
        }
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Acción desconocida']);
    exit;
}

// LISTAR ARCHIVOS PARA EL PANEL
$files = [];
if (is_dir($basePath)) {
    $scanned = scandir($basePath);
    foreach($scanned as $f) {
        if ($f !== '.' && $f !== '..' && preg_match('/\.(php|html|htm)$/i', $f)) {
            $files[] = $f;
        }
    }
}
$previewUrl = (!empty($targetFile)) ? "../gen/$database/$targetFile?_t=" . time() : "about:blank";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>VS Gen Hybrid - Auto Sort</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">

    <style>
        :root {
            --bg-main: #18181b; --bg-panel: #202023; --bg-input: #2f2f33;
            --accent: #3b82f6; --text: #d4d4d8; --text-dim: #71717a;
            --border: #27272a; --danger: #ef4444; --success: #10b981;
            --panel-width: 240px; --rw: 260px;
        }
        
        body { margin: 0; height: 100vh; display: flex; font-family: 'Inter', sans-serif; background: var(--bg-main); color: var(--text); overflow: hidden; font-size: 12px; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-thumb { background: #444; border-radius: 3px; }
        
        .sidebar { width: var(--panel-width); background: var(--bg-panel); display: flex; flex-direction: column; border-right: 1px solid var(--border); overflow: hidden; flex-shrink: 0; }
        .sidebar.right { width: var(--rw); border-right: none; border-left: 1px solid var(--border); }
        .sidebar-header { padding: 10px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-dim); border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; white-space: nowrap; }
        
        .comp-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; padding: 10px; }
        .comp-item { background: var(--bg-input); padding: 8px 4px; border-radius: 3px; text-align: center; cursor: grab; border: 1px solid transparent; transition: 0.2s; }
        .comp-item:hover { border-color: var(--accent); background: #3f3f46; color: white; }
        .comp-item i { display: block; font-size: 14px; margin-bottom: 4px; color: var(--accent); }
        .comp-item span { font-size: 9px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .file-list { flex: 1; overflow-y: auto; }
        .file-item { padding: 6px 15px; display: flex; justify-content: space-between; align-items: center; color: var(--text); text-decoration: none; font-size: 11px; border-left: 2px solid transparent; cursor: pointer; }
        .file-item:hover { background: #27272a; }
        .file-item.active { background: #27272a; border-left-color: var(--accent); color: white; }
        .file-item .fa-trash { color: var(--danger); opacity: 0; transition: 0.2s; }
        .file-item:hover .fa-trash { opacity: 1; }

        .workspace { flex: 1; display: flex; flex-direction: column; min-width: 0; position: relative; }
        .toolbar { height: 40px; background: var(--bg-panel); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 10px; flex-shrink: 0; }
        .btn-icon { background: none; border: 1px solid var(--border); color: var(--text); padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; display: flex; align-items: center; gap: 6px; font-weight: 600; transition: 0.2s; }
        .btn-icon:hover { background: #3f3f46; }
        .btn-icon.save { border-color: var(--success); color: var(--success); }
        .btn-icon.save:hover { background: rgba(16, 185, 129, 0.1); }
        .btn-icon.mode-switch { border-color: #a78bfa; color: #a78bfa; }
        .btn-icon.mode-switch:hover { background: rgba(167, 139, 250, 0.1); }
        .btn-icon.on { background: rgba(59, 130, 246, 0.2); border-color: #3b82f6; color: #3b82f6; }
        
        .canvas-bg { flex: 1; background: #101010; overflow: auto; display: flex; justify-content: center; position: relative; padding: 20px; }
        .iframe-wrap { background: white; transition: 0.3s; box-shadow: 0 0 20px rgba(0,0,0,0.5); width: 100%; height: 100%; max-width: 1200px; }
        .iframe-wrap.mobile { width: 375px; border: 8px solid #333; border-radius: 15px; }
        iframe { width: 100%; height: 100%; border: none; display: block; }
        
        #codeEditorWrapper { display: none; position: absolute; inset: 0; z-index: 10; background: var(--bg-main); text-align: left; }
        .CodeMirror { height: 100% !important; font-family: 'JetBrains Mono', monospace !important; font-size: 13px; }

        .prop-body { flex: 1; overflow-y: auto; padding: 10px; display: none; }
        .prop-row { margin-bottom: 12px; }
        .prop-row label { display: block; font-size: 9px; color: var(--text-dim); margin-bottom: 4px; text-transform: uppercase; font-weight: bold; }
        input, select, textarea { width: 100%; background: var(--bg-main); border: 1px solid var(--border); color: white; padding: 6px 8px; font-size: 11px; border-radius: 4px; outline: none; box-sizing: border-box; font-family: 'JetBrains Mono', monospace; }
        input:focus, textarea:focus { border-color: var(--accent); }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        
        .btn-danger { background: rgba(239, 68, 68, 0.1); border: 1px solid var(--danger); color: var(--danger); width: 100%; padding: 8px; cursor: pointer; border-radius: 4px; font-weight: bold; margin-top: 5px; transition: 0.2s; }
        .btn-danger:hover { background: var(--danger); color: white; }

        #noSel { padding: 30px 10px; text-align: center; color: var(--text-dim); }
        .toast { position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); background: #27272a; color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; z-index: 9999; display: none; border: 1px solid var(--border); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
        
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center; }
        .modal { background: var(--bg-panel); border: 1px solid var(--border); border-radius: 8px; padding: 20px; width: 300px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        .modal h3 { margin: 0 0 15px 0; font-size: 14px; }
        .modal-acts { display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px; }
        .modal-acts button { padding: 6px 12px; border-radius: 4px; border: 1px solid var(--border); cursor: pointer; color: white; }
        .modal-acts .confirm { background: var(--accent); border-color: var(--accent); }
    </style>
</head>
<body>

    <div id="leftPanel" class="sidebar" style="overflow-y:auto;">
        <div class="sidebar-header">
            Componentes
            <button class="btn-icon" onclick="openNewModal()" title="Nuevo Archivo" style="padding:2px 5px; border:none;"><i class="fas fa-file-plus text-accent"></i></button>
        </div>
        
        <div style="font-size:10px; color:#aaa; margin:10px 0 0 10px;">Básicos</div>
        <div class="comp-grid" id="cgrid-basic"></div>
        
        <div style="font-size:10px; color:#aaa; margin:10px 0 0 10px;">Formularios</div>
        <div class="comp-grid" id="cgrid-form"></div>
        
        <div style="font-size:10px; color:#aaa; margin:10px 0 0 10px;">Estructura</div>
        <div class="comp-grid" id="cgrid-layout"></div>

        <div class="sidebar-header" style="margin-top:10px">Archivos (<?= htmlspecialchars($database) ?>)</div>
        <div class="file-list" id="fileList">
            <?php foreach($files as $f): ?>
                <div class="file-item <?= ($targetFile == $f) ? 'active' : '' ?>" onclick="switchFile('<?= $f ?>')">
                    <span><i class="fab fa-php" style="color:#a78bfa; margin-right:5px"></i> <?= $f ?></span>
                    <i class="fas fa-trash" onclick="deleteFile(event, '<?= $f ?>')" title="Eliminar"></i>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="workspace">
        <div class="toolbar">
            <div style="display:flex; gap:8px;">
                <button class="btn-icon mode-switch" id="btnMode" onclick="toggleEditorMode()">
                    <i class="fas fa-code"></i> <span>IDE Code</span>
                </button>
                <div style="width:1px; background:#3f3f46; margin:0 5px;"></div>
                
                <button class="btn-icon" id="btnToggleHidden" onclick="toggleHiddenElements()" title="Ver y editar Modales Ocultos">
                    <i class="fas fa-eye"></i> <span>Ocultos</span>
                </button>

                <div style="width:1px; background:#3f3f46; margin:0 5px;"></div>
                <button class="btn-icon" onclick="setDevice('desktop')" title="Desktop"><i class="fas fa-desktop"></i></button>
                <button class="btn-icon" onclick="setDevice('mobile')" title="Mobile"><i class="fas fa-mobile-alt"></i></button>
            </div>

            <div style="display:flex; gap:8px; align-items:center;">
                <span id="syncStatus" style="color:#10b981; font-weight:bold; display:none; margin-right:10px;"><i class="fas fa-check"></i> Sincronizado</span>
                <span style="font-family:'JetBrains Mono',monospace; color:#71717a;" id="currentFileName"><?= htmlspecialchars($targetFile ?: 'Ningún archivo abierto') ?></span>
                <button class="btn-icon save" onclick="saveCurrentFile()">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </div>

        <div class="canvas-bg">
            <div id="frameWrap" class="iframe-wrap desktop" style="<?= empty($targetFile) ? 'display:none' : '' ?>">
                <iframe id="editorFrame" src="<?= $previewUrl ?>"></iframe>
            </div>
            
            <div id="codeEditorWrapper">
                <textarea id="codeEditor"></textarea>
            </div>

            <?php if(empty($targetFile)): ?>
            <div id="emptyState" style="position:absolute; top:45%; color:#555; text-align:center; pointer-events:none;">
                <i class="fas fa-layer-group" style="font-size:34px; margin-bottom:10px; opacity:0.5;"></i>
                <p>Selecciona un archivo a la izquierda</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="rightPanel" class="sidebar right">
        <div class="sidebar-header">Inspector <span id="tagBadge" style="color:var(--accent); font-family:monospace"></span></div>
        
        <div id="noSel">
            <i class="fas fa-mouse-pointer" style="font-size:24px; opacity:0.3; margin-bottom:10px"></i>
            <p style="font-size:11px">Selecciona un elemento<br>en el lienzo visual</p>
        </div>

        <div class="prop-body" id="props">
            <div class="prop-row" style="display:flex; gap:5px; margin-bottom:15px">
                <button class="btn-icon" style="flex:1; justify-content:center" onclick="duplicateSelected()"><i class="fas fa-clone"></i> Dup</button>
                <button class="btn-icon" style="flex:1; justify-content:center; color:var(--danger); border-color:var(--danger)" onclick="deleteSelected()"><i class="fas fa-trash"></i> Borrar</button>
            </div>

            <div class="prop-row" id="pTextRow">
                <label>Texto / Contenido</label>
                <textarea id="pText" rows="3" oninput="applyProp('text')"></textarea>
            </div>
            
            <div class="prop-row" id="pSrcRow" style="display:none">
                <label>URL de Imagen (src)</label>
                <input type="text" id="pSrc" oninput="applyProp('src')">
            </div>

            <div class="prop-row grid-2">
                <div><label>Fondo</label><input type="color" id="pBg" style="height:28px" oninput="applyProp('style','backgroundColor')"></div>
                <div><label>Color Texto</label><input type="color" id="pColor" style="height:28px" oninput="applyProp('style','color')"></div>
            </div>

            <div class="prop-row grid-2">
                <div><label>Ancho</label><input type="text" id="pWidth" placeholder="100px o 100%" oninput="applyProp('style','width')"></div>
                <div><label>Alto</label><input type="text" id="pHeight" placeholder="auto" oninput="applyProp('style','height')"></div>
            </div>

            <div class="prop-row grid-2">
                <div><label>Padding</label><input type="text" id="pPad" placeholder="10px" oninput="applyProp('style','padding')"></div>
                <div><label>Margin</label><input type="text" id="pMar" placeholder="5px" oninput="applyProp('style','margin')"></div>
            </div>

            <div class="prop-row">
                <label>Clases CSS (separadas por espacio)</label>
                <input type="text" id="pClass" placeholder="btn btn-primary mt-3" oninput="applyProp('class')">
            </div>
            
            <div class="prop-row">
                <label>ID del Elemento</label>
                <input type="text" id="pId" placeholder="miElemento" oninput="applyProp('id')">
            </div>
        </div>
    </div>

<div id="toast" class="toast"></div>

<div class="modal-overlay" id="modalNew">
    <div class="modal">
        <h3>Nuevo Archivo PHP</h3>
        <input type="text" id="newFileName" placeholder="ejemplo.php" style="width:100%; padding:8px; border-radius:4px; border:1px solid #444; background:#111; color:white;">
        <div class="modal-acts">
            <button class="cancel" onclick="document.getElementById('modalNew').style.display='none'">Cancelar</button>
            <button class="confirm" onclick="createNewFile()">Crear Archivo</button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/clike/clike.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/php/php.min.js"></script>

<script>
// ====================================================
// 1. VARIABLES GLOBALES Y CONFIGURACIÓN
// ====================================================
const DB = '<?= addslashes($database) ?>';
let curFile = '<?= addslashes($targetFile) ?>';
const API = window.location.href; 
const iframe = document.getElementById('editorFrame');

let editorMode = 'visual'; 
let cmEditor = null;
let selectedEl = null;
let showingHiddenElements = false;
let dropIndicator = null;
let isDraggingInternal = false;

document.addEventListener('DOMContentLoaded', () => {
    const COMPS_BASIC = [
        {tag:'h1',     l:'H1',       txt:'Título Grande', s:'font-size:32px; font-weight:bold; margin-bottom:15px;'},
        {tag:'h3',     l:'H3',       txt:'Título Normal', s:'font-size:24px; font-weight:600; margin-bottom:10px;'},
        {tag:'p',      l:'Texto',    txt:'Párrafo de texto. Puedes editar este contenido.', s:'margin-bottom:15px;'},
        {tag:'a',      l:'Enlace',   txt:'Click Aquí', s:'color:#3b82f6; text-decoration:none;', href:'#'},
        {tag:'img',    l:'Imagen',   src:'https://via.placeholder.com/200', s:'max-width:100%; border-radius:8px;'},
        {tag:'hr',     l:'Línea',    s:'border:none; border-top:1px solid #ccc; margin:20px 0; width:100%;'},
        {tag:'span',   l:'Badge',    txt:'Nuevo', s:'background:#3b82f6; color:white; padding:4px 8px; border-radius:12px; font-size:12px;'}
    ];
    const COMPS_FORM = [
        {tag:'input',  l:'Input',    s:'padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; margin-bottom:10px;', attr:{type:'text', placeholder:'Texto...'}},
        {tag:'input',  l:'Num',      s:'padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; margin-bottom:10px;', attr:{type:'number', placeholder:'0'}},
        {tag:'input',  l:'Fecha',    s:'padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; margin-bottom:10px;', attr:{type:'date'}},
        {tag:'textarea',l:'Area',    txt:'', s:'padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; min-height:80px; margin-bottom:10px;', attr:{placeholder:'Escribe algo...'}},
        {tag:'select', l:'Select',   html:'<option>Opción 1</option><option>Opción 2</option>', s:'padding:8px; border:1px solid #ccc; border-radius:4px; width:100%; margin-bottom:10px;'},
        {tag:'button', l:'Botón',    s:'padding:8px 16px; background:#3b82f6; color:white; border:none; border-radius:4px; cursor:pointer;', txt:'Enviar'}
    ];
    const COMPS_LAYOUT = [
        {tag:'div',    l:'Caja',     s:'padding:20px; background:#f8fafc; border:1px dashed #cbd5e1; min-height:50px;', txt:'Contenedor'},
        {tag:'div',    l:'Flex Row', s:'display:flex; gap:10px; padding:10px; border:1px dashed #cbd5e1; min-height:50px;', html:'<div style="flex:1; background:#e2e8f0; padding:10px;">Col 1</div><div style="flex:1; background:#e2e8f0; padding:10px;">Col 2</div>'},
        {tag:'div',    l:'Card',     s:'padding:20px; background:white; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1); border:1px solid #e2e8f0;', html:'<h3 style="margin-top:0">Card Title</h3><p>Contenido de la tarjeta</p>'},
        {tag:'div',    l:'Alerta',   s:'padding:15px; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; border-radius:8px;', txt:'Atención: Esto es una alerta.'},
    ];

    function renderGrid(id, arr) {
        const g = document.getElementById(id);
        arr.forEach(c => {
            const b = document.createElement('div'); b.className = 'comp-item'; b.draggable = true;
            let icon = 'fa-cube';
            if(c.tag === 'h1' || c.tag === 'h3') icon = 'fa-heading';
            if(c.tag === 'p' || c.tag === 'span') icon = 'fa-align-left';
            if(c.tag === 'img') icon = 'fa-image';
            if(c.tag === 'button') icon = 'fa-hand-pointer';
            if(c.tag === 'input') icon = 'fa-keyboard';
            if(c.tag === 'textarea') icon = 'fa-align-justify';
            if(c.tag === 'select') icon = 'fa-caret-down';
            if(c.tag === 'hr') icon = 'fa-minus';
            
            b.innerHTML = `<i class="fas ${icon}"></i><span>${c.l}</span>`;
            // Drag and drop setup for Sidebar
            b.ondragstart = (e) => e.dataTransfer.setData('json', JSON.stringify(c));
            // Fallback click
            b.onclick = () => { if(editorMode === 'visual') insertCompAt(c, iframe.contentDocument.body, null); }
            g.appendChild(b);
        });
    }

    renderGrid('cgrid-basic', COMPS_BASIC);
    renderGrid('cgrid-form', COMPS_FORM);
    renderGrid('cgrid-layout', COMPS_LAYOUT);

    cmEditor = CodeMirror.fromTextArea(document.getElementById('codeEditor'), {
        mode: 'application/x-httpd-php', theme: 'dracula', lineNumbers: true, lineWrapping: true, indentUnit: 4
    });

    if(curFile && iframe) iframe.onload = initVisualEditor;
});

// ====================================================
// TOGGLE MODO IDE / VISUAL Y RAYOS X
// ====================================================
async function toggleEditorMode() {
    if(!curFile) return showToast('Abre un archivo primero', 'err');
    const btn = document.getElementById('btnMode');
    const wrapVis = document.getElementById('frameWrap');
    const wrapCod = document.getElementById('codeEditorWrapper');
    const panelDer = document.getElementById('rightPanel');

    if (editorMode === 'visual') {
        editorMode = 'code';
        wrapVis.style.display = 'none'; panelDer.style.display = 'none'; wrapCod.style.display = 'block';
        btn.innerHTML = '<i class="fas fa-eye"></i> <span>Modo Visual</span>';
        btn.classList.add('on');
        
        try {
            const res = await fetch(API, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({action: 'read_code', file: curFile})
            });
            const j = await res.json();
            if(j.success) { cmEditor.setValue(j.content); setTimeout(() => cmEditor.refresh(), 100); }
        } catch(e) {}
    } else {
        editorMode = 'visual';
        wrapCod.style.display = 'none'; panelDer.style.display = 'flex'; wrapVis.style.display = 'block';
        btn.innerHTML = '<i class="fas fa-code"></i> <span>IDE Code</span>';
        btn.classList.remove('on');
        iframe.src = `../gen/${DB}/${curFile}?_t=${Date.now()}`;
    }
}

function toggleHiddenElements() {
    showingHiddenElements = !showingHiddenElements;
    const btn = document.getElementById('btnToggleHidden');
    const doc = iframe.contentDocument; if(!doc) return;
    
    let styleEl = doc.getElementById('__show_hidden_css');
    
    if (showingHiddenElements) {
        btn.classList.add('on');
        if (!styleEl) {
            styleEl = doc.createElement('style'); styleEl.id = '__show_hidden_css';
            styleEl.textContent = `
                .modal, .collapse, .offcanvas, [style*="display: none"], [style*="display:none"] {
                    display: block !important; opacity: 1 !important; visibility: visible !important;
                    position: relative !important; transform: none !important;
                    background: rgba(255,0,0,0.05) !important; border: 2px dashed #ef4444 !important;
                    z-index: 1 !important; margin-bottom: 20px !important;
                }
                .modal-dialog { transform: none !important; margin: 10px auto !important; }
                .modal-backdrop { display: none !important; }
            `;
            doc.head.appendChild(styleEl);
        }
        showToast('Modales ahora son visibles', 'ok');
    } else {
        btn.classList.remove('on');
        if (styleEl) styleEl.remove();
        showToast('Modales ocultos', 'ok');
    }
}

// ====================================================
// GUARDADO HÍBRIDO MAESTRO
// ====================================================
async function saveCurrentFile() {
    if(!curFile) return showToast('Selecciona un archivo', 'err');
    let payload = { file: curFile };

    if (editorMode === 'code') {
        payload.action = 'save_code';
        payload.content = cmEditor.getValue();
    } else {
        payload.action = 'save';
        if(selectedEl) selectedEl.classList.remove('__sel');
        const doc = iframe.contentDocument;
        const cl = doc.documentElement.cloneNode(true);
        
        cl.querySelectorAll('*').forEach(el => {
            el.classList.remove('__sel','__hov', '__dragging');
            if(el.className==='') el.removeAttribute('class');
            if(el.id==='__vs' || el.id==='__show_hidden_css') el.remove();
            if(el.classList.contains('__drop-line')) el.remove();
            el.removeAttribute('draggable');
        });
        
        payload.html = '<!DOCTYPE html>\n' + cl.outerHTML;
        if(selectedEl) selectedEl.classList.add('__sel');
    }

    try {
        const res = await fetch(API, { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload) });
        const j = await res.json();
        if(j.success) {
            showToast(j.msg || 'Guardado exitosamente');
            const st = document.getElementById('syncStatus');
            st.style.display = 'inline'; setTimeout(()=> st.style.display = 'none', 2000);
        }
    } catch(e) { showToast('Error de red', 'err'); }
}

// ====================================================
// DRAG AND DROP AVANZADO (SORTABLE) EN EL IFRAME
// ====================================================
function initVisualEditor() {
    const doc = iframe.contentDocument;
    if(!doc || !doc.body) return;

    if(!doc.getElementById('__vs')) {
        const s = doc.createElement('style'); s.id = '__vs';
        s.textContent = `
            .__sel{outline:2px solid #3b82f6 !important; outline-offset:-2px; z-index:100; position:relative; cursor:grab;} 
            .__hov{outline:1px dashed #3b82f6 !important; cursor:pointer;} 
            .__dragging { opacity: 0.4 !important; }
            .__drop-line { height: 4px !important; background: #3b82f6 !important; border-radius: 2px; margin: 2px 0; z-index: 9999; display: block !important; pointer-events: none; }
            body{min-height:100vh;}
        `;
        doc.head.appendChild(s);
    }
    
    if (showingHiddenElements) { showingHiddenElements = false; toggleHiddenElements(); }

    // Hover & Selection
    doc.body.addEventListener('mouseover', e => {
        if(e.target !== doc.body && e.target !== doc.documentElement && !e.target.classList.contains('__drop-line')) 
            e.target.classList.add('__hov');
    }, true);
    doc.body.addEventListener('mouseout', e => { if(e.target.classList) e.target.classList.remove('__hov'); }, true);

    doc.body.addEventListener('click', e => {
        e.preventDefault(); e.stopPropagation();
        if(e.target === doc.body || e.target === doc.documentElement) { deselectEl(); return; }
        selectElement(e.target);
    }, true);

    // D&D: Empezar a mover elemento existente
    doc.body.addEventListener('dragstart', e => {
        if(e.target === selectedEl) {
            isDraggingInternal = true;
            e.dataTransfer.setData('internal', 'true');
            setTimeout(() => e.target.classList.add('__dragging'), 10);
        }
    });

    doc.body.addEventListener('dragend', e => {
        isDraggingInternal = false;
        e.target.classList.remove('__dragging');
        if(dropIndicator && dropIndicator.parentNode) dropIndicator.parentNode.removeChild(dropIndicator);
    });

    // D&D: Mover sobre otros elementos (Dibuja la línea azul)
    doc.body.addEventListener('dragover', e => {
        e.preventDefault(); e.stopPropagation();
        let target = e.target;

        if(target.classList && target.classList.contains('__drop-line')) return;

        if (!dropIndicator) {
            dropIndicator = doc.createElement('div');
            dropIndicator.className = '__drop-line';
        }

        if (target === doc.body || target === doc.documentElement) {
            doc.body.appendChild(dropIndicator); return;
        }

        // No puedes meter un contenedor dentro de sí mismo
        if(isDraggingInternal && selectedEl && selectedEl.contains(target)) return;

        const rect = target.getBoundingClientRect();
        const relY = e.clientY - rect.top;

        if (relY < rect.height / 2) target.parentNode.insertBefore(dropIndicator, target);
        else target.parentNode.insertBefore(dropIndicator, target.nextSibling);
    });

    // D&D: Soltar
    doc.body.addEventListener('drop', e => {
        e.preventDefault(); e.stopPropagation();

        let parent = dropIndicator ? dropIndicator.parentNode : doc.body;
        let refNode = dropIndicator ? dropIndicator : null;

        if (isDraggingInternal && selectedEl) {
            // Mover elemento que ya estaba en la pantalla
            parent.insertBefore(selectedEl, refNode);
            selectedEl.classList.remove('__dragging');
        } else {
            // Insertar elemento nuevo desde el panel izquierdo
            const data = e.dataTransfer.getData('json');
            if(data) insertCompAt(JSON.parse(data), parent, refNode);
        }

        if(dropIndicator && dropIndicator.parentNode) dropIndicator.parentNode.removeChild(dropIndicator);
        isDraggingInternal = false;
    });
}

function selectElement(el) {
    deselectEl();
    selectedEl = el;
    selectedEl.classList.add('__sel');
    selectedEl.classList.remove('__hov');
    
    // Lo hacemos arrastrable!
    selectedEl.setAttribute('draggable', 'true');

    document.getElementById('noSel').style.display = 'none';
    document.getElementById('props').style.display = 'block';
    document.getElementById('tagBadge').textContent = `<${el.tagName.toLowerCase()}>`;

    const isImg = el.tagName === 'IMG';
    document.getElementById('pTextRow').style.display = isImg ? 'none' : 'block';
    document.getElementById('pSrcRow').style.display = isImg ? 'block' : 'none';

    if(!isImg && el.tagName !== 'INPUT' && el.tagName !== 'TEXTAREA') document.getElementById('pText').value = el.innerText;
    if(isImg) document.getElementById('pSrc').value = el.getAttribute('src') || '';
    
    selectedEl.classList.remove('__sel');
    document.getElementById('pClass').value = selectedEl.className.replace('__hov','').trim();
    document.getElementById('pId').value = selectedEl.id || '';
    selectedEl.classList.add('__sel');

    document.getElementById('pBg').value = rgb2hex(el.style.backgroundColor);
    document.getElementById('pColor').value = rgb2hex(el.style.color);
    document.getElementById('pWidth').value = el.style.width;
    document.getElementById('pHeight').value = el.style.height;
    document.getElementById('pPad').value = el.style.padding;
    document.getElementById('pMar').value = el.style.margin;
}

function deselectEl() {
    if(selectedEl) {
        selectedEl.classList.remove('__sel');
        selectedEl.removeAttribute('draggable'); // Quitar lo arrastrable
    }
    selectedEl = null;
    document.getElementById('noSel').style.display = 'block';
    document.getElementById('props').style.display = 'none';
    document.getElementById('tagBadge').textContent = '';
}

function applyProp(type, propName) {
    if(!selectedEl) return;
    const val = event.target.value;
    
    if(type === 'text') selectedEl.innerText = val;
    else if(type === 'src') selectedEl.src = val;
    else if(type === 'id') selectedEl.id = val;
    else if(type === 'class') { selectedEl.className = val; selectedEl.classList.add('__sel'); }
    else if(type === 'style') selectedEl.style[propName] = val;
}

// Función auxiliar para insertar donde indique la línea azul
function insertCompAt(c, parent, refNode) {
    const doc = iframe.contentDocument; if(!doc) return;
    const el = doc.createElement(c.tag);
    
    if(c.s) el.setAttribute('style', c.s);
    if(c.txt) el.innerText = c.txt;
    if(c.html) el.innerHTML = c.html;
    if(c.src) el.src = c.src;
    if(c.href) el.href = c.href;
    if(c.attr) { for(let key in c.attr) { el.setAttribute(key, c.attr[key]); } }

    if(refNode) parent.insertBefore(el, refNode);
    else parent.appendChild(el);
    
    setTimeout(()=> selectElement(el), 50);
}

function duplicateSelected() {
    if(selectedEl) {
        const clone = selectedEl.cloneNode(true);
        clone.classList.remove('__sel', '__hov', '__dragging');
        clone.removeAttribute('draggable');
        selectedEl.after(clone);
        deselectEl();
        setTimeout(() => selectElement(clone), 50);
    }
}

function deleteSelected() {
    if(selectedEl && selectedEl.parentNode) {
        selectedEl.parentNode.removeChild(selectedEl);
        deselectEl();
        showToast('Elemento borrado');
    }
}

document.addEventListener('keydown', e => {
    if((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); saveCurrentFile(); }
    if((e.key === 'Delete' || e.key === 'Backspace') && selectedEl && editorMode === 'visual') {
        if(selectedEl.tagName !== 'INPUT' && selectedEl.tagName !== 'TEXTAREA') deleteSelected();
    }
});

// ====================================================
// UTILIDADES
// ====================================================
function switchFile(filename) { window.location.href = `?bd=${DB}&file=${filename}`; }
function setDevice(mode) { document.getElementById('frameWrap').className = 'iframe-wrap ' + mode; }
function openNewModal() { document.getElementById('modalNew').style.display = 'flex'; setTimeout(()=>document.getElementById('newFileName').focus(), 100); }

async function createFile() {
    const name = document.getElementById('newFileName').value.trim();
    if(!name) return;
    try {
        const res = await fetch(API, { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({action: 'create', name: name}) });
        const j = await res.json();
        if(j.success) switchFile(j.file);
    } catch(e) {}
}

async function deleteFile(e, filename) {
    e.stopPropagation();
    if(!confirm(`¿Eliminar el archivo ${filename}?`)) return;
    try {
        const res = await fetch(API, { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({action: 'delete', file: filename}) });
        const j = await res.json();
        if(j.success) window.location.href = `?bd=${DB}`;
    } catch(e) {}
}

function rgb2hex(rgb) {
    if(!rgb || rgb === 'transparent') return '';
    if(rgb.startsWith('#')) return rgb;
    let m = rgb.match(/\d+/g);
    if(!m || m.length<3) return '';
    return "#" + (1<<24 | m[0]<<16 | m[1]<<8 | m[2]).toString(16).slice(1);
}

function showToast(msg, type='ok') {
    const t = document.getElementById('toast');
    t.textContent = msg; t.style.borderColor = type==='err' ? 'var(--danger)' : 'var(--border)';
    t.style.display = 'block'; setTimeout(() => { t.style.display = 'none'; }, 3000);
}
</script>
</body>
</html>