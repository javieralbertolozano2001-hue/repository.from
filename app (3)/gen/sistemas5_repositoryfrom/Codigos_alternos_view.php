<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Códigos Alternos</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        
        /* HEADER Y CARDS */
        .page-header { background: var(--ink); padding: 1.5rem; color: white; margin-bottom: 1.5rem; }
        .card-main { border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); overflow: hidden; background: white; }
        
        /* BOTONES */
        .btn-primary { background-color: var(--accent); border-color: var(--accent); font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; }
        .btn-primary:hover { background-color: var(--accent-dark); border-color: var(--accent-dark); }
        
        /* MODALES */
        .modal-content { border-radius: var(--radius-lg); border: none; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        .modal-header { background: var(--ink); color: white; padding: 1.25rem 1.5rem; border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
        .modal-header .btn-close { filter: invert(1); }
        .modal-footer { background: var(--surface-2); border-top: 1px solid var(--border); border-radius: 0 0 var(--radius-lg) var(--radius-lg); }

        /* FORMULARIOS */
        .form-label { font-size: 0.8rem; font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid var(--border); padding: 0.6rem 1rem; background-color: var(--surface); }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.15); }
        
        /* TABLA DATATABLES */
        table.dataTable { width: 100% !important; border-collapse: collapse !important; }
        table.dataTable thead th { background: var(--surface-3); color: var(--ink-3); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; padding: 12px 15px; border-bottom: 1px solid var(--border); }
        table.dataTable tbody td { padding: 12px 15px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        table.dataTable tbody tr:hover { background-color: var(--surface-2); }
    </style>
</head>
<body>

<div class="page-header" id="pageHeader">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 12px;"><i class="fas fa-barcode fa-lg"></i></div>
            <div>
                <h4 class="mb-0 fw-bold">Códigos Alternos</h4>
                <small class="text-white-50">Gestión de códigos de barras adicionales por producto</small>
            </div>
        </div>
        <button class="btn btn-light text-primary shadow-sm" onclick="openModal()"><i class="fas fa-plus me-2"></i> Añadir Código</button>
    </div>
</div>

<div class="container-fluid pt-2">
    <div class="d-flex justify-content-between align-items-center mb-3" id="iframeHeader" style="display: none !important;">
        <h5 class="fw-bold text-ink mb-0"><i class="fas fa-barcode text-primary me-2"></i> Códigos del Producto</h5>
        <button class="btn btn-primary btn-sm px-3" onclick="openModal()"><i class="fas fa-plus me-1"></i> Añadir Código</button>
    </div>

    <div class="card-main">
        <div class="card-body p-4">
            <table id="table" class="table table-hover w-100 nowrap"></table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2"></i> Añadir Código</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <form id="form" class="row g-3 bg-white p-4 rounded-3 shadow-sm m-0" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>
                    
                    <div class='col-md-12'>
                        <label class='form-label'>Producto Asociado <span class="text-danger">*</span></label>
                        <div class='input-group' id="box_producto_libre">
                            <input type='hidden' id='producto_id' name='producto_id' required>
                            <input type='text' class='form-control bg-light' id='text_producto_id' readonly placeholder='Seleccionar producto...'>
                            <button class='btn btn-primary' id="btn_buscar_prod" type='button' onclick="openSelector('productos', 'producto_id', 'ProductosController.php')"><i class='fas fa-search'></i> Buscar</button>
                        </div>
                    </div>

                    <div class='col-md-12'>
                        <label class='form-label'>Código de Barras / Referencia <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-barcode text-muted"></i></span>
                            <input type='text' class='form-control' id='codigo' name='codigo' required placeholder="Escanea o digita el código...">
                        </div>
                        <small class="text-muted mt-1 d-block">Este código servirá para buscar el producto en ventas o compras.</small>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary px-4" onclick="save()"><i class="fas fa-save me-1"></i> Guardar Código</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelector" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-dark py-3">
                <h6 class="modal-title m-0 text-white">Seleccionar Producto</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3">
                <table id="tableSelector" class="table table-hover table-sm w-100"></table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'Codigos_alternosController.php';
    let table, modal, selectorModal, tableSelector;
    let urlProductId = null; // ID del producto si venimos del Iframe

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');

        // DETECTAR SI ESTAMOS DENTRO DEL PRODUCTO (IFRAME)
        const urlParams = new URLSearchParams(window.location.search);
        urlProductId = urlParams.get('producto_id');
        
        if (urlParams.get('embed') === '1') {
            $('#pageHeader').hide();
            $('#iframeHeader').attr('style', 'display: flex !important;');
        }

        // INICIALIZAR DATATABLE
        table = $('#table').DataTable({
            processing: true, 
            serverSide: false, // Permite filtro local para el iframe
            responsive: true, 
            pageLength: 10,
            dom: '<"d-flex justify-content-between align-items-center mb-3"f>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
            ajax: { 
                url: API, type: 'POST', 
                data: d => { d.action = 'list'; return JSON.stringify(d); }, 
                contentType: "application/json; charset=utf-8", 
                dataSrc: function(j) {
                    if(!j.success) return [];
                    // Si viene por Iframe, filtramos solo los códigos de ESTE producto
                    if(urlProductId) {
                        return j.data.filter(item => item.producto_id == urlProductId);
                    }
                    return j.data;
                }
            },
            columns: [
                { data: 'id', title: 'ID', width: '50px', className: 'text-muted fw-bold' },
                { data: 'producto_id', title: 'ID Prod.', width: '100px' },
                { 
                    data: 'codigo', title: 'Código de Barras Alterno', className: 'fw-bold text-primary',
                    render: data => `<i class="fas fa-barcode text-muted me-2"></i> ${data}`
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
            language: { 
                url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
                emptyTable: "No hay códigos alternos para este producto."
            }
        });
    });

    // ABRIR SELECTOR DE PRODUCTOS (SI NO ESTAMOS EN IFRAME)
    function openSelector(table, inputId, ctrl) {
        if (tableSelector) tableSelector.destroy();
        $.ajax({
            url: ctrl, type: 'POST', data: {action: 'list'}, dataType: 'json',
            success: function(res) {
                if (!res.success || !res.data) return;
                const columns = [
                    { data: 'id', title: 'ID', width: '50px' },
                    { data: 'nombre', title: 'Producto' },
                    { 
                        data: null, title: 'Acción', orderable: false,
                        render: row => `<button class="btn btn-sm btn-success w-100" onclick="selectRow('${inputId}', '${row.id}', '${row.nombre}')">Elegir</button>`
                    }
                ];
                tableSelector = $('#tableSelector').DataTable({ data: res.data, columns: columns, pageLength: 5, responsive: true });
                selectorModal.show();
            }
        });
    }

    function selectRow(inputId, id, text) { 
        $('#' + inputId).val(id); 
        $('#text_' + inputId).val(text); 
        selectorModal.hide(); 
    }

    // CRUD
    function openModal() { 
        reset(); 
        $('#mTitle').html('<i class="fas fa-plus me-2"></i> Nuevo Código'); 
        
        // AUTO-LLENAR PRODUCTO SI VIENE DEL IFRAME
        if(urlProductId) {
            $('#producto_id').val(urlProductId);
            $('#text_producto_id').val(`Producto Bloqueado (ID: ${urlProductId})`);
            $('#btn_buscar_prod').prop('disabled', true);
        }
        
        modal.show(); 
        setTimeout(() => $('#codigo').focus(), 500); // Auto-focus para escanear rápido
    }

    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-edit me-2"></i> Editar Código'); 
        if(urlProductId) $('#btn_buscar_prod').prop('disabled', true);
        modal.show(); 
    }

    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        
        if(!urlProductId) {
            $('#text_producto_id').val('');
            $('#producto_id').val('');
        }
    }

    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) $(el).val(row[k]); 
        }); 
        $('#text_producto_id').val('Producto ID: ' + row.producto_id);
    }

    async function save() { 
        if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }  
        if(!$('#producto_id').val()) { Swal.fire('Atención', 'Debes seleccionar a qué producto pertenece', 'warning'); return; }
        
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 
        
        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Código Guardado', timer:1500, showConfirmButton:false}); 
                modal.hide(); 
                table.ajax.reload(); 
            } else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Problema de conexión', 'error'); } 
    }

    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar este código?', text:'No se puede deshacer', icon:'warning', showCancelButton:true, confirmButtonColor: '#d33' }).then(async r => { 
            if(r.isConfirmed) { 
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                table.ajax.reload(); 
            } 
        }); 
    }
</script>
</body>
</html>