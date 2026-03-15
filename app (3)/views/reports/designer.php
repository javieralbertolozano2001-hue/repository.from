<?php 
// Capturamos el ID si venimos a editar, o vacío si es nuevo
$id = $_GET['id'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diseñador de Informes PRO</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/dracula.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/addon/hint/show-hint.min.css">
    
    <style>
        /* ESTILOS GENERALES */
        body { background-color: #f0f2f5; height: 100vh; display: flex; flex-direction: column; overflow: hidden; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        /* Navbar Superior */
        .navbar-custom { background: linear-gradient(135deg, #1a237e 0%, #283593 100%); color: white; height: 60px; flex-shrink: 0; box-shadow: 0 2px 10px rgba(0,0,0,0.2); z-index: 1000; }
        .brand-text { font-weight: 700; letter-spacing: 0.5px; font-size: 1.1rem; }
        
        /* Layout Principal */
        .main-container { display: flex; flex: 1; overflow: hidden; position: relative; }
        
        /* Sidebar (Configuración) */
        .sidebar { width: 320px; background: white; border-right: 1px solid #ddd; display: flex; flex-direction: column; overflow-y: auto; flex-shrink: 0; z-index: 10; transition: margin-left 0.3s; }
        .sidebar-header { padding: 15px; border-bottom: 1px solid #eee; background: #f8f9fa; }
        .sidebar-section { padding: 15px; border-bottom: 1px solid #f1f1f1; }
        .sidebar-title { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #888; margin-bottom: 10px; letter-spacing: 0.5px; }
        
        /* Área de Trabajo (Centro) */
        .workspace { flex: 1; display: flex; flex-direction: column; background: #e3e6e8; overflow: hidden; }
        
        /* Pestañas */
        .workspace-tabs { background: white; border-bottom: 1px solid #ddd; padding: 0 15px; flex-shrink: 0; }
        .nav-link { color: #555; border: none; border-bottom: 3px solid transparent; padding: 12px 15px; font-weight: 500; }
        .nav-link.active { color: #1a237e; border-bottom-color: #1a237e; background: transparent; font-weight: 700; }
        .nav-link:hover { color: #1a237e; }

        /* Contenido de las pestañas */
        .tab-content-area { flex: 1; overflow: hidden; position: relative; display: flex; flex-direction: column; }
        .tab-pane { height: 100%; width: 100%; padding: 10px; overflow: hidden; }

        /* CodeMirror Ajustes */
        .CodeMirror { height: 100% !important; border-radius: 6px; font-family: 'Fira Code', 'Consolas', monospace; font-size: 13px; line-height: 1.5; border: 1px solid #ccc; }
        
        /* Split View (Diseño | Preview) */
        .split-view { display: flex; height: 100%; gap: 10px; }
        .editor-pane { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .preview-pane { flex: 1; display: flex; flex-direction: column; background: #525659; border-radius: 6px; overflow: hidden; min-width: 0; position: relative; border: 1px solid #444; }
        
        /* Toolbar del Editor */
        .editor-toolbar { background: white; padding: 8px; border-radius: 6px; margin-bottom: 8px; border: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.03); }
        
        /* Iframe Preview */
        .preview-container { flex: 1; overflow: auto; display: flex; justify-content: center; padding: 20px; background-image: radial-gradient(#666 1px, transparent 1px); background-size: 20px 20px; }
        .preview-iframe { background: white; box-shadow: 0 0 20px rgba(0,0,0,0.5); border: none; transition: width 0.3s, height 0.3s; }
        
        /* Inputs Mini para Márgenes */
        .input-mini { height: 28px; padding: 0 5px; font-size: 12px; text-align: center; border: 1px solid #ced4da; border-radius: 4px; }
        
        /* Badge para Variables */
        .var-badge { cursor: pointer; transition: all 0.2s; font-family: monospace; font-size: 0.85rem; }
        .var-badge:hover { background-color: #e9ecef; transform: translateX(5px); }

        /* Estilo para inputs de parámetros detectados */
        .param-input-group { background: #fff3cd; border: 1px solid #ffeeba; padding: 10px; border-radius: 6px; margin-bottom: 10px; display: none; }
        .param-item { display: flex; align-items: center; gap: 5px; margin-bottom: 5px; }
        .param-label { font-weight: bold; font-size: 0.8rem; color: #856404; min-width: 80px; }

        /* Loader */
        .loader-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; display:flex; justify-content:center; align-items:center; backdrop-filter: blur(2px); }
    </style>
</head>
<body>

<div id="globalLoader" class="loader-overlay" style="display:none;">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
</div>

<nav class="navbar navbar-custom px-3">
    <div class="d-flex align-items-center">
        <div class="bg-white rounded-circle p-1 me-2 d-flex justify-content-center align-items-center" style="width:32px; height:32px;">
            <i class="fas fa-file-invoice text-primary"></i>
        </div>
        <span class="brand-text">Report Designer <span class="badge bg-warning text-dark ms-2" style="font-size: 0.6rem;">PRO</span></span>
    </div>
    <div>
        <button class="btn btn-outline-light btn-sm me-2 border-0 opacity-75" onclick="window.history.back()">
            <i class="fas fa-times"></i> Cancelar
        </button>
        <button class="btn btn-success btn-sm fw-bold px-4 shadow-sm" onclick="saveReport()">
            <i class="fas fa-save me-1"></i> GUARDAR REPORTE
        </button>
    </div>
</nav>

<div class="main-container">

    <div class="sidebar shadow-sm">
        <div class="sidebar-header">
            <h6 class="m-0 fw-bold text-dark"><i class="fas fa-sliders-h me-1"></i> Propiedades</h6>
        </div>
        
        <div class="sidebar-section">
            <div class="sidebar-title">General</div>
            <div class="mb-2">
                <label class="form-label small fw-bold text-muted mb-1">Nombre del Informe</label>
                <input type="text" id="repName" class="form-control form-control-sm" placeholder="Ej: Reporte de Ventas">
            </div>
            <div class="mb-2">
                <label class="form-label small fw-bold text-muted mb-1">Base de Datos</label>
                <select id="dbSelector" class="form-select form-select-sm" onchange="loadTables()">
                    <option value="">Cargando...</option>
                </select>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label small fw-bold text-muted mb-1">Formato</label>
                    <select id="repFormat" class="form-select form-select-sm">
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                        <option value="html">HTML / Web</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-muted mb-1">Orientación</label>
                    <select id="pageOrient" class="form-select form-select-sm" onchange="refreshPreview()">
                        <option value="portrait">Vertical</option>
                        <option value="landscape">Horizontal</option>
                    </select>
                </div>
            </div>
            <input type="hidden" id="repDesc">
        </div>

        <div class="sidebar-section bg-light">
            <div class="sidebar-title text-center mb-2">Márgenes (mm)</div>
            <div class="d-flex flex-column align-items-center gap-2">
                <input type="number" id="mTop" class="form-control input-mini w-25 shadow-sm" value="15" title="Superior" onchange="refreshPreview()">
                <div class="d-flex justify-content-center gap-5 w-100">
                    <input type="number" id="mLeft" class="form-control input-mini w-25 shadow-sm" value="15" title="Izquierdo" onchange="refreshPreview()">
                    <input type="number" id="mRight" class="form-control input-mini w-25 shadow-sm" value="15" title="Derecho" onchange="refreshPreview()">
                </div>
                <input type="number" id="mBottom" class="form-control input-mini w-25 shadow-sm" value="15" title="Inferior" onchange="refreshPreview()">
            </div>
        </div>

        <div class="sidebar-section flex-grow-1 d-flex flex-column p-0">
            <div class="sidebar-title p-3 pb-1"><i class="fas fa-tags"></i> Variables Disponibles</div>
            <div class="list-group list-group-flush small overflow-auto h-100" id="fieldList">
                <div class="text-center text-muted p-4">
                    <i class="fas fa-database fa-2x mb-3 opacity-25"></i><br>
                    Genera la consulta SQL para ver los campos aquí.
                </div>
            </div>
        </div>
    </div>

    <div class="workspace">
        <ul class="nav nav-tabs workspace-tabs pt-2" id="mainTabs" role="tablist">
            <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#visual"><i class="fas fa-magic me-1"></i> Asistente</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#manual"><i class="fas fa-code me-1"></i> Editor SQL</a></li>
            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#layout"><i class="fas fa-paint-brush me-1"></i> Diseño & Preview</a></li>
        </ul>

        <div class="tab-content tab-content-area">
            
            <div class="tab-pane fade show active" id="visual">
                <div class="container-fluid h-100 p-0">
                    <div class="row h-100 g-0">
                        <div class="col-12 h-100 d-flex flex-column">
                            <div class="card h-100 border-0 shadow-none bg-transparent">
                                <div class="card-body h-100 d-flex flex-column">
                                    <div class="alert alert-primary py-2 small shadow-sm border-0">
                                        <i class="fas fa-info-circle me-1"></i> Selecciona una tabla y las columnas que necesitas. Luego haz clic en "Generar SQL".
                                    </div>
                                    <div class="row flex-grow-1" style="min-height: 0;">
                                        <div class="col-md-5 d-flex flex-column h-100">
                                            <label class="fw-bold text-secondary small mb-2">1. TABLAS DISPONIBLES</label>
                                            <select id="tableSelector" class="form-select flex-grow-1 shadow-sm border-0" multiple size="10" onchange="loadColumns()"></select>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-chevron-right fa-2x text-muted opacity-25"></i>
                                        </div>
                                        <div class="col-md-5 d-flex flex-column h-100">
                                            <label class="fw-bold text-secondary small mb-2">2. COLUMNAS A USAR</label>
                                            <select id="colSelector" class="form-select flex-grow-1 shadow-sm border-0" multiple size="10"></select>
                                        </div>
                                    </div>
                                    <div class="text-end mt-3">
                                        <button class="btn btn-primary px-4 shadow-sm" onclick="generateSQLFromVisual()">Generar Consulta SQL <i class="fas fa-arrow-right ms-2"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="manual">
                <div class="d-flex flex-column h-100">
                    
                    <div id="paramsContainer" class="param-input-group shadow-sm">
                        <div class="d-flex align-items-center mb-2 text-warning-emphasis border-bottom border-warning-subtle pb-1">
                            <i class="fas fa-filter me-2"></i> <strong>Parámetros URL Detectados (WHERE)</strong>
                        </div>
                        <div id="dynamicInputs" class="d-flex flex-wrap gap-3">
                            </div>
                        <small class="text-muted d-block mt-1 fst-italic" style="font-size: 11px;">
                            * Ingresa valores de prueba. En el reporte real, estos valores vendrán de la URL (ej: ?id=123).
                        </small>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted"><i class="fas fa-lightbulb text-warning"></i> Tip: Usa <code>{{variable}}</code> para filtrar datos dinámicamente.y php se utiliza asi ejemplo URL =  viewer.php?id=rpt_698fa50d8ed3c&id_cliente=45&status=Pagado</span>
                        <button class="btn btn-sm btn-primary fw-bold shadow-sm" onclick="previewData()"><i class="fas fa-play me-1"></i> EJECUTAR CONSULTA</button>
                    </div>

                    <div class="card shadow-sm border-0 mb-3" style="height: 40%; overflow: hidden;">
                        <textarea id="sqlEditor"></textarea>
                    </div>
                    
                    <div class="flex-grow-1 card shadow-sm border-0 d-flex flex-column overflow-hidden">
                        <div class="card-header bg-light py-2 small fw-bold border-bottom d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-table text-secondary"></i> Vista Previa de Datos</span>
                            <span id="rowCount" class="badge bg-secondary rounded-pill">0 registros</span>
                        </div>
                        <div class="card-body p-0 overflow-auto">
                            <table class="table table-sm table-striped table-hover mb-0 small font-monospace" id="previewTable">
                                <thead class="table-light sticky-top"><tr><th class="p-3 text-muted text-center">Esperando ejecución...</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="layout">
                <div class="split-view">
                    
                    <div class="editor-pane">
                        <div class="editor-toolbar">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-file-alt"></i> Plantillas
                                </button>
                                <ul class="dropdown-menu shadow">
                                    <li><h6 class="dropdown-header">Básicos</h6></li>
                                    <li><button class="dropdown-item" onclick="loadTemplate('table')">📊 Listado Tabla</button></li>
                                    <li><button class="dropdown-item" onclick="loadTemplate('letter')">✉️ Carta Formal</button></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header">Avanzados</h6></li>
                                    <li><button class="dropdown-item" onclick="loadTemplate('invoice')">🧾 Factura Moderna</button></li>
                                    <li><button class="dropdown-item" onclick="loadTemplate('certificate')">🏅 Certificado</button></li>
                                    <li><button class="dropdown-item" onclick="loadTemplate('card')">📦 Ficha Producto (Img)</button></li>
                                </ul>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="triggerImageUpload()" title="Insertar Imagen"><i class="fas fa-image"></i> Imagen</button>
                                <button class="btn btn-sm btn-outline-dark" onclick="insertTag('{{rows}}')" title="Insertar Bucle"><i class="fas fa-sync"></i> Loop</button>
                            </div>

                            <button class="btn btn-sm btn-primary" onclick="refreshPreview()"><i class="fas fa-sync-alt"></i></button>
                        </div>
                        
                        <div class="flex-grow-1 shadow-sm rounded overflow-hidden border">
                            <textarea id="layoutEditor"></textarea>
                        </div>
                    </div>

                    <div class="preview-pane shadow">
                        <div class="bg-dark text-white p-2 d-flex justify-content-between align-items-center small">
                            <span class="fw-bold"><i class="fas fa-eye"></i> Vista Previa</span>
                            <button class="btn btn-xs btn-outline-light border-0 py-0" onclick="openPopupPreview()"><i class="fas fa-external-link-alt"></i> Fullscreen</button>
                        </div>
                        <div class="preview-container">
                            <iframe id="liveFrame" class="preview-iframe"></iframe>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<input type="file" id="imgInput" accept="image/*" style="display:none" onchange="handleImageFile(this)">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/sql/sql.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>

<script>
    // ==========================================
    // CONFIGURACIÓN DE RUTAS (AJUSTA SI ES NECESARIO)
    // ==========================================
    const API_EXPORT = '../../app/ExportController.php';
    const API_CONFIG = '../../app/ConfiguradorController.php';
    const API_SCHEMA = '../../app/SchemaController.php';
    const EDIT_ID = '<?php echo $id; ?>';

    // Variables Globales
    let sqlEditor, layoutEditor;
    let currentDbSchema = [];
    let currentDataCache = [];
    let detectedParams = new Set();

    // ==========================================
    // 1. INICIALIZACIÓN
    // ==========================================
    document.addEventListener('DOMContentLoaded', async () => {
        // Inicializar CodeMirror SQL
        sqlEditor = CodeMirror.fromTextArea(document.getElementById('sqlEditor'), {
            mode: 'text/x-sql', theme: 'dracula', lineNumbers: true,
            extraKeys: {"Ctrl-Space": "autocomplete"}
        });
        
        // Inicializar CodeMirror HTML
        layoutEditor = CodeMirror.fromTextArea(document.getElementById('layoutEditor'), {
            mode: 'htmlmixed', theme: 'dracula', lineNumbers: true,
            autoCloseTags: true, matchBrackets: true
        });

        // Escuchar cambios en SQL para detectar {{parametros}}
        sqlEditor.on('change', () => { detectSqlParams(); });

        // Evento cambio de pestañas (corrige renderizado de CodeMirror)
        document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', e => {
                sqlEditor.refresh();
                layoutEditor.refresh();
                if(e.target.getAttribute('href') === '#layout') refreshPreview();
            });
        });

        // Cargar Base de Datos
        await loadDatabases();

        // Si hay ID, cargar reporte existente
        if(EDIT_ID) {
            await loadReportData(EDIT_ID);
        } else {
            // Si es nuevo, cargar plantilla por defecto
            loadTemplate('table');
        }
    });

    function showLoader(show) {
        document.getElementById('globalLoader').style.display = show ? 'flex' : 'none';
    }

    // ==========================================
    // 2. LÓGICA DE BASE DE DATOS Y SQL
    // ==========================================
    
    // Cargar lista de BDs
    async function loadDatabases() {
        try {
            const res = await fetch(API_CONFIG, { method: 'POST', body: JSON.stringify({ action: 'get_databases' }) });
            const json = await res.json();
            const sel = document.getElementById('dbSelector');
            sel.innerHTML = '<option value="">Seleccione BD...</option>';
            if (json.success) json.databases.forEach(db => sel.innerHTML += `<option value="${db.name}">${db.name}</option>`);
        } catch(e) { console.error("Error BD", e); }
    }

    // Cargar Tablas
    async function loadTables() {
        const db = document.getElementById('dbSelector').value;
        if(!db) return;
        showLoader(true);
        try {
            const res = await fetch(API_SCHEMA, { method: 'POST', body: JSON.stringify({ action: 'get_tables', database: db }) });
            const json = await res.json();
            const sel = document.getElementById('tableSelector');
            sel.innerHTML = '';
            if(json.success) {
                currentDbSchema = json.tables;
                json.tables.forEach(t => sel.innerHTML += `<option value="${t.name}">${t.name}</option>`);
            }
        } catch(e) { console.error(e); }
        showLoader(false);
    }

    // Cargar Columnas
    function loadColumns() {
        const tName = document.getElementById('tableSelector').value;
        const sel = document.getElementById('colSelector');
        sel.innerHTML = '';
        const t = currentDbSchema.find(x => x.name === tName);
        if(t) {
            sel.innerHTML = '<option value="*">* (Todo)</option>';
            t.columns.forEach(c => sel.innerHTML += `<option value="${c.name}">${c.name}</option>`);
        }
    }

    // Generar SQL Simple desde Visual
    function generateSQLFromVisual() {
        const t = document.getElementById('tableSelector').value;
        const cols = Array.from(document.getElementById('colSelector').selectedOptions).map(o => o.value).join(', ') || '*';
        
        if(!t) return alert('❌ Por favor selecciona una tabla primero.');
        
        sqlEditor.setValue(`SELECT ${cols} \nFROM ${t} \nLIMIT 50`);
        
        // Mover a la pestaña SQL
        const tab = new bootstrap.Tab(document.querySelector('a[href="#manual"]'));
        tab.show();
        
        // Ejecutar
        setTimeout(previewData, 300);
    }

    // ==========================================
    // 3. DETECCIÓN Y MANEJO DE PARÁMETROS {{param}}
    // ==========================================
    function detectSqlParams() {
        const sql = sqlEditor.getValue();
        const regex = /{{\s*([a-zA-Z0-9_]+)\s*}}/g;
        let match;
        const newParams = new Set();
        const reserved = ['rows', 'date', 'report_name']; // Variables reservadas del sistema

        while ((match = regex.exec(sql)) !== null) {
            if(!reserved.includes(match[1])) {
                newParams.add(match[1]);
            }
        }

        // Si cambiaron los parámetros, regenerar inputs
        const container = document.getElementById('paramsContainer');
        const inputsDiv = document.getElementById('dynamicInputs');
        
        // Verificar diferencia simple de tamaño para redibujar
        if(newParams.size !== detectedParams.size || [...newParams].some(x => !detectedParams.has(x))) {
            detectedParams = newParams;
            inputsDiv.innerHTML = '';
            
            if(detectedParams.size > 0) {
                container.style.display = 'block';
                detectedParams.forEach(param => {
                    // Recuperar valor previo si existe
                    const oldVal = localStorage.getItem('param_temp_' + param) || '';
                    inputsDiv.innerHTML += `
                        <div class="param-item">
                            <span class="param-label">${param}:</span>
                            <input type="text" class="form-control form-control-sm param-input shadow-none" 
                                   data-key="${param}" value="${oldVal}" 
                                   placeholder="Valor prueba..." 
                                   onchange="localStorage.setItem('param_temp_${param}', this.value)">
                        </div>
                    `;
                });
            } else {
                container.style.display = 'none';
            }
        }
    }

    // Reemplaza los parámetros con los valores de los inputs para la PREVIEW
    function getSqlForPreview() {
        let sql = sqlEditor.getValue();
        document.querySelectorAll('.param-input').forEach(input => {
            const key = input.getAttribute('data-key');
            let val = input.value;
            // Si está vacío, pon algo genérico o null para que no rompa la SQL
            if(val === '') val = '0'; 
            
            // Si no es número, envolver en comillas
            if(isNaN(val)) val = `'${val}'`;

            const regex = new RegExp(`{{\\s*${key}\\s*}}`, 'g');
            sql = sql.replace(regex, val);
        });
        return sql;
    }

    // ==========================================
    // 4. EJECUCIÓN Y VISTA PREVIA DE DATOS
    // ==========================================
    async function previewData() {
        const db = document.getElementById('dbSelector').value;
        if(!db) return alert("⚠️ Selecciona una Base de Datos.");

        // Usamos el SQL procesado (con valores reales de prueba)
        const sqlToRun = getSqlForPreview();

        const btn = document.querySelector('button[onclick="previewData()"]');
        const oldText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ejecutando...';
        btn.disabled = true;

        try {
            const res = await fetch(API_EXPORT, { 
                method: 'POST', 
                body: JSON.stringify({ action: 'preview_query', query: sqlToRun, database: db }) 
            });
            const json = await res.json();

            const tbody = document.querySelector('#previewTable tbody');
            const thead = document.querySelector('#previewTable thead tr');
            tbody.innerHTML = ''; thead.innerHTML = '';

            if(json.success) {
                currentDataCache = json.preview.rows;
                document.getElementById('rowCount').innerText = json.preview.rows.length + ' filas';

                if(json.preview.rows.length === 0) {
                     tbody.innerHTML = '<tr><td colspan="100" class="text-center py-3 text-muted">La consulta no devolvió resultados.</td></tr>';
                }

                // Renderizar cabeceras
                json.preview.columns.forEach(c => thead.innerHTML += `<th>${c.name}</th>`);
                
                // Renderizar filas
                json.preview.rows.forEach(r => {
                    let tr = '<tr>';
                    Object.values(r).forEach(v => tr += `<td>${v ?? ''}</td>`);
                    tbody.innerHTML += tr + '</tr>';
                });

                updateVariablesList(json.preview.columns);
            } else {
                tbody.innerHTML = `<tr><td class="text-danger fw-bold p-3"><i class="fas fa-exclamation-triangle"></i> Error SQL: ${json.error}</td></tr>`;
                document.getElementById('rowCount').innerText = 'Error';
            }
        } catch(e) {
            alert('Error de conexión.');
        } finally {
            btn.innerHTML = oldText;
            btn.disabled = false;
        }
    }

    function updateVariablesList(cols) {
        const list = document.getElementById('fieldList');
        list.innerHTML = `
            <div class="d-grid gap-2 mb-3">
                <button class="btn btn-outline-primary btn-sm text-start" onclick="insertTag('{{rows}}')"><i class="fas fa-sync me-2"></i> Bucle de Filas</button>
                <button class="btn btn-outline-success btn-sm text-start" onclick="insertTag('{{date}}')"><i class="far fa-calendar-alt me-2"></i> Fecha Actual</button>
            </div>
            <div class="small fw-bold text-uppercase text-muted mb-2 border-bottom pb-1">Campos SQL</div>
        `;
        cols.forEach(c => {
            list.innerHTML += `
                <div class="var-badge p-2 mb-1 bg-white border rounded text-secondary" onclick="insertTag('{{${c.name}}}')">
                    <i class="fas fa-cube text-muted me-1"></i> ${c.name}
                </div>`;
        });
    }

    // ==========================================
    // 5. DISEÑO: IMÁGENES Y RENDERIZADO
    // ==========================================

    function triggerImageUpload() {
        document.getElementById('imgInput').click();
    }

    function handleImageFile(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Insertamos la imagen en Base64
                const imgTag = `<img src="${e.target.result}" style="width:150px; height:auto; display:block; margin: 10px auto;">`;
                insertTag(imgTag);
            };
            reader.readAsDataURL(input.files[0]);
        }
        input.value = ''; 
    }

    function insertTag(tag) {
        layoutEditor.replaceSelection(tag);
        layoutEditor.focus();
    }

    function getRenderedHTML() {
        let html = layoutEditor.getValue();
        const data = currentDataCache;
        const name = document.getElementById('repName').value || 'Sin Título';
        
        // Configuración Página
        const mt = document.getElementById('mTop').value + 'mm';
        const mb = document.getElementById('mBottom').value + 'mm';
        const ml = document.getElementById('mLeft').value + 'mm';
        const mr = document.getElementById('mRight').value + 'mm';
        const orient = document.getElementById('pageOrient').value;

        // Variables Sistema
        html = html.replace(/{{report_name}}/g, name)
                   .replace(/{{date}}/g, new Date().toLocaleDateString('es-ES'));

        // Reemplazar Parametros Visuales (los del WHERE) en el HTML si existen
        document.querySelectorAll('.param-input').forEach(input => {
            const key = input.getAttribute('data-key');
            const regex = new RegExp(`{{\\s*${key}\\s*}}`, 'g');
            html = html.replace(regex, input.value);
        });

        let bodyContent = '';

        // --- LÓGICA DE BUCLE ---
        if (html.includes('{{rows}}')) {
            // Modo Lista/Tabla
            let rowsHtml = '';
            if(data.length > 0) {
                data.forEach(row => {
                    // Generación automática de TR simple si no se define estructura compleja
                    // (Esta es una simplificación, idealmente {{rows}} repite un bloque)
                    // Para que {{rows}} funcione bien, asumiremos que el usuario quiere filas de tabla
                    // OJO: Si la plantilla es compleja, el usuario debería usar un motor de plantillas real.
                    // Aquí hacemos: cada fila genera un <tr> con <td> de cada valor.
                    let tr = '<tr>';
                    Object.values(row).forEach(val => {
                        tr += `<td style="border:1px solid #ddd; padding:6px;">${val ?? ''}</td>`;
                    });
                    tr += '</tr>';
                    rowsHtml += tr;
                });
            } else {
                rowsHtml = '<tr><td colspan="10" style="text-align:center; padding:15px; color:#999;">Sin datos en la vista previa</td></tr>';
            }
            bodyContent = html.replace('{{rows}}', rowsHtml);
        } else {
            // Modo Ficha Individual (Muestra solo el primer registro encontrado)
            if(data.length > 0) {
                bodyContent = html;
                const row = data[0];
                Object.keys(row).forEach(key => {
                    const regex = new RegExp(`{{\\s*${key}\\s*}}`, 'g');
                    bodyContent = bodyContent.replace(regex, row[key] ?? '');
                });
            } else {
                bodyContent = html; // Muestra la plantilla vacía
            }
        }

        // Construcción del documento final para impresión
        return `
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    @page { size: ${orient === 'landscape' ? 'A4 landscape' : 'A4'}; margin: ${mt} ${mr} ${mb} ${ml}; }
                    body { font-family: Arial, sans-serif; margin: 0; padding: ${mt} ${mr} ${mb} ${ml}; background:white; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
                    th, td { padding: 5px; text-align: left; }
                    img { max-width: 100%; }
                    /* Clases utilitarias básicas */
                    .text-center { text-align: center; }
                    .text-right { text-align: right; }
                    .bold { font-weight: bold; }
                    .mb-2 { margin-bottom: 10px; }
                </style>
            </head>
            <body>${bodyContent}</body>
            </html>
        `;
    }

    function refreshPreview() {
        const frame = document.getElementById('liveFrame');
        const orient = document.getElementById('pageOrient').value;
        
        // Dimensiones A4 visuales
        frame.style.width = orient === 'landscape' ? '297mm' : '210mm';
        frame.style.height = orient === 'landscape' ? '210mm' : '297mm';

        const doc = frame.contentDocument || frame.contentWindow.document;
        doc.open();
        doc.write(getRenderedHTML());
        doc.close();
    }

    function openPopupPreview() {
        const win = window.open('', '_blank', 'width=1000,height=900');
        win.document.write(getRenderedHTML());
        win.document.close();
    }

    // ==========================================
    // 6. PLANTILLAS PREDEFINIDAS
    // ==========================================
    function loadTemplate(type) {
        let t = '';
        if(type === 'invoice') {
            t = `
<div style="font-family: Helvetica, sans-serif; color: #444;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom: 2px solid #333; padding-bottom:10px; margin-bottom:20px;">
        <div>
            <h1 style="margin:0; color:#333;">FACTURA</h1>
            <p style="margin:0;">Empresa Demo S.A.</p>
        </div>
        <div style="text-align:right;">
            <h3 style="margin:0;">Nº: #0001</h3>
            <p style="margin:0;">Fecha: {{date}}</p>
        </div>
    </div>
    
    <div style="margin-bottom: 20px;">
        <strong>Cliente:</strong><br>
        Consumidor Final<br>
        Ciudad, País
    </div>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#333; color:white;">
                <th style="padding:8px;">ID</th>
                <th style="padding:8px;">Descripción</th>
                <th style="padding:8px; text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            {{rows}}
        </tbody>
    </table>
    
    <div style="margin-top:30px; text-align:right;">
        <p style="font-size:1.2rem; font-weight:bold;">Total a Pagar: $ 0.00</p>
    </div>
</div>`;
        } else if (type === 'certificate') {
            t = `
<div style="border: 10px double #1a237e; padding: 40px; text-align: center; height: 90%; background-color:#fffcf0;">
    <br><br>
    <h1 style="font-family: 'Times New Roman', serif; font-size: 45px; color: #1a237e; margin-bottom: 5px;">CERTIFICADO</h1>
    <p style="font-size: 18px; color: #666; letter-spacing: 2px;">DE RECONOCIMIENTO</p>
    <br><br>
    <p style="font-size: 20px;">Este documento certifica que el registro:</p>
    <br>
    <h2 style="font-size: 30px; border-bottom: 1px solid #999; display: inline-block; padding: 0 30px 10px;">ID: {{id}}</h2>
    <br><br>
    <p style="font-size: 18px; max-width: 600px; margin: 0 auto; line-height: 1.6;">
        Ha sido validado correctamente en nuestro sistema el día {{date}}.
    </p>
    <br><br><br>
    <div style="display: flex; justify-content: space-around; margin-top:50px;">
        <div style="text-align: center;">
            <div style="border-bottom: 1px solid #000; width: 200px; margin-bottom: 10px;"></div>
            <strong>Firma Autorizada</strong>
        </div>
    </div>
</div>`;
        } else if (type === 'card') {
            t = `
<div style="width: 300px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 0 auto; text-align: center; font-family: sans-serif;">
    <div style="width: 100%; height: 150px; background: #eee; border-radius: 4px; display:flex; align-items:center; justify-content:center; margin-bottom:15px; color:#aaa;">
        (Insertar Imagen Aquí)
    </div>
    <h3 style="color: #333; margin: 0 0 10px 0;">Producto #{{id}}</h3>
    <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
        Descripción detallada del ítem seleccionado en la base de datos.
    </p>
    <div style="background: #28a745; color: white; padding: 8px 15px; border-radius: 20px; font-weight: bold; display: inline-block;">
        Activo
    </div>
</div>`;
        } else if (type === 'letter') {
             t = `
<div style="font-family: 'Times New Roman', serif; font-size: 12pt; padding: 30px;">
    <p style="text-align: right;">Ciudad, {{date}}</p>
    <br><br>
    <p><strong>A quien corresponda:</strong></p>
    <p>
        Por medio de la presente, hacemos constar que la información contenida en el siguiente reporte 
        es fiel copia de los registros almacenados en nuestra base de datos.
    </p>
    <br>
    <table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <tr style="background-color: #f2f2f2;">
            <th>Campo 1</th>
            <th>Campo 2</th>
        </tr>
        {{rows}}
    </table>
    <br><br>
    <p>Atentamente,</p>
    <br><br>
    <p>__________________________<br>El Administrador</p>
</div>`;
        } else {
            // Tabla Default
            t = `
<h2 style="color:#0056b3; border-bottom: 2px solid #0056b3; padding-bottom:5px;">{{report_name}}</h2>
<p style="font-size:12px; color:#666;">Generado el: {{date}}</p>
<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse; border-color:#dee2e6;">
    <thead style="background-color:#e9ecef;">
        <tr>
            <th>Columna A</th>
            <th>Columna B</th>
            <th>Columna C</th>
        </tr>
    </thead>
    <tbody>
        {{rows}}
    </tbody>
</table>`;
        }
        
        layoutEditor.setValue(t);
        refreshPreview();
    }

    // ==========================================
    // 7. GUARDAR REPORTE
    // ==========================================
    async function saveReport() {
        const name = document.getElementById('repName').value.trim();
        const db = document.getElementById('dbSelector').value;
        
        if(!name || !db) return alert("❌ Debes ingresar un Nombre y seleccionar la Base de Datos.");

        showLoader(true);

        // Guardamos márgenes en un JSON en description (ya que el backend suele tener campo description)
        const metaConfig = {
            margins: {
                top: document.getElementById('mTop').value,
                bottom: document.getElementById('mBottom').value,
                left: document.getElementById('mLeft').value,
                right: document.getElementById('mRight').value
            },
            orientation: document.getElementById('pageOrient').value
        };

        const payload = {
            id: EDIT_ID,
            name: name,
            database: db,
            format: document.getElementById('repFormat').value,
            query: sqlEditor.getValue(), // Se guarda la query con {{params}}
            layout: layoutEditor.getValue(), // Se guarda el HTML con imagenes en base64
            description: JSON.stringify(metaConfig),
            enabled: 1
        };

        try {
            const res = await fetch(API_EXPORT, { 
                method: 'POST', 
                body: JSON.stringify({ action: 'save_export', export: payload }) 
            });
            const json = await res.json();
            
            if(json.success) {
                alert("✅ Informe guardado correctamente.");
                window.location.href = 'index.php'; // Volver al listado
            } else {
                alert("❌ Error al guardar: " + (json.error || 'Desconocido'));
            }
        } catch(e) {
            alert("❌ Error de comunicación con el servidor.");
        } finally {
            showLoader(false);
        }
    }

    // ==========================================
    // 8. CARGA DE DATOS EXISTENTES
    // ==========================================
    async function loadReportData(id) {
        showLoader(true);
        try {
            const res = await fetch(API_EXPORT, { method: 'POST', body: JSON.stringify({ action: 'list_exports' }) });
            const json = await res.json();
            
            if(json.success) {
                const r = json.exports.find(x => x.id == id);
                if(r) {
                    document.getElementById('repName').value = r.name;
                    document.getElementById('dbSelector').value = r.database;
                    document.getElementById('repFormat').value = r.format;
                    
                    // Cargar tablas de la BD seleccionada
                    await loadTables();
                    
                    // Setear editores
                    sqlEditor.setValue(r.query);
                    layoutEditor.setValue(r.layout || '');
                    
                    // Intentar recuperar márgenes del JSON description
                    try {
                        const meta = JSON.parse(r.description);
                        if(meta.margins) {
                            document.getElementById('mTop').value = meta.margins.top;
                            document.getElementById('mBottom').value = meta.margins.bottom;
                            document.getElementById('mLeft').value = meta.margins.left;
                            document.getElementById('mRight').value = meta.margins.right;
                        }
                        if(meta.orientation) {
                            document.getElementById('pageOrient').value = meta.orientation;
                        }
                    } catch(e) {} // Si no es JSON valido, ignorar
                    
                    // Trigger update preview
                    detectSqlParams();
                    setTimeout(refreshPreview, 500);
                }
            }
        } catch(e) { console.error("Error loading", e); }
        showLoader(false);
    }

</script>
</body>
</html>