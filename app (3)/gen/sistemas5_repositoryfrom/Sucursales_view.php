<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Sucursales</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --ink: #0f172a; --ink-2: #334155; --ink-3: #64748b;
            --surface: #ffffff; --surface-2: #f8fafc; --surface-3: #f1f5f9;
            --border: #e2e8f0;
            --accent: #4f46e5; --accent-dark: #3730a3; --accent-light: #eef2ff;
            --radius-lg: 16px; --radius: 10px;
        }
        body { background-color: var(--surface-2); font-family: 'DM Sans', sans-serif; color: var(--ink); font-size: 14.5px; }
        
        /* HEADER PRINCIPAL */
        .page-header { background: var(--ink); padding: 1.5rem; color: white; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1.5rem; }
        .ph-title { font-weight: 700; margin: 0; font-size: 1.4rem; }
        .ph-subtitle { color: rgba(255,255,255,0.6); font-size: 0.85rem; margin: 0; }
        .ph-icon { background: rgba(255,255,255,0.1); padding: 12px; border-radius: 12px; font-size: 1.5rem; }

        /* CARDS */
        .card { border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); overflow: hidden; background: var(--surface); }
        .card-header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1.25rem 1.5rem; }
        
        /* BOTONES */
        .btn-primary { background-color: var(--accent); border-color: var(--accent); font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; }
        .btn-primary:hover { background-color: var(--accent-dark); border-color: var(--accent-dark); }
        .dt-buttons .btn { border-radius: 8px; font-size: 0.85rem; font-weight: 600; margin-right: 5px; border: 1px solid var(--border); background: var(--surface); color: var(--ink-2); }
        .dt-buttons .btn:hover { background: var(--surface-3); }
        .btn-excel { color: #059669 !important; border-color: #059669 !important; background: #d1fae5 !important; }
        .btn-excel:hover { background: #059669 !important; color: white !important; }

        /* MODALES */
        .modal-content { border-radius: var(--radius-lg); border: none; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        .modal-header { background: var(--ink); color: white; padding: 1.25rem 1.5rem; border-bottom: none; border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
        .modal-header .btn-close { filter: invert(1); }
        .modal-title { font-weight: 700; font-size: 1.1rem; }
        .modal-footer { background: var(--surface-2); border-top: 1px solid var(--border); border-radius: 0 0 var(--radius-lg) var(--radius-lg); padding: 1rem 1.5rem; }

        /* FORMULARIOS */
        .form-label { font-size: 0.78rem; font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid var(--border); padding: 0.6rem 1rem; font-size: 0.9rem; background-color: var(--surface); transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.15); }
        .input-group-text { background-color: var(--surface-3); border-color: var(--border); }
        
        /* INPUT GROUP BUTTONS (Selectores) */
        .input-group .btn { border-radius: 0 8px 8px 0; z-index: 0; }
        .input-group .btn:first-of-type { border-radius: 0; }
        .btn-search-ig { background-color: var(--surface-3); border: 1px solid var(--border); color: var(--ink-2); }
        .btn-search-ig:hover { background-color: var(--border); }
        .btn-add-ig { background-color: var(--green-light); border: 1px solid var(--green); color: var(--green); }
        .btn-add-ig:hover { background-color: var(--green); color: white; }

        /* ACORDEÓN */
        .accordion-item { border: 1px solid var(--border); border-radius: var(--radius) !important; overflow: hidden; margin-bottom: 1rem; }
        .accordion-button { background-color: var(--surface-2); font-weight: 700; color: var(--ink); padding: 1rem 1.25rem; }
        .accordion-button:not(.collapsed) { background-color: var(--accent-light); color: var(--accent-dark); box-shadow: inset 0 -1px 0 rgba(0,0,0,0.05); }
        .accordion-body { padding: 1.5rem; background: var(--surface); }

        /* TABLA DATATABLES */
        table.dataTable { width: 100% !important; margin-top: 1rem !important; border-collapse: collapse !important; }
        table.dataTable thead th { background: var(--surface-3); color: var(--ink-3); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; padding: 12px 15px; border-bottom: 1px solid var(--border); }
        table.dataTable tbody td { padding: 12px 15px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        table.dataTable tbody tr:hover { background-color: var(--surface-2); }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="ph-icon"><i class="fas fa-store-alt"></i></div>
                <div>
                    <h3 class="ph-title">Sucursales</h3>
                    <p class="ph-subtitle">Gestión de puntos de venta y ubicaciones físicas.</p>
                </div>
            </div>
            <button class="btn btn-primary shadow-sm" onclick="openModal()">
                <i class="fas fa-plus me-2"></i> Nueva Sucursal
            </button>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body p-4">
            <table id="table" class="table table-hover w-100 nowrap"></table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mTitle">
                    <i class="fas fa-edit me-2"></i> Formulario de Sucursal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4" style="background: var(--surface-2);">
                <div class="accordion" id="formAccordion">
                    <div class="accordion-item border-0 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBasic" aria-expanded="true">
                                <i class="fas fa-info-circle me-2"></i> Datos de la Sucursal
                            </button>
                        </h2>
                        <div id="collapseBasic" class="accordion-collapse collapse show" data-bs-parent="#formAccordion">
                            <div class="accordion-body">
                                <form id="form" class="row g-3" onsubmit="return false;">
                                    
                                    <input type='hidden' id='id' name='id'>

                                    <div class='col-md-4'>
                                        <label class='form-label'>Código Interno</label>
                                        <input type='text' class='form-control' id='codigo_interno' name='codigo_interno' placeholder="Ej: SUC-01">
                                    </div>
                                    <div class='col-md-8'>
                                        <label class='form-label'>Nombre de la Sucursal</label>
                                        <input type='text' class='form-control' id='nombre' name='nombre' placeholder="Ej: Sede Principal">
                                    </div>

                                    <div class='col-md-6'>
                                        <label class='form-label'>Empresa <small class="text-danger">*</small></label>
                                        <div class='input-group'>
                                            <input type='hidden' id='empresa_id' name='empresa_id'>
                                            <input type='text' class='form-control bg-light' id='text_empresa_id' readonly placeholder='Seleccione empresa...'>
                                            <button class='btn btn-search-ig' type='button' onclick="openSelector('empresas', 'empresa_id', 'EmpresasController.php')" title="Buscar">
                                                <i class='fas fa-search'></i>
                                            </button>
                                            <button class='btn btn-add-ig' type='button' onclick="openQuickCreate('empresas', 'empresa_id', 'EmpresasController.php')" title="Crear nueva">
                                                <i class='fas fa-plus'></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class='col-md-6'>
                                        <label class='form-label'>Municipio <small class="text-danger">*</small></label>
                                        <div class='input-group'>
                                            <input type='hidden' id='municipio_id' name='municipio_id'>
                                            <input type='text' class='form-control bg-light' id='text_municipio_id' readonly placeholder='Seleccione municipio...'>
                                            <button class='btn btn-search-ig' type='button' onclick="openSelector('municipios', 'municipio_id', 'MunicipiosController.php')" title="Buscar">
                                                <i class='fas fa-search'></i>
                                            </button>
                                            <button class='btn btn-add-ig' type='button' onclick="openQuickCreate('municipios', 'municipio_id', 'MunicipiosController.php')" title="Crear nuevo">
                                                <i class='fas fa-plus'></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class='col-md-12'>
                                        <label class='form-label'>Dirección Física</label>
                                        <input type='text' class='form-control' id='direccion' name='direccion' placeholder="Av. Principal #123">
                                    </div>

                                    <div class='col-md-8'>
                                        <label class='form-label'>Responsable / Encargado</label>
                                        <input type='text' class='form-control' id='responsable' name='responsable' placeholder="Nombre del administrador">
                                    </div>

                                    <div class='col-md-4'>
                                        <label class='form-label'>Estado</label>
                                        <select class='form-select' id='estado' name='estado'>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer d-flex justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="autoClose" checked>
                    <label class="form-check-label text-muted" for="autoClose" style="font-size: 0.85rem;">
                        Cerrar modal al guardar
                    </label>
                </div>
                <div>
                    <button type="button" class="btn btn-light border me-2" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary px-4" onclick="save()">
                        <i class="fas fa-save me-2"></i> Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelector" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 800px;">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h6 class="modal-title m-0"><i class="fas fa-search me-2"></i> Búsqueda de Registro</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="p-3 bg-light border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="selectorSearch" class="form-control" placeholder="Escriba para filtrar...">
                        <button class="btn btn-outline-secondary" onclick="refreshSelector()" title="Actualizar datos">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                <div style="height: 350px; overflow-y: auto; padding: 0 1rem;">
                    <table id="tableSelector" class="table table-hover w-100"></table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQuickCreate" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="qcTitle">Nuevo Registro Rápido</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height: 600px; background: var(--surface-2);">
                <iframe id="qcFrame" style="width:100%; height:100%; border:none;"></iframe>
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
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'SucursalesController.php';
    let table, modal, selectorModal, tableSelector, qcModal;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');
        qcModal = new bootstrap.Modal('#modalQuickCreate');

        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-2"></i>Excel', className: 'btn btn-excel' },
                { extend: 'print', text: '<i class="fas fa-print me-2"></i>Imprimir', className: 'btn' }
            ],
            ajax: { 
                url: API, type: 'POST', 
                data: d => { d.action = 'list'; return JSON.stringify(d); }, 
                contentType: "application/json; charset=utf-8", 
                dataSrc: j => j.success ? j.data : [] 
            },
            columns: [
                { data: 'id', title: 'ID', width: '50px', className: 'fw-bold text-muted' },
                { data: 'codigo_interno', title: 'Código', width: '100px' },
                { data: 'nombre', title: 'Sucursal', className: 'fw-bold' },
                { data: 'empresa_id', title: 'ID Empresa' },
                { data: 'municipio_id', title: 'ID Mpio' },
                { data: 'direccion', title: 'Dirección' },
                { data: 'responsable', title: 'Responsable' },
                { 
                    data: 'estado', title: 'Estado', className: 'text-center',
                    render: d => d == 1 ? '<span class="badge bg-success rounded-pill px-3">Activo</span>' : '<span class="badge bg-secondary rounded-pill px-3">Inactivo</span>'
                },
                { 
                    data: null, title: 'Acciones', className: 'text-end', orderable: false, width: '100px', 
                    render: row => { 
                        const json = encodeURIComponent(JSON.stringify(row)); 
                        return `
                        <div class='btn-group shadow-sm'>
                            <button class='btn btn-sm btn-light border text-primary' onclick="editItem('${json}')" title="Editar"><i class='fas fa-pen'></i></button>
                            <button class='btn btn-sm btn-light border text-danger' onclick="deleteItem('${row.id}')" title="Eliminar"><i class='fas fa-trash'></i></button>
                        </div>`; 
                    } 
                }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
    });

    // ─── FUNCIONES CRUD BÁSICAS ───
    function openModal() { reset(); $('#mTitle').html('<i class="fas fa-plus-circle me-2 text-accent"></i> Nueva Sucursal'); modal.show(); }
    function editItem(str) { const row = JSON.parse(decodeURIComponent(str)); fill(row); $('#mTitle').html('<i class="fas fa-edit me-2 text-accent"></i> Editar Sucursal'); modal.show(); }
    
    function reset() { 
        $('#form')[0].reset(); $('#id').val(''); 
        $('input[type="hidden"]').val('');
        // Limpiar los textos de los selectores
        $('#text_empresa_id').val('');
        $('#text_municipio_id').val('');
        $('#estado').val('1'); // Por defecto activo
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) { $(el).val(row[k]); } 
            // Rellenar visualmente los campos de búsqueda
            if(document.getElementById('text_'+k) && row[k]) {
                $('#text_'+k).val("ID Seleccionado: " + row[k]); 
            }
        }); 
    }
    
    async function save() { 
        if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }  
        
        // Validación extra de llaves foráneas
        if(!$('#empresa_id').val() || !$('#municipio_id').val()) {
            Swal.fire('Atención', 'Debe seleccionar una Empresa y un Municipio.', 'warning');
            return;
        }

        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 
        
        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado exitosamente', timer:1500, showConfirmButton:false}); 
                if($('#autoClose').is(':checked')) modal.hide(); 
                table.ajax.reload(null, false); 
                if(!data.id) reset(); // Si no se cierra, limpia para crear otro
            } else {
                Swal.fire('Error', json.error, 'error'); 
            }
        } catch(e) { console.error(e); Swal.fire('Error', 'Fallo de conexión al servidor', 'error'); } 
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar sucursal?', text:'Esta acción no se puede deshacer.', icon:'warning', showCancelButton:true, confirmButtonText:'Sí, eliminar', confirmButtonColor: '#dc2626' })
        .then(async r => { 
            if(r.isConfirmed) { 
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                table.ajax.reload(null, false); 
            } 
        }); 
    }

    // ─── LÓGICA DE QUICK CREATE E IFRAME ───
    function openQuickCreate(targetTable, fieldId, ctrl) {
        $('#qcFrame').attr('src', 'about:blank');
        const url = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + '_view.php';
        $('#qcTitle').html(`<i class="fas fa-magic me-2 text-accent"></i> Crear nuevo en ${targetTable.toUpperCase()}`);
        $('#qcFrame').attr('src', url);
        qcModal.show();
    }

    window.addEventListener('message', function(event) {
        if (event.data.type === 'quickCreateSuccess') {
            const { id, text, fieldId } = event.data;
            qcModal.hide();
            // Llenar los campos en el modal principal
            $('#' + fieldId).val(id);
            $('#text_' + fieldId).val(text);
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Registro enlazado correctamente', showConfirmButton: false, timer: 3000 });
        }
    });

    // ─── LÓGICA DEL SELECTOR MODAL ───
    let currentInputId = '';
    function openSelector(table, inputId, ctrl) {
        currentInputId = inputId;
        if (tableSelector) tableSelector.destroy();

        $.ajax({
            url: ctrl, type: 'POST', data: {action: 'search_modal'}, dataType: 'json',
            success: function(res) {
                if (!res.success || !res.data || res.data.length === 0) {
                    Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No hay registros disponibles.' });
                    return;
                }

                const firstRow = res.data[0];
                const allKeys = Object.keys(firstRow);
                
                // Priorizar qué columnas mostrar
                const priorityOrder = ['id', 'nombre', 'razon_social', 'descripcion', 'codigo', 'nit'];
                let selectedKeys = [];
                priorityOrder.forEach(p => { if(allKeys.includes(p)) selectedKeys.push(p); });
                selectedKeys = [...selectedKeys, ...allKeys.filter(k => !selectedKeys.includes(k))].slice(0, 4);

                const columns = selectedKeys.map(key => ({ data: key, title: key.toUpperCase().replace(/_/g, ' ') }));
                
                columns.push({ 
                    data: null, title: 'Acción', orderable: false, className: 'text-center',
                    render: function(data, type, row) {
                        const id = row.id || row[selectedKeys[0]];
                        // Intentar buscar un nombre descriptivo
                        const text = row.nombre || row.razon_social || row.descripcion || `ID: ${id}`;
                        const safeText = String(text).replace(/'/g, "\'");
                        return `<button class="btn btn-sm btn-primary" onclick="selectRow('${currentInputId}', '${id}', '${safeText}')"><i class="fas fa-check"></i></button>`;
                    }
                });

                tableSelector = $('#tableSelector').DataTable({
                    data: res.data, columns: columns, pageLength: 5, lengthChange: false, responsive: true,
                    language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" },
                    dom: 'rtp'
                });
                
                // Vincular barra de búsqueda manual
                $('#selectorSearch').on('keyup', function () {
                    tableSelector.search(this.value).draw();
                });

                selectorModal.show();
            }
        });
    }

    function selectRow(inputId, id, text) { 
        $('#' + inputId).val(id); 
        $('#text_' + inputId).val(text); 
        selectorModal.hide(); 
    }
</script>
</body>
</html>