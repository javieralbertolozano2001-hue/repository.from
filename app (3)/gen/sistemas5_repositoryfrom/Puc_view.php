<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión PUC</title>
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
        .select2-container { width: 100% !important; }
        .input-group > .select2-container--bootstrap-5 { flex: 1 1 auto; width: 1% !important; }
        .select2-container--bootstrap-5 .select2-selection { border-radius: 6px; min-height: 38px; border: 1px solid #d1d5db; }
        .section-title { font-size: 0.95rem; font-weight: 600; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem; margin-top: 1.5rem; margin-bottom: 1rem; }
    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i class="fas fa-book-open fa-lg"></i></div>
                <div><h4 class="mb-0 fw-bold">Plan Único de Cuentas (PUC)</h4><small class="text-muted">Gestión del catálogo de cuentas contables</small></div>
            </div>
            <button class="btn btn-primary shadow-sm" onclick="openModal()"><i class="fas fa-plus me-2"></i> Nueva Cuenta PUC</button>
        </div>
        <div class="card-body"><table id="table" class="table table-hover w-100 nowrap"></table></div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2"></i> Formulario de Cuenta PUC</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <form id="form" class="row g-3 bg-white p-4 rounded-3 shadow-sm m-0" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>
                    
                    <div class="col-12 mt-0">
                        <div class="section-title mt-0"><i class="fas fa-info-circle me-2"></i>Datos Principales</div>
                    </div>

                    <div class='col-md-6 mb-3'>
                        <label class='form-label fw-bold small'>Código PUC</label>
                        <input type='text' class='form-control form-control-sm' id='codigo' name='codigo' placeholder="Ej: 110505" required>
                    </div>

                    <div class='col-md-6 mb-3'>
                        <label class='form-label fw-bold small'>Empresa</label>
                        <div class='input-group flex-nowrap'>
                            <select class='form-select select2-empresa' id='empresa_id' name='empresa_id'>
                                <option value=""></option>
                            </select>
                            <button class='btn btn-success' type='button' onclick="openQuickCreate('empresas', 'empresa_id', 'EmpresasController.php')" title="Nueva Empresa">
                                <i class='fas fa-plus'></i>
                            </button>
                        </div>
                    </div>

                    <div class='col-md-12 mb-3'>
                        <label class='form-label fw-bold small'>Nombre o Descripción de la Cuenta</label>
                        <input type='text' class='form-control form-control-sm' id='nombre' name='nombre' placeholder="Ej: Caja General" required>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-cogs me-2"></i>Parámetros Contables</div>
                    </div>

                    <div class='col-md-4 mb-3'>
                        <label class='form-label fw-bold small'>Naturaleza</label>
                        <select class='form-select form-select-sm select2-simple' id='naturaleza' name='naturaleza' style="width: 100%;">
                            <option value=""></option>
                            <option value="Debito">Débito</option>
                            <option value="Credito">Crédito</option>
                        </select>
                    </div>

                    <div class='col-md-4 mb-3'>
                        <label class='form-label fw-bold small'>¿Requiere Tercero?</label>
                        <select class='form-select form-select-sm select2-simple' id='requiere_tercero' name='requiere_tercero' style="width: 100%;">
                            <option value="1">Sí requiere</option>
                            <option value="0">No requiere</option>
                        </select>
                    </div>

                    <div class='col-md-4 mb-3'>
                        <label class='form-label fw-bold small'>Estado</label>
                        <select class='form-select form-select-sm select2-simple' id='estado' name='estado' style="width: 100%;">
                            <option value="1">Activa</option>
                            <option value="0">Inactiva</option>
                        </select>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer bg-white border-top">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="autoClose" checked>
                        <label class="form-check-label small" for="autoClose">Cerrar al guardar</label>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary px-4" onclick="save()"><i class="fas fa-save me-2"></i> Guardar Cuenta</button>
                    </div>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'PucController.php';
    let table, modal, qcModal;
    
    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        qcModal = new bootstrap.Modal('#modalQuickCreate');
        
        // Configuramos Select2 genérico
        $('.select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal'), placeholder: "Seleccione..." });
        
        // Configuramos el Select2 de empresa con "allowClear" para dejarlo en blanco
        $('.select2-empresa').select2({ 
            theme: 'bootstrap-5', 
            dropdownParent: $('#modal'), 
            placeholder: "", 
            allowClear: true 
        });

        loadOptions('EmpresasController.php', 'empresa_id');
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json; charset=utf-8", dataSrc: j => j.success ? j.data : [] },
            columns: [
                { data: 'codigo', title: 'Código PUC', className: 'fw-bold text-primary' },
                { data: 'nombre', title: 'Descripción de la Cuenta' },
                { 
                    data: 'naturaleza', title: 'Naturaleza', className: 'text-center',
                    render: data => {
                        if(data === 'Debito' || data === 'Débito') return '<span class="badge bg-info text-dark border"><i class="fas fa-arrow-down me-1"></i>Débito</span>';
                        return '<span class="badge bg-warning text-dark border"><i class="fas fa-arrow-up me-1"></i>Crédito</span>';
                    }
                },
                { 
                    data: 'requiere_tercero', title: 'Tercero', className: 'text-center',
                    render: data => data == 1 ? '<span class="badge bg-primary">Requerido</span>' : '<span class="badge bg-secondary">No Requerido</span>' 
                },
                { 
                    data: 'estado', title: 'Estado', className: 'text-center',
                    render: data => data == 1 ? '<span class="badge bg-success">Activa</span>' : '<span class="badge bg-danger">Inactiva</span>' 
                },
                { data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px', render: row => { const json = encodeURIComponent(JSON.stringify(row)); return `<div class='btn-group'><button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'> </i></button><button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button></div>`; } }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" },
            order: [[0, 'asc']] 
        });
    });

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

    async function loadOptions(ctrl, id) { 
        const res = await fetch(ctrl, { method:'POST', body: JSON.stringify({action:'list'}) }); 
        const json = await res.json(); 
        let html = '<option value=""></option>'; // Opción en blanco
        if(json.data) {
            json.data.forEach(o => html += `<option value="${o.id}">${o.razon_social} - ${o.nit}</option>`); 
        }
        $('#'+id).html(html).trigger('change'); 
    }

    function openModal() { reset(); $('#mTitle').html('<i class="fas fa-plus-circle me-2"></i> Nueva Cuenta PUC'); modal.show(); }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-edit me-2"></i> Editar Cuenta PUC'); 
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('.select2-simple, .select2-empresa').val('').trigger('change');
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) {
                $(el).val(row[k]);
                if($(el).hasClass('select2-simple') || $(el).hasClass('select2-empresa')) {
                    $(el).trigger('change');
                }
            }
        }); 
    }
    
    async function save() { 
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 

        // Enviamos null para que la base de datos lo acepte sin romper la llave foránea
        if (data.empresa_id === "") {
            data.empresa_id = null;
        }

        const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
        try { 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado exitosamente', timer:1500, showConfirmButton:false}); 
                if($('#autoClose').is(':checked')) modal.hide(); 
                table.ajax.reload(); 
            } else {
                Swal.fire('Error', json.error, 'error'); 
            }
        } catch(e) { Swal.fire('Error', 'Error de comunicación con el servidor', 'error'); } 
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar cuenta?', text: "Esta acción no se puede deshacer.", icon:'warning', showCancelButton:true, confirmButtonColor: '#d33' }).then(async r => { 
            if(r.isConfirmed) { 
                const res = await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                const json = await res.json();
                if(json.success) {
                    table.ajax.reload(); 
                    Swal.fire('Eliminado', 'La cuenta ha sido eliminada', 'success');
                } else {
                    Swal.fire('Error', 'No se pudo eliminar: ' + (json.error || 'Verifique que no tenga movimientos asociados.'), 'error');
                }
            } 
        }); 
    }
</script>
</body>
</html>