<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Terceros</title>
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
        .modal-content { border-radius: 16px; border: none; }
        .modal-header { background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; padding: 1.5rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }
        .section-title { font-size: 0.95rem; font-weight: 600; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem; margin-top: 1.5rem; margin-bottom: 1rem; }
        .empresa-highlight { background-color: #eff6ff; border: 1px dashed #93c5fd; border-radius: 8px; padding: 1rem; margin-top: 0.5rem; transition: all 0.3s ease; }
    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i class="fas fa-users fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">Terceros</h4><small class="text-muted">Gestión de clientes, proveedores y empleados</small></div>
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
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2"></i> Formulario de Tercero</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <form id="form" class="row g-3 bg-white p-4 rounded-3 shadow-sm m-0" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>
                    
                    <div class="col-12 mt-0">
                        <div class="section-title mt-0"><i class="fas fa-id-card me-2"></i>Identificación</div>
                    </div>
                    
                    <div class='col-md-5 mb-2'>
                        <label class='form-label fw-bold small'>Tipo de Documento</label>
                        <div class='input-group'>
                            <input type='hidden' id='tipo_identificacion_id' name='tipo_identificacion_id'>
                            <input type='text' class='form-control bg-light form-control-sm' id='text_tipo_identificacion_id' readonly placeholder='Buscar tipo...'>
                            <button class='btn btn-outline-primary btn-sm' type='button' onclick="openSelector('tipos_identificacion', 'tipo_identificacion_id', 'Tipos_identificacionController.php')"><i class='fas fa-search'></i></button>
                        </div>
                    </div>
                    
                    <div class='col-md-5 mb-2'>
                        <label class='form-label fw-bold small'>Número Documento</label>
                        <input type='text' class='form-control form-control-sm' id='numero_documento' name='numero_documento' placeholder="Ej. 123456789">
                    </div>
                    
                    <div class='col-md-2 mb-2'>
                        <label class='form-label fw-bold small'>DV</label>
                        <input type='text' class='form-control form-control-sm text-center' id='dv' name='dv' placeholder="Ej. 1">
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-tags me-2"></i>Clasificación del Tercero</div>
                    </div>

                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small text-muted'>¿Es Cliente?</label>
                        <select class='form-select form-select-sm border-secondary' id='es_cliente' name='es_cliente'>
                            <option value="0">No</option><option value="1">Sí</option>
                        </select>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small text-muted'>¿Es Proveedor?</label>
                        <select class='form-select form-select-sm border-secondary' id='es_proveedor' name='es_proveedor'>
                            <option value="0">No</option><option value="1">Sí</option>
                        </select>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small text-muted'>¿Es Vendedor?</label>
                        <select class='form-select form-select-sm border-secondary' id='es_vendedor' name='es_vendedor'>
                            <option value="0">No</option><option value="1">Sí</option>
                        </select>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small text-primary'>¿Es Empleado?</label>
                        <select class='form-select form-select-sm border-primary fw-bold' id='es_empleado' name='es_empleado' onchange="toggleEmpresaField()">
                            <option value="0">No</option><option value="1">Sí</option>
                        </select>
                    </div>

                    <div class='col-12' id='wrapper_empresa_id' style="display: none;">
                        <div class="empresa-highlight d-flex align-items-center">
                            <div class="flex-grow-1">
                                <label class='form-label fw-bold small text-primary mb-1'><i class="fas fa-building me-1"></i> Asignar Empresa (Requerido para empleados)</label>
                                <div class='input-group w-50'>
                                    <input type='hidden' id='empresa_id' name='empresa_id'>
                                    <input type='text' class='form-control bg-white form-control-sm' id='text_empresa_id' readonly placeholder='Seleccione la empresa...'>
                                    <button class='btn btn-primary btn-sm' type='button' onclick="openSelector('empresas', 'empresa_id', 'EmpresasController.php')"><i class='fas fa-search'></i> Buscar Empresa</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-user-circle me-2"></i>Nombre / Razón Social</div>
                    </div>

                    <div class='col-md-12 mb-2'>
                        <label class='form-label fw-bold small'>Razón Social (Solo personas jurídicas)</label>
                        <input type='text' class='form-control form-control-sm' id='razon_social' name='razon_social' placeholder="Nombre completo de la empresa">
                    </div>
                    
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small'>Primer Nombre</label>
                        <input type='text' class='form-control form-control-sm' id='primer_nombre' name='primer_nombre'>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small'>Otros Nombres</label>
                        <input type='text' class='form-control form-control-sm' id='otros_nombres' name='otros_nombres'>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small'>Primer Apellido</label>
                        <input type='text' class='form-control form-control-sm' id='primer_apellido' name='primer_apellido'>
                    </div>
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small'>Segundo Apellido</label>
                        <input type='text' class='form-control form-control-sm' id='segundo_apellido' name='segundo_apellido'>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-map-marker-alt me-2"></i>Contacto y Ubicación</div>
                    </div>

                    <div class='col-md-4 mb-2'>
                        <label class='form-label fw-bold small'>Municipio</label>
                        <div class='input-group'>
                            <input type='hidden' id='municipio_id' name='municipio_id'>
                            <input type='text' class='form-control bg-light form-control-sm' id='text_municipio_id' readonly placeholder='Buscar municipio...'>
                            <button class='btn btn-outline-primary btn-sm' type='button' onclick="openSelector('municipios', 'municipio_id', 'MunicipiosController.php')"><i class='fas fa-search'></i></button>
                        </div>
                    </div>
                    
                    <div class='col-md-5 mb-2'>
                        <label class='form-label fw-bold small'>Dirección</label>
                        <input type='text' class='form-control form-control-sm' id='direccion' name='direccion' placeholder="Ej. Calle 123 # 45 - 67">
                    </div>
                    
                    <div class='col-md-3 mb-2'>
                        <label class='form-label fw-bold small'>Código Postal</label>
                        <input type='text' class='form-control form-control-sm' id='codigo_postal' name='codigo_postal'>
                    </div>
                    
                    <div class='col-md-6 mb-2'>
                        <label class='form-label fw-bold small'>Teléfono / Celular</label>
                        <input type='text' class='form-control form-control-sm' id='telefono' name='telefono'>
                    </div>
                    
                    <div class='col-md-6 mb-2'>
                        <label class='form-label fw-bold small'>Email de Facturación</label>
                        <input type='email' class='form-control form-control-sm' id='email_facturacion' name='email_facturacion' placeholder="correo@ejemplo.com">
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-file-invoice-dollar me-2"></i>Datos Comerciales y Estado</div>
                    </div>

                    <div class='col-md-4 mb-2'>
                        <label class='form-label fw-bold small'>Responsabilidad Fiscal</label>
                        <input type='text' class='form-control form-control-sm' id='responsabilidad_fiscal' name='responsabilidad_fiscal'>
                    </div>
                    
                    <div class='col-md-4 mb-2'>
                        <label class='form-label fw-bold small'>Lista de Precios</label>
                        <input type='text' class='form-control form-control-sm' id='lista_precios' name='lista_precios'>
                    </div>

                    <div class='col-md-4 mb-2'>
                        <label class='form-label fw-bold small'>Días de Crédito</label>
                        <input type='number' class='form-control form-control-sm' id='dias_credito' name='dias_credito' value="0">
                    </div>

                    <div class='col-md-6 mb-2'>
                        <label class='form-label fw-bold small text-success'>Estado del Tercero</label>
                        <select class='form-select form-select-sm border-success' id='estado' name='estado'>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    
                    <div class='col-md-6 mb-2'>
                        <label class='form-label fw-bold small text-muted'>Hora de Registro (Automático)</label>
                        <input type='time' class='form-control form-control-sm text-muted bg-light' id='created_at' name='created_at' readonly>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer bg-white border-top">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="autoClose" checked>
                        <label class="form-check-label small" for="autoClose">Cerrar después de guardar</label>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary px-4" onclick="save()"><i class="fas fa-save me-2"></i>Guardar Registro</button>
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
                <h6 class="modal-title m-0 flex-grow-1">Seleccionar Registro</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="sticky-top bg-white z-1 border-bottom">
                    <div class="p-3">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="flex-grow-1">
                                <input type="text" id="selectorSearch" class="form-control form-control-sm" placeholder="Escriba para buscar...">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="height: 400px; overflow-y: auto;">
                    <table id="tableSelector" class="table table-hover table-sm w-100"></table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar ventana</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'TercerosController.php';
    let table, modal, selectorModal, tableSelector;
    
    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');
        $('.select2-auto, .select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json; charset=utf-8", dataSrc: j => j.success ? j.data : [] },
            columns: [
                { data: 'id', title: 'ID', width: '30px' },
                { data: 'numero_documento', title: 'Documento', defaultContent: '' },
                { data: 'razon_social', title: 'Razón Social', defaultContent: '' },
                { data: 'primer_nombre', title: 'Primer Nombre', defaultContent: '' },
                { data: 'primer_apellido', title: 'Primer Apellido', defaultContent: '' },
                { data: 'telefono', title: 'Teléfono', defaultContent: '' },
                { data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px', render: row => { const json = encodeURIComponent(JSON.stringify(row)); return `<div class='btn-group'><button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'> </i></button><button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button></div>`; } }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
    });

    // ==========================================
    // LÓGICA PARA OCULTAR/MOSTRAR EMPRESA
    // ==========================================
    function toggleEmpresaField() {
        const isEmpleado = $('#es_empleado').val() === '1';
        if (isEmpleado) {
            $('#wrapper_empresa_id').slideDown('fast');
        } else {
            $('#wrapper_empresa_id').slideUp('fast');
            // Limpiar valores si se oculta
            $('#empresa_id').val('');
            $('#text_empresa_id').val('');
        }
    }

    // ==========================================
    // FUNCIÓN DEL SELECTOR
    // ==========================================
    function openSelector(table, inputId, ctrl) {
        if (tableSelector) tableSelector.destroy();
        $('#tableSelector').empty();

        $.ajax({
            url: ctrl,
            type: 'POST',
            data: {action: 'search_modal'},
            dataType: 'json',
            success: function(response) {
                if (!response.success || !response.data || response.data.length === 0) {
                    Swal.fire({icon: 'info', title: 'Sin datos', text: 'No se encontraron registros para mostrar.'});
                    return;
                }

                const firstRow = response.data[0];
                const allKeys = Object.keys(firstRow);
                const priorityOrder = ['id', 'ID', 'codigo', 'text', 'nombre', 'name', 'descripcion', 'title', 'valor'];
                
                let selectedKeys = [];
                for (const priority of priorityOrder) {
                    if (allKeys.includes(priority)) selectedKeys.push(priority);
                }
                const remainingKeys = allKeys.filter(k => !selectedKeys.includes(k));
                selectedKeys = [...selectedKeys, ...remainingKeys.slice(0, 5 - selectedKeys.length)];
                if (selectedKeys.length === 0) selectedKeys = allKeys.slice(0, 5);
                
                const columns = selectedKeys.map(key => {
                    return { data: key, title: key.toUpperCase().replace(/_/g, ' '), defaultContent: '', className: 'text-truncate' };
                });
                
                columns.push({ 
                    data: null, title: 'ACCIÓN', className: 'text-center', width: '100px', orderable: false,
                    render: function(rowData) {
                        let rowId = rowData['id'] || rowData['ID'] || rowData['codigo'] || Object.values(rowData)[0];
                        let displayText = '';
                        const textKeys = selectedKeys.filter(k => !['id', 'ID', 'codigo', 'cod'].includes(k)).slice(0, 2);
                        const displayParts = [];
                        textKeys.forEach(key => {
                            if (rowData[key]) displayParts.push(String(rowData[key]));
                        });
                        displayText = displayParts.join(' - ') || 'Seleccionar';
                        const safeText = displayText.replace(/'/g, "\\'");
                        return `<button class="btn btn-sm btn-success fw-bold w-100" onclick="selectRow('${inputId}', '${rowId}', '${safeText}')"><i class="fas fa-check"></i> Elegir</button>`;
                    }
                });
                
                tableSelector = $('#tableSelector').DataTable({
                    data: response.data,
                    columns: columns,
                    pageLength: 10,
                    lengthChange: false,
                    responsive: true,
                    language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
                });
                
                selectorModal.show();
            },
            error: function() {
                Swal.fire({icon: 'error', title: 'Error', text: 'No se pudieron cargar los datos.'});
            }
        });
    }

    function selectRow(inputId, id, text) { 
        $('#' + inputId).val(id); 
        $('#text_' + inputId).val(text); 
        selectorModal.hide(); 
    }

    function openModal() { 
        reset(); 
        $('#mTitle').html('<i class="fas fa-user-plus me-2"></i> Nuevo Tercero'); 
        toggleEmpresaField(); // Asegurar que arranque oculto o visible según el reset
        modal.show(); 
    }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-user-edit me-2"></i> Editar Tercero'); 
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('input[type="hidden"]').val(''); 
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) $(el).val(row[k]); 
            if(document.getElementById('text_'+k)) $('#text_'+k).val("ID: " + row[k]); 
        }); 
        
        // Al llenar los datos, disparamos la verificación visual del campo Empresa
        toggleEmpresaField();
    }
    
   async function save() { 
    // 1. Validar que si es empleado, tenga empresa seleccionada
    if ($('#es_empleado').val() === '1' && $('#empresa_id').val() === '') {
        Swal.fire('Falta Información', 'Has indicado que es Empleado, por favor selecciona la Empresa a la que pertenece.', 'warning');
        return; 
    }

    const data = Object.fromEntries(new FormData($('#form')[0])); 
    data.action = data.id ? 'update' : 'create'; 
    
    // Asignar hora automática si se está creando
    if(data.action === 'create' && document.getElementById('created_at')) {
        const now = new Date();
        data.created_at = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    }

    // 💡 AQUÍ ESTÁ LA SOLUCIÓN AL ERROR DE FOREIGN KEY:
    // Si la empresa está vacía (porque no es empleado), la mandamos como null real
    if (data.empresa_id === '') {
        data.empresa_id = null;
    }

    try { 
        const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
        const json = await res.json(); 
        if(json.success) { 
            Swal.fire({icon:'success', title:'Guardado exitosamente', timer:1500, showConfirmButton:false}); 
            if($('#autoClose').is(':checked')) modal.hide(); 
            table.ajax.reload(); 
        } else {
            // Mostramos el error exacto que devuelva el servidor
            Swal.fire('Error', json.error || 'No se pudo guardar', 'error'); 
        }
    } catch(e) { 
        Swal.fire('Error', 'Error de red o de servidor.', 'error'); 
    } 
}
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar registro?', icon:'warning', showCancelButton:true, confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar', confirmButtonColor: '#d33' }).then(async r => { 
            if(r.isConfirmed) { 
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                table.ajax.reload(); 
            } 
        }); 
    }
</script>
</body>
</html>