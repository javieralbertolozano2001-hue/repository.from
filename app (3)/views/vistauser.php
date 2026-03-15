<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Moderno - DataSpace</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#4f46e5', secondary: '#f8fafc' }
                }
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        /* --- DataTables Custom Styling --- */
        .dataTables_wrapper { padding: 1rem 0; width: 100%; }
        .dataTables_wrapper .dataTables_filter { margin-bottom: 1.5rem; float: right; }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.5rem 1rem; margin-left: 0.5rem;
            outline: none; transition: all 0.2s; font-size: 0.875rem; color: #334155; background: white;
        }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        .dataTables_wrapper .dataTables_length { margin-bottom: 1.5rem; float: left; color: #64748b; font-size: 0.875rem; }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.25rem 2rem 0.25rem 0.75rem; outline: none; background-color: white; margin: 0 0.5rem;
        }
        table.dataTable { border-collapse: separate !important; border-spacing: 0; width: 100% !important; margin: 0 !important; }
        table.dataTable thead th {
            background-color: #f8fafc; color: #475569; font-weight: 600; text-transform: uppercase;
            font-size: 0.75rem; letter-spacing: 0.05em; padding: 1rem; border-bottom: 2px solid #e2e8f0; position: sticky; top: 0; z-index: 10;
        }
        table.dataTable tbody td {
            padding: 1rem; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 0.875rem;
            vertical-align: middle; white-space: nowrap; max-width: 250px; overflow: hidden; text-overflow: ellipsis;
        }
        table.dataTable tbody tr:hover { background-color: #f1f5f9; }
        table.dataTable.no-footer { border-bottom: 1px solid #e2e8f0; }

        .dataTables_wrapper .dataTables_paginate { margin-top: 1.5rem; display: flex; gap: 0.25rem; float: right; }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem !important; border: 1px solid #e2e8f0 !important; border-radius: 0.375rem;
            background: white !important; color: #64748b !important; font-size: 0.875rem; margin: 0 !important; cursor: pointer;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) { background: #f8fafc !important; color: #4f46e5 !important; border-color: #cbd5e1 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #4f46e5 !important; color: white !important; border-color: #4f46e5 !important; font-weight: 600; }
        .dataTables_info { margin-top: 1.5rem; color: #64748b !important; font-size: 0.875rem; float: left; }

        .table-scroll-container::-webkit-scrollbar { width: 6px; height: 6px; }
        .table-scroll-container::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .table-scroll-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        
        /* --- ESTILOS TIPO GOOGLE FORMS --- */
        .g-input {
            width: 100%; background: transparent; border: none; border-bottom: 1px solid #cbd5e1; 
            padding: 0.5rem 0; font-size: 0.95rem; color: #1e293b; transition: all 0.3s ease; border-radius: 0; outline: none !important; box-shadow: none !important;
        }
        .g-input:focus { border-bottom: 2px solid #4f46e5; padding-bottom: calc(0.5rem - 1px); }
        
        .g-select2 + .select2-container--default .select2-selection--single {
            background: transparent; border: none; border-bottom: 1px solid #cbd5e1; border-radius: 0; height: 38px; outline: none !important; box-shadow: none !important;
        }
        .g-select2 + .select2-container--default.select2-container--focus .select2-selection--single { border-bottom: 2px solid #4f46e5; }
        .g-select2 + .select2-container--default .select2-selection--single .select2-selection__rendered { padding-left: 0; color: #1e293b; font-size: 0.95rem; }
        
        .g-card {
            background: white; border-radius: 0.75rem; padding: 1.5rem 2rem; margin-bottom: 1rem;
            border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; overflow: hidden; transition: box-shadow 0.2s;
        }
        .g-card:focus-within { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .g-card-indicator { position: absolute; left: 0; top: 0; bottom: 0; width: 0px; background-color: #4f46e5; transition: width 0.2s; }
        .g-card:focus-within .g-card-indicator { width: 6px; }

        .req-asterisk { color: #ef4444; font-weight: bold; margin-left: 4px; }
        
        /* Animación para cuando el micrófono está escuchando */
        .mic-listening { animation: pulse-red 1.5s infinite; color: #ef4444 !important; }
        @keyframes pulse-red {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans h-screen flex overflow-hidden">

    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-20 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="w-72 bg-white border-r border-slate-200 flex flex-col h-full shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-30 fixed lg:relative transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-indigo-600 text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-database text-xl"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight">DataSpace</h1>
                    <p class="text-[11px] text-indigo-200 font-medium uppercase tracking-wider">Portal de Registros</p>
                </div>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden text-white/70 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="p-4 flex-1 overflow-y-auto">
            <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3 px-3">Tus Formularios</h3>
            <div id="tables-list" class="space-y-1">
                <div class="flex items-center justify-center p-4 text-slate-400 animate-pulse">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Cargando...
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full w-full overflow-hidden relative">
        <header class="bg-white/90 backdrop-blur-md px-6 py-4 flex justify-between items-center z-10 sticky top-0 border-b border-slate-200 shadow-sm">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-800 tracking-tight" id="current-table-title">Bienvenido</h2>
                    <p class="text-sm text-slate-500 font-medium hidden sm:block" id="db-indicator">Selecciona una tabla para comenzar a gestionar.</p>
                </div>
            </div>
            <button id="btn-new-record" onclick="openFormModal()" class="hidden bg-indigo-600 hover:bg-indigo-700 text-white px-4 md:px-5 py-2 md:py-2.5 rounded-lg md:rounded-xl shadow-sm hover:shadow shadow-indigo-200 font-medium transition-all flex items-center gap-2 text-sm md:text-base">
                <i class="fas fa-plus"></i> <span class="hidden sm:inline">Nuevo Registro</span>
            </button>
        </header>

        <div class="p-4 md:p-8 flex-1 overflow-y-auto">
            <div id="empty-state" class="flex flex-col items-center justify-center h-full text-center max-w-md mx-auto">
                <div class="w-32 h-32 bg-indigo-50 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-project-diagram text-5xl text-indigo-300"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-700 mb-2">Ningún formulario seleccionado</h3>
                <p class="text-slate-500">Explora el panel izquierdo y selecciona un elemento para ver, editar o crear nuevos registros.</p>
            </div>

            <div id="table-container" class="hidden bg-white p-1 rounded-2xl shadow-sm border border-slate-200 flex flex-col h-full max-h-[calc(100vh-120px)]">
                <div class="table-scroll-container overflow-auto flex-1 p-4">
                    <table id="records-table" class="w-full"></table>
                </div>
            </div>
        </div>
    </main>

    <div id="form-modal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-300 p-2 md:p-6 overflow-y-auto">
        <div class="bg-[#f0f4f8] w-full max-w-3xl rounded-2xl shadow-2xl flex flex-col my-auto transform scale-95 transition-transform duration-300 overflow-hidden" id="modal-content" style="max-height: 95vh;">
            
            <div class="h-3 w-full bg-indigo-500 flex-shrink-0"></div>
            
            <div class="px-6 py-4 flex justify-between items-center bg-white border-b border-slate-200 flex-shrink-0">
                <h3 class="text-xl font-black text-slate-800" id="modal-title">Nuevo Registro</h3>
                <button type="button" onclick="closeFormModal()" class="w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>
            
            <form id="dynamic-form" class="flex flex-col flex-1 overflow-hidden" onsubmit="saveRecord(event)">
                <input type="hidden" id="record-id" name="id" value="">

                <div class="p-4 md:p-8 overflow-y-auto flex-1 bg-[#f0f4f8]">
                    <div class="bg-white rounded-xl p-8 mb-6 border border-slate-200 shadow-sm border-t-8 border-t-indigo-500">
                        <h2 class="text-3xl font-bold text-slate-800" id="form-header-title">Completar Datos</h2>
                        <p class="text-slate-500 mt-2">Por favor, rellena los campos a continuación para guardar la información.</p>
                        <p class="text-xs text-slate-400 mt-4 border-t border-slate-100 pt-3"><span class="text-red-500 font-bold">*</span> Indica que el campo es obligatorio.</p>
                    </div>

                    <div id="form-fields" class="flex flex-col space-y-4">
                        </div>
                </div>
                
                <div class="px-6 py-4 border-t border-slate-200 bg-white flex justify-between items-center flex-shrink-0">
                    <button type="button" onclick="closeFormModal()" class="px-5 py-2 font-medium text-slate-500 hover:text-slate-800 transition-colors">Cancelar</button>
                    <button type="submit" id="btn-submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-lg font-medium shadow-md transition-all flex items-center gap-2">
                        <span id="btn-save-text">Enviar respuestas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API = '../app/DynamicController.php'; 
        const urlParams = new URLSearchParams(window.location.search);
        const currentDB = urlParams.get('db');
        
        let currentTableName = '';
        let currentTableSchema = [];
        let dataTableInstance = null;

        String.prototype.capitalize = function() {
            return this.charAt(0).toUpperCase() + this.slice(1);
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        }

        $(document).ready(() => {
            if (!currentDB) {
                Swal.fire({icon: 'error', title: 'Falta parámetro BD', text: '?db=mi_basededatos requerido en la URL'});
            } else {
                loadSidebar();
            }
        });

        async function loadSidebar() {
            try {
                const res = await fetch(API, { 
                    method: 'POST', headers: { 'Content-Type': 'application/json' }, 
                    body: JSON.stringify({ action: 'get_tables', db: currentDB }) 
                });
                const json = await res.json();
                const list = document.getElementById('tables-list');
                list.innerHTML = '';

                if (json.success && json.tables && json.tables.length > 0) {
                    json.tables.forEach(table => {
                        const schemaB64 = btoa(unescape(encodeURIComponent(JSON.stringify(table.columns))));
                        const displayName = table.name.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()); 
                        
                        list.innerHTML += `
                            <button onclick="openTable('${table.name}', '${schemaB64}', this)" class="table-link w-full text-left px-3 py-3 mb-1 rounded-lg text-slate-600 hover:bg-indigo-50 hover:text-indigo-700 font-medium transition-all flex items-center group text-sm">
                                <i class="fas fa-table w-6 text-center text-slate-400 group-hover:text-indigo-500 transition-colors"></i>
                                <span class="truncate">${displayName}</span>
                            </button>
                        `;
                    });
                }
            } catch (e) { console.error(e); }
        }

        function parseAdvancedColumnData(colName) {
            let originalName = colName;
            let isReq = false;

            if (colName.endsWith('__req')) {
                isReq = true;
                colName = colName.slice(0, -5); 
            }

            let result = { dbName: originalName, label: colName, type: 'text', options: [], relTable: '', relDisplay: '', required: isReq };
            
            if (colName.includes('__')) {
                const parts = colName.split('__');
                result.label = parts[0].replace(/_/g, ' ');
                result.label = result.label.charAt(0).toUpperCase() + result.label.slice(1);
                result.type = parts[1];

                if (result.type === 'select' && parts[2]) {
                    result.options = decodeURIComponent(parts[2]).split(',');
                } else if (result.type.startsWith('relation') && parts.length >= 4) {
                    result.relTable = parts[2];
                    result.relDisplay = parts[3];
                }
            } else {
                result.label = colName.replace(/_/g, ' ');
                result.label = result.label.charAt(0).toUpperCase() + result.label.slice(1);
            }
            return result;
        }

        async function openTable(tableName, schemaB64, element) {
            $('.table-link').removeClass('bg-indigo-50 text-indigo-700 font-bold').addClass('text-slate-600');
            $(element).addClass('bg-indigo-50 text-indigo-700 font-bold').removeClass('text-slate-600');
            if(window.innerWidth < 1024) toggleSidebar();

            currentTableName = tableName;
            currentTableSchema = JSON.parse(decodeURIComponent(escape(atob(schemaB64))));
            
            const displayName = tableName.replace(/_/g, ' ').toUpperCase();
            document.getElementById('current-table-title').textContent = displayName;
            document.getElementById('form-header-title').textContent = "Registro: " + displayName; 
            document.getElementById('empty-state').classList.add('hidden');
            document.getElementById('table-container').classList.remove('hidden');
            document.getElementById('btn-new-record').classList.remove('hidden');

            await loadData();
        }

        async function loadData() {
            if(dataTableInstance) $('#records-table').DataTable().clear().draw();
            else document.getElementById('records-table').innerHTML = '<tbody><tr><td class="text-center py-8 text-slate-500"><i class="fas fa-spinner fa-spin mr-2"></i> Cargando...</td></tr></tbody>';

            try {
                const res = await fetch(API, { 
                    method: 'POST', headers: { 'Content-Type': 'application/json' }, 
                    body: JSON.stringify({ action: 'get_records', db: currentDB, table_name: currentTableName }) 
                });
                const json = await res.json();
                if (json.success) renderDataTable(json.data || []);
            } catch (e) { console.error(e); }
        }

        function renderDataTable(dataRows) {
            if (dataTableInstance) dataTableInstance.destroy();
            const tableEl = document.getElementById('records-table');
            let theadHtml = '<tr>';
            let dtColumns = [];

            currentTableSchema.forEach(col => {
                if(col.name === 'created_at' || col.name === 'updated_at' || col.name === 'created_by') return; 
                const parsed = parseAdvancedColumnData(col.name);
                theadHtml += `<th class="text-left">${parsed.label}</th>`;
                
                dtColumns.push({ 
                    data: col.name, 
                    defaultContent: '<span class="text-slate-300 italic">-</span>',
                    render: function(data, type, row) {
                        if(type === 'display') {
                            if(parsed.type === 'checkbox') return (data == 1 || data == '1') ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-bold">SI</span>' : '<span class="px-2 py-1 bg-slate-100 text-slate-500 rounded text-xs font-bold">NO</span>';
                            if (parsed.type === 'img' && data && data.startsWith('data:image')) return `<img src="${data}" class="h-10 w-10 object-cover rounded-md border border-slate-200 shadow-sm cursor-pointer hover:scale-110 transition-transform" onclick="Swal.fire({imageUrl: '${data}', imageAlt: 'Preview', showConfirmButton: false, width: 'auto'})">`;
                            if (parsed.type === 'file' && data && data.startsWith('data:')) return `<a href="${data}" download="archivo_${row.id}" class="text-indigo-600 hover:underline font-medium text-xs"><i class="fas fa-download mr-1"></i> Descargar</a>`;
                            if(typeof data === 'string' && data.length > 40) return `<span title="${data}">${data.substring(0,37)}...</span>`;
                        }
                        return data;
                    }
                });
            });

            theadHtml += `<th class="text-right w-20 sticky right-0 bg-f8fafc">Acciones</th></tr>`;
            dtColumns.push({
                data: null, orderable: false, className: 'text-right sticky right-0 bg-white z-10 border-l border-slate-100',
                render: function(data, type, row) {
                    const rowClone = {...row};
                    const rowB64 = btoa(unescape(encodeURIComponent(JSON.stringify(rowClone))));
                    return `
                        <div class="flex justify-end items-center gap-1.5">
                            <button onclick="editRecord('${rowB64}')" class="w-8 h-8 rounded-md bg-indigo-50 text-indigo-600 hover:bg-indigo-500 hover:text-white transition-colors"><i class="fas fa-pen text-[11px]"></i></button>
                            <button onclick="deleteRecord(${row.id})" class="w-8 h-8 rounded-md bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors"><i class="fas fa-trash text-[11px]"></i></button>
                        </div>`;
                }
            });

            tableEl.innerHTML = `<thead>${theadHtml}</thead><tbody class="text-slate-600"></tbody>`;

            dataTableInstance = $('#records-table').DataTable({
                data: dataRows, columns: dtColumns, pageLength: 10, scrollX: true, autoWidth: false, destroy: true,
                order: [[0, "desc"]], language: { url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json", search: "", searchPlaceholder: "Buscar..." },
                dom: '<"flex flex-col sm:flex-row justify-between items-center"<"sm:mb-0"l><"w-full sm:w-auto"f>>rt<"flex flex-col sm:flex-row justify-between items-center"<"text-xs"i><"mt-2 sm:mt-0"p>>'
            });
        }

        // =======================================================
        // MAGIA DE LECTURA POR VOZ (TEXT TO SPEECH)
        // =======================================================
        function speakText(text, btnElement) {
            if (!('speechSynthesis' in window)) {
                Swal.fire('Info', 'Tu navegador no soporta lectura por voz.', 'info');
                return;
            }
            
            // Cancelar cualquier audio que se esté reproduciendo actualmente
            window.speechSynthesis.cancel(); 
            
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = 'es-ES'; // Idioma Español
            utterance.rate = 1.0;     // Velocidad normal
            
            const icon = btnElement.querySelector('i');
            icon.classList.remove('text-slate-300');
            icon.classList.add('text-indigo-600', 'animate-pulse');
            
            utterance.onend = () => {
                icon.classList.remove('text-indigo-600', 'animate-pulse');
                icon.classList.add('text-slate-300');
            };
            
            window.speechSynthesis.speak(utterance);
        }

        // =======================================================
        // MAGIA DE DICTADO (SPEECH TO TEXT)
        // =======================================================
        function startDictation(inputId, btnElement) {
            if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
                Swal.fire('Navegador no compatible', 'Tu navegador no soporta el dictado por voz. Usa Chrome o Edge.', 'info');
                return;
            }

            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();

            recognition.lang = 'es-ES'; 
            recognition.interimResults = false;
            recognition.maxAlternatives = 1;

            recognition.onstart = function() {
                btnElement.classList.add('mic-listening');
            };

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                const input = document.getElementById(inputId);
                
                if(input.tagName === 'TEXTAREA') {
                    input.value = input.value + (input.value ? ' ' : '') + transcript;
                } else {
                    input.value = transcript;
                }
            };

            recognition.onerror = function() {
                btnElement.classList.remove('mic-listening');
            };

            recognition.onend = function() {
                btnElement.classList.remove('mic-listening');
            };

            recognition.start();
        }

        // =======================================================
        // CONSTRUCTOR DINÁMICO DEL FORMULARIO
        // =======================================================
        function buildFormFields() {
            const container = document.getElementById('form-fields');
            container.innerHTML = '';
            
            currentTableSchema.forEach(col => {
                if (col.name === 'id' || col.name === 'created_at' || col.name === 'updated_at' || col.name === 'created_by') return;
                
                const parsed = parseAdvancedColumnData(col.name);
                let inputHtml = '';
                
                let reqAttr = parsed.required ? 'required' : '';
                let reqStar = parsed.required ? '<span class="req-asterisk">*</span>' : '';
                
                if(parsed.type === 'textarea') {
                    inputHtml = `
                        <div class="relative">
                            <textarea name="${parsed.dbName}" id="input-${parsed.dbName}" rows="2" class="g-input resize-y pr-8" placeholder="Tu respuesta (puedes dictar)" ${reqAttr}></textarea>
                            <button type="button" onclick="startDictation('input-${parsed.dbName}', this)" class="absolute right-2 top-2 text-slate-400 hover:text-indigo-600 transition-colors focus:outline-none" title="Dictar respuesta">
                                <i class="fas fa-microphone"></i>
                            </button>
                        </div>
                    `;
                } 
                else if (parsed.type === 'select') {
                    let optionsHtml = '<option value="" disabled selected>Elige una opción</option>';
                    parsed.options.forEach(opt => { optionsHtml += `<option value="${opt.trim()}">${opt.trim()}</option>`; });
                    inputHtml = `<select name="${parsed.dbName}" id="input-${parsed.dbName}" class="g-input" ${reqAttr}>${optionsHtml}</select>`;
                }
                else if (parsed.type === 'relation_select') {
                    inputHtml = `<select name="${parsed.dbName}" id="input-${parsed.dbName}" class="g-input g-select2 select2-relation" data-table="${parsed.relTable}" data-display="${parsed.relDisplay}" style="width: 100%" ${reqAttr}><option value="">Cargando opciones...</option></select>`;
                }
                else if (parsed.type === 'relation_table') {
                    inputHtml = `
                        <div class="flex gap-2 items-end mt-2">
                            <input type="hidden" name="${parsed.dbName}" id="hidden-${parsed.dbName}">
                            <input type="text" id="display-${parsed.dbName}" class="g-input cursor-pointer text-slate-500 flex-1" placeholder="Haz clic en Buscar ->" readonly onclick="openTableBox('${parsed.relTable}', '${parsed.relDisplay}', 'hidden-${parsed.dbName}', 'display-${parsed.dbName}')">
                            <button type="button" onclick="openTableBox('${parsed.relTable}', '${parsed.relDisplay}', 'hidden-${parsed.dbName}', 'display-${parsed.dbName}')" class="bg-indigo-50 border border-indigo-200 text-indigo-700 px-4 py-2 rounded font-medium hover:bg-indigo-100 transition flex items-center gap-2 shadow-sm flex-shrink-0 mb-1">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    `;
                }
                else if (parsed.type === 'checkbox') {
                    inputHtml = `
                        <label class="flex items-center gap-3 cursor-pointer mt-2 p-3 border border-slate-100 rounded-lg hover:bg-slate-50 transition-colors w-max">
                            <input type="checkbox" name="${parsed.dbName}" id="input-${parsed.dbName}" value="1" class="w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer" ${reqAttr}>
                            <span class="text-sm font-medium text-slate-700">Sí, confirmo esta opción</span>
                        </label>`;
                }
                else if (parsed.type === 'img' || parsed.type === 'file') {
                    let accept = parsed.type === 'img' ? 'image/*' : '*/*';
                    inputHtml = `
                        <input type="file" accept="${accept}" class="g-input text-sm" onchange="encodeFileAsBase64(this, '${parsed.dbName}')" ${reqAttr}>
                        <input type="hidden" name="${parsed.dbName}" id="input-${parsed.dbName}">
                        <div id="preview-container-${parsed.dbName}" class="mt-2 text-xs text-slate-500 font-medium"></div>
                    `;
                }
                else if (parsed.type === 'number' || col.type.includes('int') || col.type.includes('decimal')) {
                     inputHtml = `<input type="number" step="any" name="${parsed.dbName}" id="input-${parsed.dbName}" class="g-input" placeholder="Tu respuesta" ${reqAttr}>`;
                }
                else if (parsed.type === 'date' || col.type === 'date') {
                     inputHtml = `<input type="date" name="${parsed.dbName}" id="input-${parsed.dbName}" class="g-input text-slate-500" ${reqAttr}>`;
                }
                else {
                    inputHtml = `
                        <div class="relative flex items-center">
                            <input type="${parsed.type}" name="${parsed.dbName}" id="input-${parsed.dbName}" class="g-input pr-8" placeholder="Tu respuesta" ${reqAttr}>
                            <button type="button" onclick="startDictation('input-${parsed.dbName}', this)" class="absolute right-2 text-slate-400 hover:text-indigo-600 transition-colors focus:outline-none" title="Dictar respuesta">
                                <i class="fas fa-microphone"></i>
                            </button>
                        </div>
                    `;
                }

                container.innerHTML += `
                    <div class="g-card group">
                        <div class="g-card-indicator"></div>
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-base font-semibold text-slate-800">${parsed.label} ${reqStar}</label>
                            <button type="button" onclick="speakText('Por favor responde: ${parsed.label}', this)" class="text-slate-300 hover:text-indigo-500 focus:outline-none transition-colors" title="Escuchar pregunta en voz alta">
                                <i class="fas fa-volume-up text-sm"></i>
                            </button>
                        </div>
                        ${inputHtml}
                    </div>
                `;
            });
        }

        async function fetchRelationsForForm() {
            const selects = document.querySelectorAll('.select2-relation');
            for(let select of selects) {
                if ($(select).hasClass('select2-hidden-accessible')) { $(select).select2('destroy'); }

                const targetTable = select.getAttribute('data-table');
                const displayField = select.getAttribute('data-display');
                
                try {
                    const res = await fetch(API, { 
                        method: 'POST', headers:{'Content-Type':'application/json'}, 
                        body: JSON.stringify({action:'get_records', db:currentDB, table_name: targetTable})
                    });
                    const json = await res.json();
                    
                    let html = '<option value="">Elige una opción...</option>';
                    if(json.success && json.data) {
                        json.data.forEach(row => {
                            let actualDisplayKey = Object.keys(row).find(k => k.startsWith(displayField + '__') || k === displayField);
                            let displayVal = actualDisplayKey ? row[actualDisplayKey] : row.id;
                            html += `<option value="${row.id}">${displayVal}</option>`;
                        });
                    }
                    select.innerHTML = html;
                    $(select).select2({ dropdownParent: $('#form-modal') });
                } catch(e){ console.error(e); }
            }
        }

        function showModalAnimation() {
            const modal = document.getElementById('form-modal');
            const content = document.getElementById('modal-content');
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
            });
        }

        function closeFormModal() {
            const modal = document.getElementById('form-modal');
            const content = document.getElementById('modal-content');
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        async function openFormModal() {
            document.getElementById('dynamic-form').reset();
            document.getElementById('record-id').value = '';
            document.getElementById('modal-title').textContent = 'Nuevo Registro';
            document.getElementById('btn-save-text').textContent = 'Enviar respuestas';
            
            buildFormFields();
            await fetchRelationsForForm();
            showModalAnimation();
        }

        async function editRecord(rowB64) {
            const rowData = JSON.parse(decodeURIComponent(escape(atob(rowB64))));
            
            document.getElementById('dynamic-form').reset();
            document.getElementById('record-id').value = rowData.id;
            document.getElementById('modal-title').textContent = `Editando Respuesta #${rowData.id}`;
            document.getElementById('btn-save-text').textContent = 'Guardar cambios';
            
            buildFormFields();
            await fetchRelationsForForm(); 

            Object.keys(rowData).forEach(key => {
                const input = document.getElementById(`input-${key}`);
                const hiddenInput = document.getElementById(`hidden-${key}`);
                
                if (rowData[key] !== null) {
                    if (hiddenInput) {
                        hiddenInput.value = rowData[key];
                        document.getElementById(`display-${key}`).value = `ID Asignado: ${rowData[key]} (Clic para cambiar)`;
                        document.getElementById(`display-${key}`).classList.add('text-indigo-700', 'font-bold', 'bg-indigo-50');
                    }
                    else if (input) {
                        if(input.type === 'checkbox') {
                            input.checked = (rowData[key] == 1 || rowData[key] === '1');
                        } else if(input.type === 'hidden') {
                            input.value = rowData[key];
                            const previewContainer = document.getElementById(`preview-container-${key}`);
                            if (previewContainer && rowData[key].startsWith('data:image')) {
                                previewContainer.innerHTML = `<img src="${rowData[key]}" class="h-20 w-auto rounded-md shadow-sm border border-slate-200 mt-2">`;
                            } else if (previewContainer && rowData[key].startsWith('data:')) {
                                previewContainer.innerHTML = `<i class="fas fa-file-alt text-indigo-500"></i> Archivo actual cargado.`;
                            }
                        } else if(input.type === 'date' && rowData[key].includes(' ')) {
                            input.value = rowData[key].split(' ')[0];
                        } else {
                            input.value = rowData[key];
                            if($(input).hasClass('select2-relation')) $(input).trigger('change');
                        }
                    }
                }
            });

            showModalAnimation();
        }

        async function saveRecord(e) {
            e.preventDefault();
            const btnSubmit = document.getElementById('btn-submit');
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span id="btn-save-text">Procesando...</span>';
            btnSubmit.disabled = true;

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            const recordId = data.id; 
            delete data.id;

            let hasValidationError = false;

            currentTableSchema.forEach(col => {
                const parsed = parseAdvancedColumnData(col.name);
                
                if (parsed.type === 'checkbox' && data[col.name] === undefined) data[col.name] = '0';
                if (data[col.name] === '' || data[col.name] === null || data[col.name] === undefined) delete data[col.name];

                if (parsed.required && (data[col.name] === undefined || data[col.name] === '')) {
                    Swal.fire('Información Incompleta', `La pregunta "${parsed.label}" es obligatoria.`, 'warning');
                    hasValidationError = true;
                }
            });

            if (hasValidationError) {
                btnSubmit.innerHTML = '<span id="btn-save-text">Enviar respuestas</span>';
                btnSubmit.disabled = false;
                return;
            }

            const isUpdating = recordId !== '';
            const payload = { action: isUpdating ? 'update_record' : 'insert_record', db: currentDB, table_name: currentTableName, data: data };
            if (isUpdating) payload.id = recordId;

            try {
                const res = await fetch(API, { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload) });
                const json = await res.json();

                if (json.success) {
                    Swal.fire({ icon: 'success', title: 'Guardado', timer: 1500, showConfirmButton: false, position: 'top-end', toast: true });
                    closeFormModal();
                    loadData();
                } else { 
                    Swal.fire('Error en Base de Datos', json.error, 'error'); 
                }
            } catch (error) { 
                Swal.fire('Error', 'Error de red al intentar guardar', 'error');
            } finally {
                btnSubmit.innerHTML = '<span id="btn-save-text">Enviar respuestas</span>';
                btnSubmit.disabled = false;
            }
        }

        function deleteRecord(id) {
            Swal.fire({
                title: '¿Eliminar respuesta?', icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#ef4444', confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const res = await fetch(API, { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'delete_record', db: currentDB, table_name: currentTableName, id: id }) });
                    const json = await res.json();
                    if (json.success) {
                        Swal.fire({ icon: 'success', title: 'Eliminado', timer: 1500, showConfirmButton: false, position: 'top-end', toast: true });
                        loadData();
                    } else {
                        Swal.fire('Error', json.error, 'error');
                    }
                }
            });
        }
    </script>
</body>
</html>