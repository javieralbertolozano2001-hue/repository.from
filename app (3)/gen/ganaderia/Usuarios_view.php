<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Usuarios</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #4f46e5; --secondary-bg: #f3f4f6; }
        body { background-color: var(--secondary-bg); font-family: 'Inter', sans-serif; color: #374151; }
        .card { border: none; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header { background: white; border-bottom: 1px solid #e5e7eb; padding: 1.5rem; }
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before { background-color: var(--primary-color); border: none; box-shadow: none; }
        .dt-buttons .btn { border-radius: 8px; font-size: 0.85rem; font-weight: 500; margin-right: 5px; }
        .btn-excel { background-color: #10b981 !important; border-color: #10b981 !important; color: white !important; }
        .btn-excel:hover { background-color: #059669 !important; }
        .modal-content { border-radius: 16px; border: none; }
        .modal-header { background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; padding: 1.5rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }
        .select2-container { width: 100% !important; }
        .select2-container--bootstrap-5 .select2-selection { border-radius: 8px; min-height: 42px; border: 1px solid #d1d5db; }
    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i class="fas fa-users fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">Usuarios</h4><small class="text-muted">Gestión de registros</small></div>
            </div>
            <button class="btn btn-primary shadow-sm" onclick="openModal()"><i class="fas fa-plus me-2"></i> Nuevo Registro</button>
        </div>
        <div class="card-body"><table id="table" class="table table-hover w-100 nowrap"></table></div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="mTitle">
                    <i class="fas fa-edit me-2"></i> Formulario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-0">
                <div class="accordion" id="formAccordion">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBasic" aria-expanded="true">
                                <i class="fas fa-user-circle me-2"></i>
                                Información Básica
                            </button>
                        </h2>
                        <div id="collapseBasic" class="accordion-collapse collapse show" data-bs-parent="#formAccordion">
                            <div class="accordion-body p-4">
                                <form id="form" class="row g-3" onsubmit="return false;">
                                    <input type='hidden' id='id' name='id'>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Nombre</label>
                                        <input type='text' class='form-control' id='nombre' name='nombre' required>
                                    </div>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Numero documento</label>
                                        <input type='text' class='form-control' id='numero_documento' name='numero_documento' required>
                                    </div>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Rol</label>
                                        <select class='form-select' id='rol' name='rol' required>
                                            <option value="">Seleccione un rol...</option>
                                            <option value="usuario">Usuario</option>
                                            <option value="admin">Administrador</option>
                                        </select>
                                    </div>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Passwords</label>
                                        <input type='password' class='form-control' id='passwords' name='passwords' placeholder='Dejar vacío para no cambiar'>
                                    </div>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Estados</label>
                                        <select class='form-select' id='estados' name='estados' required>
                                            <option value="Activo">Activo</option>
                                            <option value="Inactivo">Inactivo</option>
                                        </select>
                                    </div>
                                    
                                    <div class='col-md-6 mb-3'>
                                        <label class='form-label fw-bold'>Firma</label>
                                        <div class='border rounded p-2 text-center bg-light'>
                                            <canvas id='cnv_firma' width='300' height='100' class='bg-white border mb-1 w-100' style="border-radius: 8px;"></canvas>
                                            <button type='button' class='btn btn-xs btn-link text-danger w-100' onclick='window.pad_firma.clear()'>Limpiar</button>
                                            <input type='hidden' id='firma' name='firma'>
                                        </div>
                                    </div>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer bg-light border-top">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="autoClose">
                        <label class="form-check-label small" for="autoClose">
                            Cerrar después de guardar
                        </label>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" onclick="save()">
                            <i class="fas fa-save me-1"></i> Guardar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelector" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 95vw; width: auto; min-width: 300px;">
        <div class="modal-content shadow-lg" style="max-height: 90vh;">
            <div class="modal-header bg-dark text-white py-2 d-flex align-items-center">
                <h6 class="modal-title m-0 flex-grow-1">Seleccionar</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="sticky-top bg-white z-1 border-bottom">
                    <div class="p-3">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="flex-grow-1">
                                <input type="text" id="selectorSearch" class="form-control form-control-sm" placeholder="Buscar...">
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshSelector()" title="Actualizar">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div style="height: 400px; overflow-y: auto;">
                    <table id="tableSelector" class="table table-hover table-sm w-100"></table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div><small class="text-muted" id="selectorInfo"></small></div>
                    <div><button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQuickCreate" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold" id="qcTitle">Nuevo Registro Rápido</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height: 500px;">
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    const API = 'UsuariosController.php'; // ASEGÚRATE DE QUE ESTO APUNTE A TU CONTROLADOR PHP REAL
    let table, modal, selectorModal, tableSelector;
    
    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');
        $('.select2-auto, .select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 7, lengthMenu: [7, 10, 25, 50],
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-2"></i>Excel', className: 'btn btn-excel' },
                { extend: 'print', text: '<i class="fas fa-print me-2"></i>Imprimir', className: 'btn btn-light border' },
                { extend: 'copy', text: '<i class="far fa-copy"></i>', className: 'btn btn-light border', titleAttr: 'Copiar' }
            ],
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json; charset=utf-8", dataSrc: j => j.success ? j.data : [] },
            columns: [
                // MARKER_COLUMNS_START
{ data: 'id', title: 'ID', width: '30px' },
{ data: 'nombre', title: 'Nombre', defaultContent: '' },
{ data: 'numero_documento', title: 'Numero documento', defaultContent: '' },
{ data: 'rol', title: 'Rol', defaultContent: '' },
{ data: 'passwords', title: 'Passwords', render: () => '******' },
{ data: 'firma', title: 'Firma', render: d => d ? '<i class="fas fa-pen-nib text-success"></i>' : '-' },
{ data: 'estados', title: 'Estados', defaultContent: '' },
{ data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px', render: row => { const json = encodeURIComponent(JSON.stringify(row)); return `<div class='btn-group'><button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'> </i></button><button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button></div>`; } }
// MARKER_COLUMNS_END
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
        
        window.pad_firma = new SignaturePad(document.getElementById('cnv_firma'));
    });

    let qcModal;
    $(document).ready(() => { qcModal = new bootstrap.Modal('#modalQuickCreate'); });

    function openQuickCreate(targetTable, fieldId, ctrl) {
        $('#qcFrame').attr('src', 'about:blank');
        const url = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + '_view.php';
        $('#qcTitle').text('Crear nuevo registro en ' + targetTable);
        $('#qcFrame').attr('src', url);
        qcModal.show();
    }

    window.addEventListener('message', function(event) {
        if (event.data.type === 'quickCreateSuccess') {
            const { id, text, fieldId } = event.data;
            qcModal.hide();
            const newOption = new Option(text, id, true, true);
            $('#' + fieldId).append(newOption).trigger('change');
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Registro agregado correctamente', showConfirmButton: false, timer: 3000 });
        }
    });

    function openSelector(table, inputId, ctrl) {
        if (tableSelector) tableSelector.destroy();
        function formatColumnName(key) {
            if (!key) return '';
            return key.replace(/_/g, ' ').replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase()).trim();
        }
        $.ajax({
            url: ctrl, type: 'POST', data: {action: 'search_modal'}, dataType: 'json',
            success: function(response) {
                if (!response.success || !response.data || !Array.isArray(response.data)) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los datos. Respuesta inválida del servidor.', confirmButtonText: 'Aceptar' });
                    return;
                }
                if (response.data.length === 0) {
                    Swal.fire({ icon: 'info', title: 'Sin datos', text: 'No se encontraron registros para mostrar.', confirmButtonText: 'Aceptar' });
                    return;
                }
                const firstRow = response.data[0];
                if (typeof firstRow !== 'object' || firstRow === null) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Los datos no tienen la estructura correcta.', confirmButtonText: 'Aceptar' });
                    return;
                }
                const allKeys = Object.keys(firstRow);
                if (allKeys.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'Datos incompletos', text: 'Los registros no tienen propiedades para mostrar.', confirmButtonText: 'Aceptar' });
                    return;
                }
                function selectMostRelevantKeys(keys) {
                    const priorityOrder = [ 'id', 'ID', 'codigo', 'cod', 'text', 'nombre', 'name', 'descripcion', 'description', 'titulo', 'title', 'valor', 'value' ];
                    let selected = [];
                    for (const priority of priorityOrder) { if (keys.includes(priority)) selected.push(priority); }
                    const remainingKeys = keys.filter(k => !selected.includes(k));
                    selected = [...selected, ...remainingKeys.slice(0, 5 - selected.length)];
                    if (selected.length === 0) selected = keys.slice(0, 5);
                    return selected;
                }
                const selectedKeys = selectMostRelevantKeys(allKeys);
                const columns = selectedKeys.map(key => {
                    const columnDef = { data: key, title: formatColumnName(key), defaultContent: '', className: 'text-truncate' };
                    if (key === 'id' || key.toLowerCase().includes('id')) { columnDef.width = '80px'; columnDef.className = 'fw-bold'; }
                    if (key === 'text' || key.toLowerCase().includes('nombre') || key.toLowerCase().includes('name')) { columnDef.width = '200px'; }
                    return columnDef;
                });
                columns.push({ 
                    data: null, title: 'Acción', className: 'text-center', width: '100px', orderable: false,
                    render: function(rowData, type, row, meta) {
                        try {
                            let rowId = ''; const idKeys = ['id', 'codigo', 'cod', 'ID', 'Id'];
                            for (const key of idKeys) { if (rowData[key]) { rowId = rowData[key]; break; } }
                            if (!rowId && selectedKeys.length > 0) rowId = rowData[selectedKeys[0]] || '';
                            let displayText = ''; const textKeys = selectedKeys.filter(k => !['id', 'ID', 'codigo', 'cod'].includes(k)).slice(0, 2);
                            const displayParts = [];
                            textKeys.forEach(key => { if (rowData[key] !== undefined && rowData[key] !== null && rowData[key] !== '') displayParts.push(String(rowData[key])); });
                            displayText = displayParts.join(' - ') || 'Sin descripción';
                            const safeText = displayText.replace(/'/g, "\'");
                            return `<button class="btn btn-sm btn-success" onclick="selectRow('${inputId}', '${rowId}', '${safeText}')"><i class="fas fa-check"></i> Seleccionar</button>`;
                        } catch (error) { return '<span class="text-muted">Error</span>'; }
                    }
                });
                try {
                    tableSelector = $('#tableSelector').DataTable({
                        data: response.data, columns: columns, pageLength: 10, lengthChange: true, responsive: true, autoWidth: false,
                        language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" },
                        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                        // AGREGAR ESTE BLOQUE PARA DIBUJAR LOS FILTROS
            initComplete: function () {
                this.api().columns().every(function () {
                    let column = this;
                    let title = column.header().textContent.trim();
                    
                    // Columnas donde NO queremos filtro
                    if (['ID', 'Passwords', 'Firma', 'ACCIONES'].includes(title)) return;

                    let filterHtml = '';
                    
                    // Filtros de Selección para Rol y Estados
                    if (title === 'Rol') {
                        filterHtml = `
                            <select class="form-select form-select-sm mt-1">
                                <option value="">Todos</option>
                                <option value="admin">Administrador</option>
                                <option value="usuario">Usuario</option>
                            </select>`;
                    } else if (title === 'Estados') {
                        filterHtml = `
                            <select class="form-select form-select-sm mt-1">
                                <option value="">Todos</option>
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>`;
                    } else {
                        // Filtros de texto para Nombre y Documento
                        filterHtml = `<input type="text" class="form-control form-control-sm mt-1" placeholder="Filtrar ${title}" />`;
                    }

                    // Inyectar el input/select dentro del TH
                    let inputNode = $(filterHtml)
                        .appendTo($(column.header()))
                        .on('keyup change clear', function () {
                            if (column.search() !== this.value) {
                                column.search(this.value).draw();
                            }
                        })
                        .on('click', function(e) {
                            e.stopPropagation(); // Evita que se ordene la tabla al hacer clic en el input
                        });
                });
            }
            // FIN DEL BLOQUE DE FILTROS
        });
                    selectorModal.show();
                } catch (error) { Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo mostrar la tabla.', confirmButtonText: 'Aceptar' }); }
            },
            error: function() { Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los datos. Intente nuevamente.', confirmButtonText: 'Aceptar' }); }
        });
    }

    function selectRow(inputId, id, text) { $('#' + inputId).val(id); $('#text_' + inputId).val(text); selectorModal.hide(); }
    async function loadOptions(ctrl, id) { const res = await fetch(ctrl, { method:'POST', body: JSON.stringify({action:'options'}) }); const json = await res.json(); let html = '<option value="">Seleccione...</option>'; if(json.data) json.data.forEach(o => html += `<option value="${o.id}">${o.text}</option>`); $('#'+id).html(html).trigger('change'); }
    
    function openModal() { 
        reset(); 
        $('#mTitle').html('<i class="fas fa-user-plus me-2"></i> Nuevo Registro'); 
        $('#estados').val('Activo'); // Valor por defecto
        modal.show(); 
    }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-user-edit me-2"></i> Editar Registro'); 
        $('#passwords').prop('required', false); // No es obligatoria al editar
        
        // Manejar la firma si existe
        if(row.firma && row.firma !== '') {
            try {
                window.pad_firma.fromDataURL(row.firma);
            } catch(e) { console.error("Error cargando firma"); }
        }
        
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('.select2-auto, .select2-simple').val('').trigger('change'); 
        $('input[type="hidden"]').val(''); 
        if(window.pad_firma) window.pad_firma.clear(); 
        $('#passwords').prop('required', true); 
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) { 
                if(el.type === 'checkbox') el.checked = (row[k] == 1); 
                else if(k !== 'passwords') $(el).val(row[k]).trigger('change'); // Evitar sobreescribir input de contraseña
            } 
            if(document.getElementById('text_'+k)) $('#text_'+k).val("ID: " + row[k]); 
        }); 
    }
    
    async function save() { 
        if(!document.getElementById('form').checkValidity()) { 
            document.getElementById('form').reportValidity(); 
            return; 
        } 
        
        if(window.pad_firma && !window.pad_firma.isEmpty()) {
            $('#firma').val(window.pad_firma.toDataURL());
        }
        
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 
        
        // Si al editar dejan la contraseña vacía, la eliminamos para que el PHP no la sobreescriba en blanco
        if(data.action === 'update' && data.passwords === '') {
            delete data.passwords;
        }
        
        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data), headers:{'Content-Type': 'application/json'} }); 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado', timer:1500, showConfirmButton:false}); 
                if($('#autoClose').is(':checked')) modal.hide(); 
                table.ajax.reload(); 
            } else { 
                Swal.fire('Error', json.error, 'error'); 
            } 
        } catch(e) { 
            console.error(e); Swal.fire('Error', 'Error de red', 'error'); 
        } 
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true, confirmButtonColor: '#d33' }).then(async r => { 
            if(r.isConfirmed) { 
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}), headers:{'Content-Type': 'application/json'} }); 
                table.ajax.reload(); 
            } 
        }); 
    }
</script>
</body>
</html>