           
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Empresas</title>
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
                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i class="fas fa-layer-group fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">Empresas</h4><small class="text-muted">Gestión de registros</small></div>
            </div>
            <button class="btn btn-primary shadow-sm" onclick="openModal()"><i class="fas fa-plus me-2"></i> Nuevo Registro</button>
        </div>
        <div class="card-body"><table id="table" class="table table-hover w-100 nowrap"></table></div>
    </div>
</div>
<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="mTitle">
                    <i class="fas fa-edit me-2"></i> Formulario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-0">
                <!-- Acordeón para organizar campos -->
                <div class="accordion" id="formAccordion">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-light text-dark" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#collapseBasic" 
                                    aria-expanded="true">
                                <i class="fas fa-user-circle me-2"></i>
                                Información Básica
                            </button>
                        </h2>
                        <div id="collapseBasic" class="accordion-collapse collapse show" 
                             data-bs-parent="#formAccordion">
                            <div class="accordion-body p-4">
                                <form id="form" class="row g-3" onsubmit="return false;">
                                    <!-- MARKER_FORM_START -->
<input type='hidden' id='id' name='id'>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Tipo identificacion id </label>

                    <div class='input-group'>
        <input type='hidden' id='tipo_identificacion_id' name='tipo_identificacion_id' >
        <input type='text' class='form-control bg-white' id='text_tipo_identificacion_id' readonly placeholder='Buscar...'>
        <button class='btn btn-primary' type='button' onclick="openSelector('tipos_identificacion', 'tipo_identificacion_id', 'Tipos_identificacionController.php')">
            <i class='fas fa-search'></i>
        </button>
        <button class='btn btn-success' type='button' onclick="openQuickCreate('tipos_identificacion', 'tipo_identificacion_id', 'Tipos_identificacionController.php')">
            <i class='fas fa-plus'></i>
        </button>
    </div></div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Nit </label>
    <input type='text' class='form-control' id='nit' name='nit' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Dv </label>
    <input type='text' class='form-control' id='dv' name='dv' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Razon social </label>
    <input type='text' class='form-control' id='razon_social' name='razon_social' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Nombre comercial </label>
    <input type='text' class='form-control' id='nombre_comercial' name='nombre_comercial' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Municipio id </label>

                    <div class='input-group'>
        <input type='hidden' id='municipio_id' name='municipio_id' >
        <input type='text' class='form-control bg-white' id='text_municipio_id' readonly placeholder='Buscar...'>
        <button class='btn btn-primary' type='button' onclick="openSelector('municipios', 'municipio_id', 'MunicipiosController.php')">
            <i class='fas fa-search'></i>
        </button>
        <button class='btn btn-success' type='button' onclick="openQuickCreate('municipios', 'municipio_id', 'MunicipiosController.php')">
            <i class='fas fa-plus'></i>
        </button>
    </div></div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Direccion </label>
    <input type='text' class='form-control' id='direccion' name='direccion' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Telefono </label>
    <input type='text' class='form-control' id='telefono' name='telefono' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Email </label>
    <input type='text' class='form-control' id='email' name='email' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Logo url </label>
    <input type='text' class='form-control' id='logo_url' name='logo_url' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Dian software id </label>
    <input type='text' class='form-control' id='dian_software_id' name='dian_software_id' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Dian pin </label>
    <input type='text' class='form-control' id='dian_pin' name='dian_pin' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Dian test set id </label>
    <input type='number' class='form-control' id='dian_test_set_id' name='dian_test_set_id' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Certificado ruta </label>
    <input type='text' class='form-control' id='certificado_ruta' name='certificado_ruta' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Certificado password </label>
    <input type='text' class='form-control' id='certificado_password' name='certificado_password' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Ambiente dian </label>
    <input type='text' class='form-control' id='ambiente_dian' name='ambiente_dian' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Estado </label>
    <input type='number' class='form-control' id='estado' name='estado' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Created at </label>
    <input type='time' class='form-control' id='created_at' name='created_at' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Updated at </label>
    <input type='time' class='form-control' id='updated_at' name='updated_at' >
</div>

<!-- MARKER_FORM_END -->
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
                        <button type="button" class="btn btn-outline-secondary me-2" 
                                data-bs-dismiss="modal">
                            Cancelar
                        </button>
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
                <!-- Filtros y controles -->
                <div class="sticky-top bg-white z-1 border-bottom">
                    <div class="p-3">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="flex-grow-1">
                                <input type="text" id="selectorSearch" class="form-control form-control-sm" 
                                       placeholder="Buscar...">
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" 
                                    onclick="refreshSelector()" title="Actualizar">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Tabla con contenedor scrollable -->
                <div style="height: 400px; overflow-y: auto;">
                    <table id="tableSelector" class="table table-hover table-sm w-100"></table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted" id="selectorInfo"></small>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Quick Create -->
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
    const API = 'EmpresasController.php';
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
{ data: 'tipo_identificacion_id', title: 'Tipo identificacion id', defaultContent: '' },
{ data: 'nit', title: 'Nit', defaultContent: '' },
{ data: 'dv', title: 'Dv', defaultContent: '' },
{ data: 'razon_social', title: 'Razon social', defaultContent: '' },
{ data: 'nombre_comercial', title: 'Nombre comercial', defaultContent: '' },
{ data: 'municipio_id', title: 'Municipio id', defaultContent: '' },
{ data: 'direccion', title: 'Direccion', defaultContent: '' },
{ data: 'telefono', title: 'Telefono', defaultContent: '' },
{ data: 'email', title: 'Email', defaultContent: '' },
{ data: 'logo_url', title: 'Logo url', defaultContent: '' },
{ data: 'dian_software_id', title: 'Dian software id', defaultContent: '' },
{ data: 'dian_pin', title: 'Dian pin', defaultContent: '' },
{ data: 'dian_test_set_id', title: 'Dian test set id', defaultContent: '' },
{ data: 'certificado_ruta', title: 'Certificado ruta', defaultContent: '' },
{ data: 'certificado_password', title: 'Certificado password', defaultContent: '' },
{ data: 'ambiente_dian', title: 'Ambiente dian', defaultContent: '' },
{ data: 'estado', title: 'Estado', defaultContent: '' },
{ data: 'created_at', title: 'Created at', defaultContent: '' },
{ data: 'updated_at', title: 'Updated at', defaultContent: '' },
{ data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px', render: row => { const json = encodeURIComponent(JSON.stringify(row)); return `<div class='btn-group'><button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'> </i></button><button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button></div>`; } }
// MARKER_COLUMNS_END
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
        
        
    });
    // Agregar en variables globales
let qcModal;

// En $(document).ready
qcModal = new bootstrap.Modal('#modalQuickCreate');

// Función openQuickCreate
function openQuickCreate(targetTable, fieldId, ctrl) {
 // Limpiamos el iframe y ponemos un mensaje de carga
    $('#qcFrame').attr('src', 'about:blank');
    // Primera letra en Mayúscula: usuarios -> Usuarios_view.php
    const url = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + '_view.php';
   
   
    $('#qcTitle').text('Crear nuevo registro en ' + targetTable);
    $('#qcFrame').attr('src', url);
    
    // Mostramos el modal que contiene el iframe
    qcModal.show();
}

// Escuchar mensajes del hijo (cuando se guarda un Quick Create)
window.addEventListener('message', function(event) {
    if (event.data.type === 'quickCreateSuccess') {
        const { id, text, fieldId } = event.data;
        
        // Cerrar modal hijo
        qcModal.hide();
        
        // Actualizar el select en el padre
        const newOption = new Option(text, id, true, true);
        $('#' + fieldId).append(newOption).trigger('change');
        
        Swal.fire({
            toast: true, position: 'top-end', icon: 'success', 
            title: 'Registro agregado correctamente', showConfirmButton: false, timer: 3000
        });
    }
});
function openSelector(table, inputId, ctrl) {
    if (tableSelector) tableSelector.destroy();

    // Función para formatear nombres de columnas
    function formatColumnName(key) {
        if (!key) return '';
        return key
            .replace(/_/g, ' ')
            .replace(/([A-Z])/g, ' $1')
            .replace(/^./, str => str.toUpperCase())
            .trim();
    }

    // Primero hacemos una petición para obtener los datos y detectar columnas
    $.ajax({
        url: ctrl,
        type: 'POST',
        data: {action: 'search_modal'},
        dataType: 'json',
        success: function(response) {
            // Verificar primero si la respuesta es exitosa y tiene datos
            if (!response.success || !response.data || !Array.isArray(response.data)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los datos. Respuesta inválida del servidor.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }

            // Verificar si el array está vacío
            if (response.data.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Sin datos',
                    text: 'No se encontraron registros para mostrar.',
                    confirmButtonText: 'Aceptar'
                });
                return; // No abrimos el modal
            }

            // Tomar el primer objeto para detectar columnas
            const firstRow = response.data[0];
            
            // Verificar si es un objeto válido
            if (typeof firstRow !== 'object' || firstRow === null) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Los datos no tienen la estructura correcta.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }
            
            const allKeys = Object.keys(firstRow);
            
            if (allKeys.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Datos incompletos',
                    text: 'Los registros no tienen propiedades para mostrar.',
                    confirmButtonText: 'Aceptar'
                });
                return;
            }
            
            // Seleccionar las keys más importantes (máximo 5)
            function selectMostRelevantKeys(keys) {
                const priorityOrder = [
                    'id', 'ID', 'codigo', 'cod', 
                    'text', 'nombre', 'name', 'descripcion', 'description',
                    'titulo', 'title', 'valor', 'value'
                ];
                
                let selected = [];
                
                // Agregar columnas prioritarias primero
                for (const priority of priorityOrder) {
                    if (keys.includes(priority)) {
                        selected.push(priority);
                    }
                }
                
                // Agregar otras columnas hasta máximo 5
                const remainingKeys = keys.filter(k => !selected.includes(k));
                selected = [...selected, ...remainingKeys.slice(0, 5 - selected.length)];
                
                // Si no hay suficientes, usar todas
                if (selected.length === 0) {
                    selected = keys.slice(0, 5);
                }
                
                return selected;
            }
            
            const selectedKeys = selectMostRelevantKeys(allKeys);
            
            // Crear columnas de DataTable con diseño limpio
            const columns = selectedKeys.map(key => {
                const columnDef = {
                    data: key,
                    title: formatColumnName(key),
                    defaultContent: '',
                    className: 'text-truncate'
                };
                
                // Estilos especiales manteniendo el diseño original
                if (key === 'id' || key.toLowerCase().includes('id')) {
                    columnDef.width = '80px';
                    columnDef.className = 'fw-bold';
                }
                if (key === 'text' || key.toLowerCase().includes('nombre') || key.toLowerCase().includes('name')) {
                    columnDef.width = '200px';
                }
                
                return columnDef;
            });
            
            // Agregar columna de acción al final (diseño original)
            columns.push({ 
                data: null, 
                title: 'Acción', 
                className: 'text-center', 
                width: '100px',
                orderable: false,
                render: function(rowData, type, row, meta) {
                    try {
                        // Buscar un ID
                        let rowId = '';
                        const idKeys = ['id', 'codigo', 'cod', 'ID', 'Id'];
                        
                        for (const key of idKeys) {
                            if (rowData[key]) {
                                rowId = rowData[key];
                                break;
                            }
                        }
                        
                        // Si no encontramos ID, usar el primer valor
                        if (!rowId && selectedKeys.length > 0) {
                            const firstKey = selectedKeys[0];
                            rowId = rowData[firstKey] || '';
                        }
                        
                        // Construir texto descriptivo
                        let displayText = '';
                        const textKeys = selectedKeys.filter(k => 
                            !['id', 'ID', 'codigo', 'cod'].includes(k)
                        ).slice(0, 2);
                        
                        const displayParts = [];
                        textKeys.forEach(key => {
                            if (rowData[key] !== undefined && rowData[key] !== null && rowData[key] !== '') {
                                displayParts.push(String(rowData[key]));
                            }
                        });
                        
                        displayText = displayParts.join(' - ') || 'Sin descripción';
                        
                        // Escapar para JavaScript (manteniendo el formato original)
                        const safeText = displayText.replace(/'/g, "\'");
                        const safeId = String(rowId).replace(/'/g, "\'");
                        
                        // Botón con diseño original
                        return `<button class="btn btn-sm btn-success" onclick="selectRow('', '', '')">
                            <i class="fas fa-check"></i> Seleccionar
                        </button>`;
                    } catch (error) {
                        console.error('Error en render de acción:', error);
                        return '<span class="text-muted">Error</span>';
                    }
                }
            });
            
            // Inicializar DataTable con diseño limpio y profesional
            try {
                tableSelector = $('#tableSelector').DataTable({
                    data: response.data,
                    columns: columns,
                    pageLength: 10,
                    lengthChange: true,
                    responsive: true,
                    autoWidth: false,
                    language: { 
                        url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
                        search: "Buscar:",
                        lengthMenu: "Mostrar _MENU_ registros",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        paginate: {
                            first: "Primero",
                            last: "Último",
                            next: "Siguiente",
                            previous: "Anterior"
                        }
                    },
                    // DOM structure limpia (igual que tu diseño original)
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function() {
                        // Agregar evento de doble click en filas (manteniendo funcionalidad original)
                        $('#tableSelector tbody').on('dblclick', 'tr', function() {
                            const rowData = tableSelector.row(this).data();
                            if (rowData) {
                                // Buscar ID
                                let rowId = '';
                                const idKeys = ['id', 'codigo', 'cod', 'ID', 'Id'];
                                
                                for (const key of idKeys) {
                                    if (rowData[key]) {
                                        rowId = rowData[key];
                                        break;
                                    }
                                }
                                
                                // Si no encontramos ID, usar el primer valor
                                if (!rowId && selectedKeys.length > 0) {
                                    const firstKey = selectedKeys[0];
                                    rowId = rowData[firstKey] || '';
                                }
                                
                                // Construir texto descriptivo
                                let displayText = '';
                                const textKeys = selectedKeys.filter(k => 
                                    !['id', 'ID', 'codigo', 'cod'].includes(k)
                                ).slice(0, 2);
                                
                                const displayParts = [];
                                textKeys.forEach(key => {
                                    if (rowData[key] !== undefined && rowData[key] !== null && rowData[key] !== '') {
                                        displayParts.push(String(rowData[key]));
                                    }
                                });
                                
                                displayText = displayParts.join(' - ') || 'Sin descripción';
                                const safeText = displayText.replace(/'/g, "\'");
                                
                                selectRow(inputId, rowId, safeText);
                            }
                        });
                    },
                    createdRow: function(row, data, dataIndex) {
                        // Asegurar que las celdas vacías se muestren limpias
                        $(row).find('td').each(function(index) {
                            const columnDef = columns[index];
                            if (columnDef && columnDef.data) {
                                const value = data[columnDef.data];
                                if (value === undefined || value === null || value === '') {
                                    $(this).html('<span class="text-muted">-</span>');
                                }
                            }
                        });
                    },
                    drawCallback: function() {
                        // Ajustar responsive después de dibujar
                        if ($.fn.DataTable.isDataTable('#tableSelector')) {
                            $('#tableSelector').DataTable().columns.adjust().responsive.recalc();
                        }
                    }
                });
                
                // Mostrar el modal con diseño original
                selectorModal.show();
                
            } catch (error) {
                console.error('Error al inicializar DataTable:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo mostrar la tabla. Verifique la estructura de los datos.',
                    confirmButtonText: 'Aceptar'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar datos:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudieron cargar los datos. Intente nuevamente.',
                confirmButtonText: 'Aceptar'
            });
        }
    });
}
function selectRow(inputId, id, text) { $('#' + inputId).val(id); $('#text_' + inputId).val(text); selectorModal.hide(); }
    async function loadOptions(ctrl, id) { const res = await fetch(ctrl, { method:'POST', body: JSON.stringify({action:'options'}) }); const json = await res.json(); let html = '<option value="">Seleccione...</option>'; if(json.data) json.data.forEach(o => html += `<option value="${o.id}">${o.text}</option>`); $('#'+id).html(html).trigger('change'); }
    function openModal() { reset(); $('#mTitle').text('Nuevo Registro'); modal.show(); }
    function editItem(str) { const row = JSON.parse(decodeURIComponent(str)); fill(row); $('#mTitle').text('Editar Registro'); modal.show(); }
    function reset() { $('#form')[0].reset(); $('#id').val(''); $('.select2-auto, .select2-simple').val('').trigger('change'); $('input[type="hidden"]').val(''); $('img[id^="prev_"]').attr('src', 'https://via.placeholder.com/100?text=Foto'); $('canvas').each((i,c) => { const p = window['pad_'+c.id.replace('cnv_','')]; if(p) p.clear(); }); $('input[type="password"]').prop('required', true); }
    function fill(row) { reset(); Object.keys(row).forEach(k => { const el = document.getElementById(k); if(el) { if(el.type === 'checkbox') el.checked = (row[k] == 1); else if(el.type === 'password') el.required = false; else $(el).val(row[k]).trigger('change'); } if(document.getElementById('text_'+k)) $('#text_'+k).val("ID: " + row[k]); if(document.getElementById('prev_'+k)) $('#prev_'+k).attr('src', row[k] || 'https://via.placeholder.com/100?text=Foto'); }); }
    async function save() { if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }  const data = Object.fromEntries(new FormData($('#form')[0])); data.action = data.id ? 'update' : 'create'; const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); try { const json = await res.json(); if(json.success) { Swal.fire({icon:'success', title:'Guardado', timer:1500, showConfirmButton:false}); modal.hide(); table.ajax.reload(); } else Swal.fire('Error', json.error, 'error'); } catch(e) { console.error(e); Swal.fire('Error', 'Error de red', 'error'); } }
    function deleteItem(id) { Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true, confirmButtonColor: '#d33' }).then(async r => { if(r.isConfirmed) { await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); table.ajax.reload(); } }); }
    function toBase64(input, id, type) { if(input.files[0]) { const r = new FileReader(); r.onload = e => { $('#'+id).val(e.target.result); if(type==='img') $('#prev_'+id).attr('src', e.target.result); if(type==='file') $('#info_'+id).html('<i class="fas fa-check text-success"></i> ' + input.files[0].name); }; r.readAsDataURL(input.files[0]); } }
</script>
</body>
</html>