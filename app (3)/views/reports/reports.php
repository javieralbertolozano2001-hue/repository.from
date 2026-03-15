<?php $id = $_GET['id'] ?? ''; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Builder Ultimate + Export HTML</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">

    <style>
        :root { 
            --header-h: 70px; 
            --sidebar-w: 280px; 
            --props-w: 260px; 
            --console-h: 300px;
            --primary: #6366f1; 
            --bg-canvas: #f1f5f9;
        }
        body { background-color: var(--bg-canvas); height: 100vh; overflow: hidden; display: flex; flex-direction: column; font-family: 'Segoe UI', sans-serif; }

        /* NAVBAR */
        .navbar-custom { 
            height: var(--header-h); background: #1e293b; border-bottom: 1px solid #334155; 
            padding: 0 20px; display: flex; align-items: center; justify-content: space-between; z-index: 50; 
            color: white;
        }

        .builder-wrapper { display: flex; flex: 1; height: calc(100vh - var(--header-h)); position: relative; }
        .sidebar-left { width: var(--sidebar-w); background: white; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; z-index: 40; }
        .sidebar-content { flex: 1; overflow-y: auto; padding: 15px; }
        .section-title { font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin: 20px 0 10px 0; }
        
        .tool-item {
            display: flex; align-items: center; gap: 10px; padding: 10px;
            background: #fff; border: 1px solid #e2e8f0; border-radius: 6px;
            margin-bottom: 6px; cursor: grab; font-size: 0.85rem; font-weight: 600; color: #475569;
            transition: all 0.2s;
        }
        .tool-item:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

        .variable-chip {
            display: inline-flex; padding: 4px 8px; margin: 2px;
            background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe;
            border-radius: 4px; font-size: 0.75rem; font-weight: bold; cursor: grab;
        }

        .canvas-area { 
            flex: 1; background: var(--bg-canvas); overflow: auto; position: relative; 
            display: flex; justify-content: center; padding: 40px; 
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px;
        }
        
        .page-sheet {
            background: white; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: relative; transition: width 0.3s, height 0.3s;
        }
        
        .canvas-element { position: absolute; border: 1px solid transparent; cursor: move; box-sizing: border-box; }
        .canvas-element:hover { outline: 1px dashed #94a3b8; }
        .canvas-element.selected { border: 2px solid var(--primary); z-index: 100; }
        
        .resizer {
            width: 10px; height: 10px; background: var(--primary);
            position: absolute; right: -5px; bottom: -5px; cursor: se-resize; display: none; z-index: 101;
        }
        .btn-delete {
            position: absolute; top: -25px; right: 0; background: #ef4444; color: white; border: none; 
            border-radius: 4px; padding: 2px 6px; font-size: 10px; cursor: pointer; display: none;
        }
        .canvas-element.selected .resizer, .canvas-element.selected .btn-delete { display: block; }
        .element-content { width: 100%; height: 100%; overflow: hidden; }

        .sidebar-right { width: var(--props-w); background: white; border-left: 1px solid #e2e8f0; padding: 15px; overflow-y: auto; }

        .sql-console {
            position: absolute; bottom: 0; left: var(--sidebar-w); right: var(--props-w);
            height: var(--console-h); background: #1e293b; color: white;
            border-top: 4px solid var(--primary); z-index: 100;
            display: flex; flex-direction: column; 
            transform: translateY(100%); transition: transform 0.3s ease-in-out;
        }
        .sql-console.active { transform: translateY(0); }
        .console-header { padding: 8px 15px; background: #0f172a; display: flex; justify-content: space-between; cursor: pointer; }
        .console-body { flex: 1; display: flex; overflow: hidden; }
        .console-editor { width: 40%; border-right: 1px solid #334155; display: flex; flex-direction: column; }
        .console-results { flex: 1; overflow: auto; background: white; color: #333; padding: 10px; }
        .CodeMirror { height: 100% !important; font-size: 13px; }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="d-flex align-items-center gap-3">
        <div class="fw-bold text-dark fs-5"><i class="fas fa-print text-warning me-2"></i>Reportes</div>
        <div class="vr mx-2 bg-secondary"></div>
        <input type="text" id="repName" class="form-control form-control-sm bg-dark text-white border-secondary fw-bold" placeholder="Nombre del Reporte..." style="width: 250px;">
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <div class="bg-light px-2 py-1 rounded border d-flex align-items-center">
            <span class="small fw-bold text-muted me-2">Formato:</span>
            <select id="repFormat" class="form-select form-select-sm border-primary fw-bold text-primary" style="width: 100px; cursor:pointer;">
                <option value="pdf">📄 PDF</option>
                <option value="word">📝 Word</option>
                <option value="excel">📊 Excel</option>
                <option value="html">🌐 HTML</option>
            </select>
        </div>

        <button class="btn btn-info btn-sm text-white fw-bold ms-2" onclick="exportToHTML()">
            <i class="fas fa-code"></i> Ver Código HTML
        </button>

        <button class="btn btn-outline-light btn-sm ms-2" onclick="toggleConsole()">
            <i class="fas fa-terminal me-1"></i> SQL
        </button>
        
        <button class="btn btn-success btn-sm fw-bold px-4 shadow-sm ms-2" onclick="saveReport()">
            <i class="fas fa-save me-1"></i> GUARDAR
        </button>
    </div>
</nav>

<div class="builder-wrapper">
    <div class="sidebar-left shadow-sm">
        <div class="sidebar-content">
            <div class="section-title"><i class="fas fa-database"></i> Datos</div>
            <select id="dbSelector" class="form-select form-select-sm mb-2" onchange="loadTables()"></select>
            <select id="tableSelector" class="form-select form-select-sm mb-2" onchange="loadColumns()"></select>
            <div id="columnList" class="d-flex flex-wrap p-2 bg-light rounded border mb-2" style="min-height: 40px;">
                <small class="text-muted w-100 text-center" style="font-size:10px;">Variables...</small>
            </div>

            <div class="section-title"><i class="fas fa-tools"></i> Herramientas</div>
            <div class="tool-item" draggable="true" ondragstart="startDrag(event, 'text')"><i class="fas fa-font"></i> Texto / Título</div>
            <div class="tool-item" draggable="true" ondragstart="startDrag(event, 'image')"><i class="far fa-image"></i> Imagen</div>
            <div class="tool-item" draggable="true" ondragstart="startDrag(event, 'box')"><i class="far fa-square"></i> Caja</div>
            <div class="tool-item" draggable="true" ondragstart="startDrag(event, 'line')"><i class="fas fa-minus"></i> Línea</div>
            <div class="tool-item" draggable="true" ondragstart="startDrag(event, 'table')"><i class="fas fa-table"></i> Tabla Estática</div>

            <div class="section-title mt-4">Configuración</div>
            <div class="row g-1">
                <div class="col-6"><select id="pageSize" class="form-select form-select-sm" onchange="resizePage()"><option value="a4">A4</option><option value="letter">Carta</option></select></div>
                <div class="col-6"><select id="pageOrient" class="form-select form-select-sm" onchange="resizePage()"><option value="portrait">Vertical</option><option value="landscape">Horizontal</option></select></div>
            </div>
        </div>
    </div>

    <div class="canvas-area" id="canvasContainer" onclick="deselectAll(event)">
        <div id="pageSheet" class="page-sheet" style="width: 210mm; height: 297mm;" ondrop="dropElement(event)" ondragover="allowDrop(event)"></div>
    </div>

    <div class="sidebar-right" id="propsPanel">
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-muted small">PROPIEDADES</h6>
        <div id="propsContent" class="text-center text-muted small mt-5">Selecciona un elemento</div>
    </div>

    <div class="sql-console shadow-lg" id="sqlConsole">
        <div class="console-header" onclick="toggleConsole()">
            <span><i class="fas fa-terminal text-success me-2"></i>Consola SQL</span>
            <button class="btn btn-sm text-white"><i class="fas fa-chevron-down"></i></button>
        </div>
        <div class="console-body">
            <div class="console-editor">
                <textarea id="sqlEditor"></textarea>
                <button class="btn btn-success btn-sm rounded-0 fw-bold" onclick="runConsoleQuery()"><i class="fas fa-play me-1"></i> Ejecutar</button>
            </div>
            <div class="console-results" id="consoleResults">
                <div class="text-center text-muted mt-5"><i class="fas fa-table fa-2x mb-3 opacity-25"></i><p>Resultados aquí</p></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="htmlModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fab fa-html5 text-warning me-2"></i>Código HTML Generado</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <textarea id="htmlOutput" class="form-control border-0 p-3 font-monospace small" style="height: 400px; background:#282a36; color:#f8f8f2;" readonly></textarea>
            </div>
            <div class="modal-footer bg-light">
                <span class="text-muted small me-auto">Este código incluye estilos CSS para conservar el diseño.</span>
                <button type="button" class="btn btn-primary fw-bold" onclick="copyHTML()"><i class="fas fa-copy"></i> Copiar al Portapapeles</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/sql/sql.min.js"></script>

<script>
    const CONFIG_API = '../../app/ConfiguradorController.php';
    const SCHEMA_API = '../../app/SchemaController.php';
    const EXPORT_API = '../../app/ExportController.php';
    const EDIT_ID = '<?php echo $id; ?>';

    let cmEditor, draggedType, draggedContent, selectedEl, currentDbSchema = [];
    let isMoving=false, isResizing=false, startX, startY, startLeft, startTop, startW, startH;

    document.addEventListener('DOMContentLoaded', async () => {
        // Inicializar SQL Editor
        const txtArea = document.getElementById('sqlEditor');
        if(txtArea) cmEditor = CodeMirror.fromTextArea(txtArea, { mode: 'text/x-sql', theme: 'dracula', lineNumbers: true });
        
        resizePage();
        await loadDatabases();
        if(EDIT_ID) await loadSavedReport(EDIT_ID);
    });

    // ==========================================
    // 1. FUNCIÓN MÁGICA: LIMPIAR Y ESTILIZAR HTML
    // ==========================================
    function getCleanLayout() {
        // 1. Clonar la hoja para no afectar lo que ves en pantalla
        const original = document.getElementById('pageSheet');
        const clone = original.cloneNode(true);

        // 2. Limpiar herramientas de edición
        clone.querySelectorAll('.resizer, .btn-delete').forEach(el => el.remove());
        
        // 3. INYECTAR ESTILOS (Esto soluciona tu problema)
        clone.querySelectorAll('.canvas-element').forEach(el => {
            // Forzar posición absoluta inline para que PDF/Word lo entiendan
            el.style.position = 'absolute'; 
            el.style.boxSizing = 'border-box';
            el.style.overflow = 'hidden';
            
            // Quitar bordes de selección (azul)
            el.classList.remove('selected');
            el.style.outline = 'none';
            
            // Si es texto, quitar la edición y asegurar estilos de fuente
            const content = el.querySelector('.element-content');
            if(content) {
                content.removeAttribute('contenteditable');
                // Asegurar que el estilo se herede
                el.style.fontFamily = 'Arial, sans-serif'; 
            }

            // Si es CAJA o LINEA, asegurar que el borde se vea
            if (el.dataset.type === 'box') {
                if (!el.style.border) el.style.border = '1px solid #000';
            }
            if (el.dataset.type === 'text' || el.dataset.type === 'variable' || el.dataset.type === 'image') {
                el.style.border = 'none'; // Quitar borde transparente del editor
            }
        });

        // 4. Arreglar Tablas (Bootstrap no funciona en PDF/Word, convertimos a estilos básicos)
        clone.querySelectorAll('table').forEach(tbl => {
            tbl.setAttribute('border', '1');
            tbl.setAttribute('cellpadding', '4');
            tbl.setAttribute('cellspacing', '0');
            tbl.style.borderCollapse = 'collapse';
            tbl.style.width = '100%';
            // Limpiar clases de bootstrap
            tbl.className = ''; 
        });

        // 5. Retornar el HTML limpio
        return clone.innerHTML;
    }

    // ==========================================
    // 2. GUARDAR (Usando la función mágica)
    // ==========================================
    async function saveReport() {
        const name = document.getElementById('repName').value;
        const db = document.getElementById('dbSelector').value;
        const fmt = document.getElementById('repFormat').value;

        if(!name || !db) return alert("❌ Faltan datos (Nombre o BD)");
        if(selectedEl) deselectAll({target: document.getElementById('canvasContainer')});

        // USAMOS EL HTML LIMPIO AHORA
        const cleanHTML = getCleanLayout();

        const payload = {
            id: EDIT_ID,
            name: name,
            database: db,
            query: cmEditor ? cmEditor.getValue() : '',
            layout: cleanHTML, // <--- Aquí va el HTML con estilos incrustados
            format: fmt,
            config: { 
                size: document.getElementById('pageSize').value, 
                orient: document.getElementById('pageOrient').value 
            }
        };

        const btn = document.querySelector('.btn-success');
        const oldText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;
        
        try {
            const res = await fetch(EXPORT_API, { method: 'POST', body: JSON.stringify({ action: 'save_export', export: payload }) });
            const json = await res.json();
            if(json.success) alert("✅ Guardado Correctamente. Ahora al exportar se verá igual."); 
            else alert("Error: "+json.error);
        } catch(e) { alert("Error de red"); }
        finally { 
            btn.innerHTML = oldText; 
            btn.disabled = false; 
        }
    }

    // ==========================================
    // 3. EXPORTAR A HTML (VISUALIZAR CÓDIGO)
    // ==========================================
    function exportToHTML() {
        const cleanHTML = getCleanLayout();
        const w = document.getElementById('pageSheet').style.width;
        const h = document.getElementById('pageSheet').style.height;

        const fullHTML = `
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { background: #ccc; margin: 0; padding: 20px; font-family: Arial; }
    .report-page { 
        position: relative; background: white; 
        width: ${w}; height: ${h}; 
        margin: 0 auto; box-shadow: 0 0 10px rgba(0,0,0,0.5); 
    }
</style>
</head>
<body>
    <div class="report-page">
        ${cleanHTML}
    </div>
</body>
</html>`;

        document.getElementById('htmlOutput').value = fullHTML;
        new bootstrap.Modal(document.getElementById('htmlModal')).show();
    }

    function copyHTML() {
        document.getElementById('htmlOutput').select();
        document.execCommand('copy');
        alert("Copiado al portapapeles");
    }

    // ==========================================
    // RESTO DE FUNCIONES (Drag, Drop, Consola, Carga)
    // ==========================================
    
    // ... (Mantén aquí las funciones loadDatabases, loadTables, loadColumns, 
    //      startDrag, dropElement, createElement, etc. que ya tenías y funcionaban bien)
    //      SOLO ASEGÚRATE DE QUE createBlock O createElement SIGAN AHÍ ABAJO.
    
    // --- PEGA AQUÍ LAS FUNCIONES DE DRAG & DROP DEL CÓDIGO ANTERIOR ---
    
    function allowDrop(e) { e.preventDefault(); }
    function startDrag(e, type, content='') { draggedType=type; draggedContent=content; }
    function dropElement(e) {
        e.preventDefault();
        const rect = document.getElementById('pageSheet').getBoundingClientRect();
        createElement(draggedType, e.clientX - rect.left, e.clientY - rect.top, draggedContent);
    }

    function createElement(type, x, y, extra='', styles=null) {
        const el = document.createElement('div'); 
        el.className='canvas-element'; el.dataset.type=type;
        el.style.left=x+'px'; el.style.top=y+'px';
        
        let html='';
        // Definición de contenido inicial
        if(type==='text') { 
            el.style.width='150px'; el.style.height='30px'; 
            html=`<div class="element-content" contenteditable="true" style="font-size:14px; width:100%; height:100%;">Texto</div>`; 
        }
        else if(type==='variable') { 
            el.style.width='120px'; el.style.height='25px'; 
            el.style.background='#eef2ff'; el.style.border='1px solid #6366f1'; 
            el.style.display='flex'; el.style.alignItems='center'; el.style.justifyContent='center'; 
            html=`<div class="element-content small fw-bold text-primary">${extra}</div>`; 
        }
        else if(type==='image') { 
            el.style.width='100px'; el.style.height='100px'; 
            html=`<img src="https://via.placeholder.com/100" class="element-content" style="width:100%;height:100%;object-fit:cover;">`; 
        }
        else if(type==='box') { 
            el.style.width='100px'; el.style.height='100px'; 
            el.style.border='2px solid #000'; // Borde por defecto para caja
            html=`<div class="element-content" style="width:100%; height:100%;"></div>`; 
        }
        else if(type==='line') { 
            el.style.width='200px'; el.style.height='2px'; 
            el.style.background='#000'; 
            html=`<div class="element-content" style="width:100%; height:100%;"></div>`; 
        }
        else if(type==='table') { 
            el.style.width='300px'; el.style.height='auto'; 
            html=`<table class="table table-bordered table-sm small mb-0 bg-white"><thead><tr><th>A</th><th>B</th></tr></thead><tbody><tr><td>1</td><td>2</td></tr></tbody></table>`; 
        }

        // Recuperar estilos guardados
        if(styles) { 
            el.style.width=styles.width; el.style.height=styles.height; 
            if(styles.background) el.style.background=styles.background; 
            if(styles.border) el.style.border=styles.border;
        }

        el.innerHTML = html + `<div class="resizer"></div><button class="btn-delete">×</button>`;
        
        // Listeners
        el.onmousedown = (e) => {
            if(e.target.classList.contains('resizer') || e.target.classList.contains('btn-delete') || e.target.getAttribute('contenteditable')) return;
            selectElement(el); 
            isMoving=true; startX=e.clientX; startY=e.clientY; 
            startLeft=el.offsetLeft; startTop=el.offsetTop;
            document.addEventListener('mousemove', onMove); document.addEventListener('mouseup', onUp);
        };
        el.querySelector('.resizer').onmousedown = (e) => {
            e.stopPropagation(); isResizing=true; startX=e.clientX; startY=e.clientY; 
            startW=parseInt(getComputedStyle(el).width); startH=parseInt(getComputedStyle(el).height);
            document.addEventListener('mousemove', onMove); document.addEventListener('mouseup', onUp);
        };
        el.querySelector('.btn-delete').onclick = (e) => { e.stopPropagation(); el.remove(); selectedEl=null; document.getElementById('propsContent').innerHTML=''; };

        document.getElementById('pageSheet').appendChild(el); selectElement(el);
    }

    function onMove(e) {
        if(!selectedEl) return;
        e.preventDefault();
        const dx = e.clientX - startX, dy = e.clientY - startY;
        if(isMoving) { selectedEl.style.left=(startLeft+dx)+'px'; selectedEl.style.top=(startTop+dy)+'px'; updatePropsUI(); }
        else if(isResizing) { selectedEl.style.width=(startW+dx)+'px'; selectedEl.style.height=(startH+dy)+'px'; updatePropsUI(); }
    }
    function onUp() { isMoving=false; isResizing=false; document.removeEventListener('mousemove', onMove); document.removeEventListener('mouseup', onUp); }
    
    function selectElement(el) { if(selectedEl) selectedEl.classList.remove('selected'); selectedEl=el; el.classList.add('selected'); showProps(el); }
    function deselectAll(e) { if(e.target.id==='canvasContainer'||e.target.id==='pageSheet') { if(selectedEl) selectedEl.classList.remove('selected'); selectedEl=null; document.getElementById('propsContent').innerHTML=''; } }

    function showProps(el) {
        const type = el.dataset.type;
        let h = `<div class="mb-2"><label class="small fw-bold">Pos X/Y</label><div class="d-flex gap-1"><input type="number" class="form-control form-control-sm" id="pX" value="${parseInt(el.style.left)}" onchange="el.style.left=this.value+'px'"><input type="number" class="form-control form-control-sm" id="pY" value="${parseInt(el.style.top)}" onchange="el.style.top=this.value+'px'"></div></div>`;
        h += `<div class="mb-2"><label class="small fw-bold">W/H</label><div class="d-flex gap-1"><input type="number" class="form-control form-control-sm" id="pW" value="${parseInt(el.style.width)}" onchange="el.style.width=this.value+'px'"><input type="number" class="form-control form-control-sm" id="pH" value="${parseInt(el.style.height)}" onchange="el.style.height=this.value+'px'"></div></div>`;
        
        // Propiedades específicas por tipo
        if(type==='text'||type==='variable') {
            h += `<hr><label class="small fw-bold">Color Texto</label><input type="color" class="form-control form-control-color w-100" onchange="selectedEl.querySelector('.element-content').style.color=this.value">`;
            h += `<label class="small fw-bold mt-2">Tamaño Fuente</label><input type="number" class="form-control form-control-sm" placeholder="14" onchange="selectedEl.querySelector('.element-content').style.fontSize=this.value+'px'">`;
        }
        if(type==='image') {
            h += `<hr><label class="small fw-bold">Imagen</label><input type="file" class="form-control form-control-sm" onchange="const r=new FileReader();r.onload=e=>selectedEl.querySelector('img').src=e.target.result;r.readAsDataURL(this.files[0])">`;
        }
        if(type==='box'||type==='line') {
            h += `<hr><label class="small fw-bold">Color Fondo</label><input type="color" class="form-control form-control-color w-100" onchange="selectedEl.style.backgroundColor=this.value">`;
            if(type==='box') h += `<label class="small fw-bold mt-2">Borde</label><input type="text" class="form-control form-control-sm" placeholder="1px solid #000" onchange="selectedEl.style.border=this.value">`;
        }
        
        document.getElementById('propsContent').innerHTML = h;
    }
    function updatePropsUI() { 
        if(document.getElementById('pX') && selectedEl) {
            document.getElementById('pX').value=parseInt(selectedEl.style.left); 
            document.getElementById('pY').value=parseInt(selectedEl.style.top);
            document.getElementById('pW').value=parseInt(selectedEl.style.width); 
            document.getElementById('pH').value=parseInt(selectedEl.style.height);
        }
    }

    function resizePage() {
        const s = document.getElementById('pageSheet');
        const o = document.getElementById('pageOrient').value;
        const z = document.getElementById('pageSize').value;
        if(z==='a4') { s.style.width=o==='portrait'?'210mm':'297mm'; s.style.height=o==='portrait'?'297mm':'210mm'; }
        else { s.style.width=o==='portrait'?'216mm':'279mm'; s.style.height=o==='portrait'?'279mm':'216mm'; }
    }

    // Funciones de carga de datos (Databases, Tables, etc...)
    async function loadDatabases() {
        try {
            const res = await fetch(CONFIG_API, { method: 'POST', body: JSON.stringify({ action: 'get_databases' }) });
            const json = await res.json();
            if(json.success && Array.isArray(json.databases)) {
                const sel = document.getElementById('dbSelector');
                sel.innerHTML = '<option value="">-- BD --</option>';
                json.databases.forEach(db => { if(db.name) sel.innerHTML += `<option value="${db.name}">${db.name}</option>`; });
            }
        } catch(e){}
    }
    async function loadTables() {
        const db = document.getElementById('dbSelector').value;
        if(!db) return;
        try {
            const res = await fetch(SCHEMA_API, { method: 'POST', body: JSON.stringify({ action: 'get_tables', database: db }) });
            const json = await res.json();
            if(json.success && Array.isArray(json.tables)) {
                currentDbSchema = json.tables;
                const sel = document.getElementById('tableSelector');
                sel.innerHTML = '<option value="">-- Tabla --</option>';
                json.tables.forEach(t => { if(t.name) sel.innerHTML += `<option value="${t.name}">${t.name}</option>`; });
            }
        } catch(e){}
    }
    function loadColumns() {
        const tName = document.getElementById('tableSelector').value;
        const list = document.getElementById('columnList'); list.innerHTML = '';
        if(!tName) return;
        if(cmEditor && !cmEditor.getValue()) cmEditor.setValue(`SELECT * FROM ${tName} LIMIT 10`);
        
        if(Array.isArray(currentDbSchema)) {
            const t = currentDbSchema.find(x => x && x.name === tName);
            if(t && Array.isArray(t.columns)) {
                t.columns.forEach(c => {
                    const chip = document.createElement('div'); chip.className='variable-chip'; chip.draggable=true;
                    chip.innerHTML=`<i class="fas fa-tag me-1"></i>${c.name}`;
                    chip.ondragstart=(e)=>startDrag(e,'variable',`{{${c.name}}}`);
                    list.appendChild(chip);
                });
            }
        }
    }
    
    function toggleConsole() { document.getElementById('sqlConsole').classList.toggle('active'); if(cmEditor) cmEditor.refresh(); }
    
    async function loadSavedReport(id) {
        try {
            const res = await fetch(EXPORT_API, { method: 'POST', body: JSON.stringify({ action: 'list_exports' }) });
            const json = await res.json();
            const r = json.exports.find(x => x.id == id);
            if(r) {
                document.getElementById('repName').value = r.name;
                document.getElementById('dbSelector').value = r.database;
                if(r.format) document.getElementById('repFormat').value = r.format;
                if(r.query && cmEditor) cmEditor.setValue(r.query);
                if(r.layout) {
                     // IMPORTANTE: Al cargar, necesitamos reactivar la edición sobre el HTML guardado "limpio"
                     // Esto es un poco truco: Reemplazamos los estilos absolutos por interactivos de nuevo
                     const tempDiv = document.createElement('div');
                     tempDiv.innerHTML = r.layout;
                     
                     document.getElementById('pageSheet').innerHTML = ''; // Limpiar
                     
                     // Recrear elementos interactivos a partir del HTML guardado
                     Array.from(tempDiv.children).forEach(child => {
                         const type = child.dataset.type || 'box'; // Fallback
                         const x = parseInt(child.style.left || 0);
                         const y = parseInt(child.style.top || 0);
                         const content = child.innerHTML; // Contenido interno
                         
                         // Reconstruir estilos
                         const styles = {
                             width: child.style.width,
                             height: child.style.height,
                             background: child.style.backgroundColor,
                             border: child.style.border
                         };
                         
                         // Usar la función original para crear el bloque interactivo
                         createElement(type, x, y, '', styles);
                         
                         // Restaurar contenido interno específico (texto, img)
                         const newEl = selectedEl; // createElement selecciona el nuevo
                         const inner = newEl.querySelector('.element-content');
                         if(inner) {
                             if(type === 'text') inner.innerText = child.innerText; // Recuperar texto
                             // Restaurar estilos internos (color, font-size)
                             if(child.style.fontFamily) inner.style.fontFamily = child.style.fontFamily;
                             if(child.querySelector('.element-content')) {
                                 // Si guardamos el innerHTML completo
                                 inner.innerHTML = child.querySelector('.element-content').innerHTML;
                                 inner.style.cssText = child.querySelector('.element-content').style.cssText;
                             }
                         }
                     });
                }
                await loadTables();
            }
        } catch(e) {}
    }
</script>
</body>
</html>