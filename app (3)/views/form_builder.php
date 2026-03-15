<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constructor de Formularios</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Swall custom styles */
        .swal2-html-container { overflow: visible !important; }
        .custom-swal-form select, .custom-swal-form input[type="text"] {
            width: 100%; padding: 0.6rem 0.8rem; border-radius: 0.5rem;
            border: 1px solid #cbd5e1; outline: none; margin-top: 0.3rem; font-size: 0.875rem; background-color: white;
        }
        .custom-swal-form select:focus, .custom-swal-form input[type="text"]:focus {
            border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        /* Estilo tipo Google Forms para las tarjetas */
        .field-card { transition: all 0.2s ease; border-left: 4px solid transparent; }
        .field-card:hover { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); transform: translateY(-2px); }
        .field-card.type-text { border-left-color: #3b82f6; }
        .field-card.type-number { border-left-color: #10b981; }
        .field-card.type-relation { border-left-color: #8b5cf6; }
        .field-card.type-select { border-left-color: #f59e0b; }
        .field-card.type-checkbox { border-left-color: #ec4899; }
        .field-card.type-date { border-left-color: #14b8a6; }
    </style>
</head>
<body class="bg-[#f0f4f8] text-slate-800 font-sans h-screen flex overflow-hidden">

    <aside class="w-72 bg-white flex flex-col h-full shadow-[4px_0_24px_rgba(0,0,0,0.04)] z-20 flex-shrink-0 border-r border-slate-200">
        <div class="p-6 bg-white border-b border-slate-100 flex items-center justify-center">
            <h1 class="text-xl font-black text-indigo-600 flex items-center gap-2 tracking-tight">
                <i class="fas fa-layer-group text-indigo-500"></i> FormBuilder
            </h1>
        </div>
        
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <button onclick="createNewTable()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition-all flex items-center justify-center gap-2">
                <i class="fas fa-plus"></i> Nuevo Formulario
            </button>
        </div>

        <div class="p-4 flex-1 flex flex-col min-h-0">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 px-2">Mis Formularios</h3>
            <div id="tables-list" class="space-y-1 overflow-y-auto flex-1 pr-2">
                <div class="flex flex-col items-center justify-center h-20 text-slate-400 text-sm animate-pulse">
                    <i class="fas fa-spinner fa-spin mb-2 text-lg"></i> Cargando...
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden relative">
        <header class="bg-white px-8 py-4 flex justify-between items-center z-10 border-b border-slate-200 shadow-sm sticky top-0">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-3" id="current-table-title">Selecciona un formulario</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <p class="text-xs text-slate-500 font-medium uppercase tracking-wider" id="db-indicator">Conectando...</p>
                </div>
            </div>
        </header>

        <div class="p-8 flex-1 overflow-y-auto bg-[#f0f4f8]">
            <div id="empty-state" class="flex flex-col items-center justify-center h-full text-slate-400 max-w-md mx-auto text-center">
                <div class="w-24 h-24 bg-white rounded-full shadow-sm flex items-center justify-center mb-6">
                    <i class="fas fa-file-signature text-4xl text-indigo-300"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-700 mb-2">Diseñador de Formularios</h3>
                <p class="text-slate-500">Crea formularios dinámicos seleccionando o creando una tabla en el panel izquierdo.</p>
            </div>

            <div id="schema-container" class="hidden max-w-4xl mx-auto pb-20">
                <div class="bg-white rounded-t-2xl rounded-b-lg shadow-sm border border-slate-200 p-8 mb-6 border-t-8 border-t-indigo-500">
                    <h2 id="form-display-title" class="text-3xl font-black text-slate-800 mb-2 capitalize">Titulo</h2>
                    <p class="text-slate-500 text-sm border-b border-slate-100 pb-4">Configura los campos que los usuarios deberán llenar para registrar información en esta tabla.</p>
                    <div class="mt-4 flex items-center gap-2 text-xs font-mono text-slate-400 bg-slate-50 p-2 rounded-lg inline-block">
                        <i class="fas fa-database"></i> Tabla MySQL: <span id="form-db-name" class="font-bold text-slate-600"></span>
                    </div>
                </div>

                <div id="dynamic-fields-list" class="space-y-4"></div>

                <div class="mt-6 text-center">
                    <button onclick="openAddColumnModal()" class="bg-white border-2 border-dashed border-indigo-200 text-indigo-600 hover:bg-indigo-50 hover:border-indigo-400 px-8 py-4 rounded-xl font-bold transition-all flex items-center justify-center gap-2 mx-auto shadow-sm w-full md:w-auto">
                        <i class="fas fa-plus-circle text-lg"></i> Agregar Nuevo Campo al Formulario
                    </button>
                </div>

                <div class="mt-12 pt-6 border-t border-slate-200">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <i class="fas fa-lock"></i> Campos Protegidos del Sistema
                    </h4>
                    <div id="system-fields-list" class="grid grid-cols-2 md:grid-cols-3 gap-3"></div>
                </div>
            </div>
        </div>
    </main>

    <template id="add-field-template">
        <div class="custom-swal-form text-left space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nombre de la Pregunta / Etiqueta</label>
                <input type="text" id="swal-col-name" placeholder="Ej: Correo electrónico, Categoría, Estado..." class="text-lg font-medium">
            </div>
            
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">¿Qué tipo de respuesta esperas?</label>
                <select id="swal-col-type" onchange="window.toggleRelationConfig()" class="font-medium text-slate-700 border-slate-300">
                    <optgroup label="Respuestas de Texto">
                        <option value="text">Texto Corto (Una línea)</option>
                        <option value="textarea">Texto Largo (Párrafo)</option>
                        <option value="email">Correo Electrónico</option>
                    </optgroup>
                    <optgroup label="Números y Fechas">
                        <option value="number">Número (Cantidades, precios)</option>
                        <option value="date">Fecha (Calendario)</option>
                    </optgroup>
                    <optgroup label="Opciones (Estáticas)">
                        <option value="checkbox">Casilla de Verificación (Sí/No)</option>
                        <option value="select">Lista Desplegable (Escribir opciones)</option>
                    </optgroup>
                    <optgroup label="Relaciones con otras Tablas (Dinámicas)">
                        <option value="relation_select" class="font-bold text-indigo-600">🔗 Relación (Menú Desplegable)</option>
                        <option value="relation_table" class="font-bold text-indigo-600">🪟 Relación (Tabla con Buscador Modal)</option>
                    </optgroup>
                    <optgroup label="Archivos">
                        <option value="img">Subir Imagen / Foto</option>
                        <option value="file">Subir Documento (PDF, Excel, etc)</option>
                    </optgroup>
                </select>
            </div>

            <div class="bg-indigo-50 p-4 rounded-xl border border-indigo-100 flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-indigo-800">¿Es un campo obligatorio?</h4>
                    <p class="text-[10px] text-indigo-600">El usuario no podrá guardar si este campo está vacío.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="swal-col-required" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>

            <div id="config-select" class="hidden p-4 bg-amber-50 rounded-xl border border-amber-200">
                <label class="block text-xs font-bold text-amber-800 uppercase tracking-wider mb-1">Escribe las opciones separadas por coma</label>
                <input type="text" id="swal-select-options" placeholder="Ej: Nuevo, En Proceso, Finalizado" class="border-amber-300">
            </div>

            <div id="config-relation" class="hidden p-4 bg-indigo-50 rounded-xl border border-indigo-200 space-y-3">
                <h4 class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider mb-2"><i class="fas fa-link"></i> Conectar con otra tabla</h4>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Extraer datos de:</label>
                        <select id="swal-rel-table" class="border-indigo-200"></select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Mostrar campo (Ej: nombre):</label>
                        <input type="text" id="swal-rel-display" placeholder="Ej: nombre" value="nombre" class="border-indigo-200">
                    </div>
                </div>
            </div>
        </div>
    </template>

    <script>
        const API = '../app/DynamicController.php'; 
        const urlParams = new URLSearchParams(window.location.search);
        const currentDB = urlParams.get('db');
        
        let currentTableName = '';
        let allTablesData = [];

        $(document).ready(() => {
            if (!currentDB) {
                Swal.fire({icon: 'error', title: 'Error', text: 'Falta el parámetro ?db=nombre_bd en la URL'});
            } else {
                document.getElementById('db-indicator').textContent = `BD: ${currentDB}`;
                loadTables();
            }
        });

        async function loadTables() {
            try {
                const res = await fetch(API, {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'get_tables', db: currentDB })
                });
                
                const json = await res.json();
                const list = document.getElementById('tables-list');
                list.innerHTML = '';

                if (json.success && json.tables && json.tables.length > 0) {
                    allTablesData = json.tables; 
                    
                    json.tables.forEach(table => {
                        const isSelected = table.name === currentTableName ? 'bg-indigo-50 text-indigo-700 font-bold border-l-4 border-indigo-600' : 'text-slate-600 hover:bg-slate-50 border-l-4 border-transparent';
                        
                        list.innerHTML += `
                            <button onclick="selectTable('${table.name}')" class="w-full text-left px-4 py-3 rounded-r-xl transition-all flex items-center justify-between group ${isSelected} mb-1">
                                <span class="truncate text-sm flex items-center gap-2">
                                    <i class="far fa-file-alt text-slate-400 group-hover:text-indigo-500 ${table.name === currentTableName ? 'text-indigo-600' : ''}"></i> 
                                    ${table.name.replace(/_/g, ' ').capitalize()}
                                </span>
                                <span class="text-[10px] font-bold bg-slate-100 text-slate-400 px-2 py-1 rounded-full">${table.columns.length}</span>
                            </button>
                        `;
                    });
                } else {
                    list.innerHTML = `<div class="text-center p-4 bg-slate-50 rounded-lg border border-slate-200 text-slate-500 text-xs">Aún no tienes formularios</div>`;
                }
            } catch (e) { console.error(e); }
        }

        String.prototype.capitalize = function() {
            return this.charAt(0).toUpperCase() + this.slice(1);
        }

        // 2. PARSEADOR AVANZADO (AHORA DETECTA OBLIGATORIO Y TABLEBOX)
        function parseAdvancedColumnData(colName) {
            let originalName = colName;
            let isReq = false;

            // Extraer si es obligatorio al final de la cadena
            if (colName.endsWith('__req')) {
                isReq = true;
                colName = colName.slice(0, -5); // Le quitamos el '__req'
            }

            let result = { dbName: originalName, label: colName, type: 'text', icon: 'fa-font', desc: 'Texto corto', isSystem: false, colorClass: 'type-text', required: isReq };
            
            const typeConfig = {
                'textarea': { icon: 'fa-align-left', desc: 'Párrafo largo', color: 'type-text' },
                'number': { icon: 'fa-hashtag', desc: 'Número', color: 'type-number' },
                'date': { icon: 'fa-calendar-day', desc: 'Fecha', color: 'type-date' },
                'email': { icon: 'fa-envelope', desc: 'Email', color: 'type-text' },
                'select': { icon: 'fa-caret-square-down', desc: 'Desplegable', color: 'type-select' },
                'relation_select': { icon: 'fa-link', desc: 'Relación (Menú Desplegable)', color: 'type-relation' },
                'relation_table': { icon: 'fa-table-list', desc: 'Relación (Modal con Buscador)', color: 'type-relation' },
                'checkbox': { icon: 'fa-check-square', desc: 'Casilla Sí/No', color: 'type-checkbox' },
                'img': { icon: 'fa-image', desc: 'Subida de Imagen', color: 'type-text' },
                'file': { icon: 'fa-file-pdf', desc: 'Documento / Archivo', color: 'type-text' }
            };

            if (colName === 'id' || colName === 'created_at' || colName === 'updated_at' || colName === 'created_by') {
                result.isSystem = true; result.label = colName; result.type = 'sistema';
                return result;
            }

            if (colName.includes('__')) {
                const parts = colName.split('__');
                result.label = parts[0].replace(/_/g, ' ').capitalize();
                result.type = parts[1];
                
                if(typeConfig[parts[1]]) {
                    result.icon = typeConfig[parts[1]].icon;
                    result.desc = typeConfig[parts[1]].desc;
                    result.colorClass = typeConfig[parts[1]].color;
                }

                if (result.type === 'select' && parts[2]) {
                    let opts = decodeURIComponent(parts[2]).replace(/,/g, ', ');
                    result.configHtml = `<div class="mt-2 text-xs bg-amber-50 text-amber-700 px-3 py-2 rounded-lg border border-amber-100"><b>Opciones:</b> ${opts}</div>`;
                } 
                else if (result.type.startsWith('relation') && parts.length >= 4) {
                    let uiType = result.type === 'relation_table' ? 'Tabla Modal' : 'Desplegable';
                    result.configHtml = `<div class="mt-2 text-xs bg-indigo-50 text-indigo-700 px-3 py-2 rounded-lg border border-indigo-100 flex items-center gap-2"><i class="fas fa-database"></i> Tabla conectada: <b>${parts[2]}</b> (Muestra: ${parts[3]}) - UI: ${uiType}</div>`;
                }
            } else {
                result.label = colName.replace(/_/g, ' ').capitalize();
            }
            return result;
        }

        // 3. Pintar Formulario
        function selectTable(tableName) {
            currentTableName = tableName;
            loadTables(); 

            document.getElementById('empty-state').classList.add('hidden');
            document.getElementById('schema-container').classList.remove('hidden');
            
            document.getElementById('form-display-title').textContent = tableName.replace(/_/g, ' ');
            document.getElementById('form-db-name').textContent = tableName;

            const tableData = allTablesData.find(t => t.name === tableName);
            const dynList = document.getElementById('dynamic-fields-list');
            const sysList = document.getElementById('system-fields-list');
            
            dynList.innerHTML = '';
            sysList.innerHTML = '';

            if(!tableData) return;

            tableData.columns.forEach(col => {
                const parsed = parseAdvancedColumnData(col.name);
                
                if (parsed.isSystem) {
                    sysList.innerHTML += `
                        <div class="bg-slate-100/50 border border-slate-200 rounded-lg p-3 flex items-center gap-3">
                            <i class="fas fa-lock text-slate-400"></i>
                            <span class="text-xs font-mono text-slate-500">${col.name}</span>
                        </div>`;
                } else {
                    const reqBadge = parsed.required 
                        ? `<span class="text-red-500 font-bold ml-1 text-lg leading-none" title="Obligatorio">*</span> <span class="bg-red-50 text-red-600 text-[10px] px-2 py-0.5 rounded-md font-bold uppercase tracking-wider ml-2">Obligatorio</span>` 
                        : `<span class="bg-slate-100 text-slate-400 text-[10px] px-2 py-0.5 rounded-md font-bold uppercase tracking-wider ml-2">Opcional</span>`;

                    dynList.innerHTML += `
                        <div class="field-card bg-white rounded-xl shadow-sm border border-slate-200 p-5 ${parsed.colorClass} relative group">
                            <button onclick="deleteColumn('${tableName}', '${col.name}')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center" title="Eliminar Campo">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 flex-shrink-0 mt-1">
                                    <i class="fas ${parsed.icon}"></i>
                                </div>
                                <div class="flex-1 w-full overflow-hidden">
                                    <div class="flex items-center flex-wrap">
                                        <h3 class="text-base font-bold text-slate-800">${parsed.label}</h3>
                                        ${reqBadge}
                                    </div>
                                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wider mb-2 mt-1 truncate">${parsed.desc} <span class="lowercase text-[10px] font-mono bg-slate-100 px-1 rounded ml-1 text-slate-400">bd: ${col.name}</span></p>
                                    
                                    <div class="mt-3 pointer-events-none opacity-60">
                                        ${renderFakeInput(parsed.type)}
                                    </div>
                                    
                                    ${parsed.configHtml ? parsed.configHtml : ''}
                                </div>
                            </div>
                        </div>`;
                }
            });
        }

        function renderFakeInput(type) {
            if (type === 'textarea') return `<div class="h-16 w-full border-b-2 border-dashed border-slate-300 bg-slate-50/50 rounded-t-md"></div>`;
            if (type.startsWith('relation_table')) return `<div class="h-10 w-full border border-slate-300 rounded-lg flex items-center justify-between px-3 bg-slate-50/50"><span class="text-slate-400 text-sm"><i class="fas fa-search mr-2"></i> Haz clic para buscar registro...</span></div>`;
            if (type.startsWith('relation') || type === 'select') return `<div class="h-10 w-full border border-slate-300 rounded-lg flex items-center justify-between px-3 bg-slate-50/50"><span class="text-slate-400 text-sm">Selecciona una opción...</span><i class="fas fa-chevron-down text-slate-300"></i></div>`;
            if (type === 'checkbox') return `<div class="flex items-center gap-2"><div class="w-5 h-5 border-2 border-slate-300 rounded"></div> <span class="text-sm text-slate-500">Opción a marcar</span></div>`;
            if (type === 'file' || type === 'img') return `<div class="h-12 w-full border-2 border-dashed border-slate-300 rounded-lg flex items-center justify-center bg-slate-50/50"><span class="text-slate-400 text-sm"><i class="fas fa-upload mr-2"></i> Subir archivo</span></div>`;
            return `<div class="h-8 w-full border-b-2 border-dashed border-slate-300 bg-slate-50/50 rounded-t-md"></div>`;
        }

        window.toggleRelationConfig = function() {
            const type = document.getElementById('swal-col-type').value;
            const relConfig = document.getElementById('config-relation');
            const selConfig = document.getElementById('config-select');
            
            relConfig.classList.add('hidden'); selConfig.classList.add('hidden');

            if (type.startsWith('relation')) {
                relConfig.classList.remove('hidden');
                document.getElementById('swal-rel-table').innerHTML = allTablesData.map(t => `<option value="${t.name}">${t.name.capitalize()}</option>`).join('');
            } else if (type === 'select') {
                selConfig.classList.remove('hidden');
            }
        };

        // 4. Agregar Campo (Construye el nombre con __req y tablebox)
        async function openAddColumnModal() {
            const template = document.getElementById('add-field-template').innerHTML;

            const { value: formValues } = await Swal.fire({
                title: 'Nuevo Campo',
                html: template,
                width: '550px',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: 'Guardar Campo',
                cancelButtonText: '<span class="text-slate-600">Cancelar</span>',
                customClass: { confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' },
                didOpen: () => window.toggleRelationConfig(),
                preConfirm: () => {
                    const rawLabel = document.getElementById('swal-col-name').value.trim();
                    if (!rawLabel) { Swal.showValidationMessage('Escribe una etiqueta o nombre para la pregunta'); return false; }
                    
                    const nameDb = rawLabel.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^a-z0-9]/g, '_').replace(/_+/g, '_');
                    const type = document.getElementById('swal-col-type').value;
                    const isRequired = document.getElementById('swal-col-required').checked;

                    let finalColName = `${nameDb}__${type}`;

                    if (type.startsWith('relation')) {
                        const relTable = document.getElementById('swal-rel-table').value;
                        const relDisplay = document.getElementById('swal-rel-display').value.trim() || 'id';
                        
                        // Guardamos relation_select o relation_table directo en el nombre
                        finalColName += `__${relTable}__${relDisplay}`;
                    } 
                    else if (type === 'select') {
                        const options = document.getElementById('swal-select-options').value.trim();
                        if(!options) { Swal.showValidationMessage('Escribe las opciones'); return false; }
                        finalColName += `__${encodeURIComponent(options)}`;
                    }

                    // Magia de Obligatorio
                    if (isRequired) {
                        finalColName += '__req';
                    }

                    return finalColName;
                }
            });

            if (formValues) {
                const res = await fetch(API, {
                    method: 'POST', headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ action: 'add_column', db: currentDB, table_name: currentTableName, column_name: formValues, column_type: 'LONGTEXT' })
                });
                const json = await res.json();
                if (json.success) {
                    Swal.fire({icon: 'success', title: 'Campo Agregado', timer: 1000, showConfirmButton: false, toast: true, position: 'top-end'});
                    await loadTables(); 
                    selectTable(currentTableName); 
                } else {
                    Swal.fire('Error', json.error, 'error');
                }
            }
        }

        // 5. Crear Formulario
        async function createNewTable() {
            const { value: tableName } = await Swal.fire({
                title: 'Nuevo Formulario', input: 'text',
                inputLabel: 'Nombre del formulario (ej. Registro Clientes)',
                confirmButtonColor: '#4f46e5', showCancelButton: true,
                inputValidator: (value) => { if (!value) return 'Escribe un nombre'; }
            });

            if (tableName) {
                const dbName = tableName.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^a-z0-9]/g, '_').replace(/_+/g, '_');
                const fields = [
                    { name: 'created_at__datetime-local' }, { name: 'updated_at__datetime-local' }, { name: 'created_by__number' }
                ];
                const res = await fetch(API, {
                    method: 'POST', headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ action: 'create_table', db: currentDB, table_name: dbName, fields: fields })
                });
                const json = await res.json();
                if (json.success) {
                    Swal.fire({icon: 'success', title: 'Creado', timer: 1000, showConfirmButton: false, toast: true, position: 'top-end'});
                    await loadTables(); selectTable(dbName);
                }
            }
        }

        // 6. Eliminar Columna
        function deleteColumn(tableName, columnName) {
            Swal.fire({
                title: '¿Eliminar pregunta?', text: 'Se borrará de la base de datos.',
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', confirmButtonText: 'Eliminar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const res = await fetch(API, {
                        method: 'POST', headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ action: 'drop_column', db: currentDB, table_name: tableName, column_name: columnName })
                    });
                    const json = await res.json();
                    if(json.success) { await loadTables(); selectTable(currentTableName); }
                }
            });
        }
    </script>
</body>
</html>