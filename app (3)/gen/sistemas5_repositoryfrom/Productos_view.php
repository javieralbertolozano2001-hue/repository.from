<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        /* MODALES */
        .modal-content { border-radius: var(--radius-lg); border: none; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        .modal-header { background: var(--ink); color: white; padding: 1.25rem 1.5rem; border-bottom: none; border-radius: var(--radius-lg) var(--radius-lg) 0 0; }
        .modal-header .btn-close { filter: invert(1); }
        .modal-title { font-weight: 700; font-size: 1.1rem; }
        .modal-footer { background: var(--surface-2); border-top: 1px solid var(--border); border-radius: 0 0 var(--radius-lg) var(--radius-lg); padding: 1rem 1.5rem; }

        /* FORMULARIOS Y SELECT2 */
        .form-label { font-size: 0.78rem; font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid var(--border); padding: 0.6rem 1rem; font-size: 0.9rem; background-color: var(--surface); transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,0.15); }
        .input-group-text { background-color: var(--surface-3); border-color: var(--border); }
        
        .input-group .btn { border-radius: 0 8px 8px 0; z-index: 0; }
        .input-group .btn:first-of-type { border-radius: 0; }
        .btn-search-ig { background-color: var(--surface-3); border: 1px solid var(--border); color: var(--ink-2); }
        .btn-add-ig { background-color: #d1fae5; border: 1px solid #059669; color: #059669; }

        /* TABS (PESTAÑAS) */
        .nav-tabs { border-bottom: 2px solid var(--border); margin-bottom: 1.5rem; }
        .nav-tabs .nav-link { font-weight: 600; color: var(--ink-3); border: none; padding: 0.8rem 1.5rem; border-bottom: 2px solid transparent; transition: all 0.2s; }
        .nav-tabs .nav-link:hover { color: var(--ink); border-color: var(--border-2); }
        .nav-tabs .nav-link.active { color: var(--accent); border-color: var(--accent); background: transparent; }

        /* TABLA DATATABLES */
        table.dataTable { width: 100% !important; margin-top: 1rem !important; border-collapse: collapse !important; }
        table.dataTable thead th { background: var(--surface-3); color: var(--ink-3); font-size: 0.75rem; font-weight: 700; text-transform: uppercase; padding: 12px 15px; border-bottom: 1px solid var(--border); }
        table.dataTable tbody td { padding: 12px 15px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        table.dataTable tbody tr:hover { background-color: var(--surface-2); }
        
        /* HERRAMIENTAS ADICIONALES */
        .btn-tool { width: 34px; height: 34px; border-radius: 8px; border: 1px solid var(--border); display: inline-flex; align-items: center; justify-content: center; background: var(--surface); color: var(--ink-3); transition: 0.2s; }
        .btn-tool:hover { background: var(--surface-3); color: var(--ink); }
    </style>
</head>
<body>

<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="ph-icon"><i class="fas fa-box-open"></i></div>
                <div>
                    <h3 class="ph-title">Catálogo de Productos</h3>
                    <p class="ph-subtitle">Gestión de inventario, precios y multimedia.</p>
                </div>
            </div>
            <button class="btn btn-primary shadow-sm" onclick="openModal()">
                <i class="fas fa-plus me-2"></i> Crear Producto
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
                    <i class="fas fa-edit me-2"></i> Formulario de Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4" style="background: var(--surface-2);">
                <form id="form" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab"><i class="fas fa-info-circle me-1"></i> General</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="precios-tab" data-bs-toggle="tab" data-bs-target="#precios" type="button" role="tab"><i class="fas fa-dollar-sign me-1"></i> Precios y Stock</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="multimedia-tab" data-bs-toggle="tab" data-bs-target="#multimedia" type="button" role="tab"><i class="fas fa-images me-1"></i> Multimedia y Extras</button>
                        </li>
                    </ul>

                    <div class="tab-content bg-white p-4 border rounded-3 shadow-sm" id="myTabContent">
                        
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="row g-3">
                                <div class='col-md-8'>
                                    <label class='form-label'>Nombre del Producto <span class="text-danger">*</span></label>
                                    <input type='text' class='form-control' id='nombre' name='nombre' required placeholder="Ej. Computador Portátil 15''">
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label'>Código Estándar DIAN</label>
                                    <input type='text' class='form-control' id='codigo_estandar_dian' name='codigo_estandar_dian' placeholder="Código de barras">
                                </div>
                                
                                <div class='col-md-6'>
                                    <label class='form-label'>Categoría <span class="text-danger">*</span></label>
                                    <div class='input-group'>
                                        <select class='form-select select2-simple' id='categoria_id' name='categoria_id' required></select>
                                        <button class='btn btn-add-ig' type='button' onclick="openQuickCreate('categorias', 'categoria_id', 'CategoriasController.php')"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                <div class='col-md-6'>
                                    <label class='form-label'>Unidad de Medida <span class="text-danger">*</span></label>
                                    <div class='input-group'>
                                        <select class='form-select select2-simple' id='unidad_medida_id' name='unidad_medida_id' required></select>
                                        <button class='btn btn-add-ig' type='button' onclick="openQuickCreate('unidades_medida', 'unidad_medida_id', 'Unidades_medidaController.php')"><i class='fas fa-plus'></i></button>
                                    </div>
                                </div>
                                
                                <div class='col-md-6'>
                                    <label class='form-label'>Tipo de Ítem</label>
                                    <select class='form-select' id='tipo_item' name='tipo_item'>
                                        <option value="Producto">Producto (Tangible)</option>
                                        <option value="Servicio">Servicio (Intangible)</option>
                                    </select>
                                </div>
                                <div class='col-md-6'>
                                    <label class='form-label'>Estado</label>
                                    <select class='form-select' id='estado' name='estado'>
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>

                                <div class='col-md-12'>
                                    <label class='form-label'>Descripción Detallada</label>
                                    <textarea class='form-control' id='descripcion' name='descripcion' rows="2" placeholder="Características técnicas o detalles del producto..."></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="precios" role="tabpanel">
                            <div class="row g-3">
                                <div class='col-md-4'>
                                    <label class='form-label'>Último Costo Compra</label>
                                    <div class="input-group">
                                        <span class="input-group-text fw-bold">$</span>
                                        <input type='text' class='form-control text-end fw-bold' id='ultimo_costo_compra' name='ultimo_costo_compra' oninput="formatearMilesMoneda(event)" placeholder="0">
                                    </div>
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label text-success'>% Utilidad Sugerida</label>
                                    <div class="input-group">
                                        <input type='text' class='form-control text-end' id='utilidad_porcentaje' oninput="formatearMilesMoneda(event)" placeholder="30">
                                        <span class="input-group-text bg-success text-white fw-bold">%</span>
                                    </div>
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label text-primary'>Precio Venta Público</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-primary text-white fw-bold">$</span>
                                        <input type='text' class='form-control text-end fw-bold text-primary' id='precio_venta_base' name='precio_venta_base' oninput="formatearMilesMoneda(event)" placeholder="0">
                                    </div>
                                </div>

                                <div class="col-12 mt-4"><hr class="text-muted"></div>

                                <div class='col-md-4'>
                                    <label class='form-label'>¿Controlar Stock?</label>
                                    <select class='form-select' id='controlar_stock' name='controlar_stock'>
                                        <option value="1">Sí (Genera Kardex)</option>
                                        <option value="0">No (Servicio)</option>
                                    </select>
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label'>Stock Mínimo (Alerta)</label>
                                    <input type='text' class='form-control text-end' id='stock_minimo' name='stock_minimo' oninput="formatearMilesMoneda(event)" value="0">
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label'>Stock Máximo</label>
                                    <input type='text' class='form-control text-end' id='stock_maximo' name='stock_maximo' oninput="formatearMilesMoneda(event)" value="0">
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="multimedia" role="tabpanel">
                            <div class="alert alert-info border-0 bg-light d-flex align-items-center gap-3">
                                <i class="fas fa-info-circle fa-2x text-primary"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold text-primary">Atributos Extra y Fotos</h6>
                                    <p class="mb-0 small text-muted">Para agregar imágenes, códigos de barras alternos o impuestos específicos, primero debes guardar el producto principal y usar los botones de la tabla principal.</p>
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class='col-md-4'>
                                    <label class='form-label'>Color</label>
                                    <input type='text' class='form-control' id='color' name='color'>
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label'>Talla / Medida</label>
                                    <input type='text' class='form-control' id='talla' name='talla'>
                                </div>
                                <div class='col-md-4'>
                                    <label class='form-label'>Lote (Defecto)</label>
                                    <input type='text' class='form-control' id='lote' name='lote'>
                                </div>
                                <div class='col-md-12'>
                                    <label class='form-label'>Empresa Dueña (Opcional)</label>
                                    <select class='form-select select2-simple' id='empresa_id' name='empresa_id'>
                                        <option value="">Global / Para todas las empresas</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            
            <div class="modal-footer d-flex justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="autoClose" checked>
                    <label class="form-check-label text-muted" for="autoClose" style="font-size: 0.85rem;">
                        Cerrar al guardar
                    </label>
                </div>
                <div>
                    <button type="button" class="btn btn-light border me-2" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary px-4" onclick="save()">
                        <i class="fas fa-save me-2"></i> Guardar Producto
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQuickCreate" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="qcTitle">Gestión</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height: 550px; background: var(--surface-2);">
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

<script>
    const API = 'ProductosController.php';
    let table, modal, qcModal;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        qcModal = new bootstrap.Modal('#modalQuickCreate');
        
        $('.select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });
        
        // Cargar listas base
        loadOptions('EmpresasController.php', 'empresa_id');
        loadOptions('CategoriasController.php', 'categoria_id');
        loadOptions('Unidades_medidaController.php', 'unidad_medida_id');

        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf>rt<"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-2"></i>Excel', className: 'btn btn-excel' },
                { extend: 'print', text: '<i class="fas fa-print me-2"></i>Imprimir', className: 'btn btn-light border' }
            ],
            ajax: { 
                url: API, type: 'POST', 
                data: d => { d.action = 'list'; return JSON.stringify(d); }, 
                contentType: "application/json; charset=utf-8", 
                dataSrc: j => j.success ? j.data : [] 
            },
            columns: [
                { data: 'codigo_estandar_dian', title: 'Código', width: '100px', className: 'fw-bold text-muted' },
                { data: 'nombre', title: 'Nombre del Producto', className: 'fw-bold' },
                { data: 'categoria_id', title: 'Categoría', defaultContent: 'Genérica' }, // Puedes hacer JOIN en el controller si deseas el nombre
                { data: 'precio_venta_base', title: 'Precio Venta', className: 'text-end fw-bold text-primary', render: $.fn.dataTable.render.number(',', '.', 0, '$') },
                { data: 'stock_minimo', title: 'Stock Min.', className: 'text-end', defaultContent: '0' },
                { data: 'estado', title: 'Estado', className: 'text-center', render: d => d == 1 ? '<span class="badge bg-success rounded-pill px-3">Activo</span>' : '<span class="badge bg-secondary rounded-pill px-3">Inactivo</span>' },
                { 
                    data: null, title: 'Gestión', className: 'text-end', orderable: false, width: '150px', 
                    render: row => { 
                        const json = encodeURIComponent(JSON.stringify(row)); 
                        return `
                        <div class='btn-group shadow-sm'>
                            <button class='btn btn-sm btn-light border text-success' onclick="abrirMaestroDetalle('multimedia', '${row.id}')" title="Fotos e Imágenes"><i class='fas fa-camera'></i></button>
                            <button class='btn btn-sm btn-light border text-dark' onclick="abrirMaestroDetalle('codigos_alternos', '${row.id}')" title="Códigos Barras"><i class='fas fa-barcode'></i></button>
                            <button class='btn btn-sm btn-light border text-primary' onclick="editItem('${json}')" title="Editar Principal"><i class='fas fa-pen'></i></button>
                            <button class='btn btn-sm btn-light border text-danger' onclick="deleteItem('${row.id}')" title="Eliminar"><i class='fas fa-trash'></i></button>
                        </div>`; 
                    } 
                }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
    });

    // ─── LÓGICA DE QUICK CREATE (TABLAS HIJAS Y MULTIMEDIA) ───
    function abrirMaestroDetalle(tablaDestino, productoId) {
        $('#qcFrame').attr('src', 'about:blank');
        const viewName = tablaDestino.charAt(0).toUpperCase() + tablaDestino.slice(1) + '_view.php';
        
        // Pasa el producto_id por la URL para que la vista hija lo capture
        const url = `${viewName}?embed=1&producto_id=${productoId}`;
        
        $('#qcTitle').html(`<i class="fas fa-tools me-2 text-accent"></i> Gestionando ${tablaDestino.replace('_', ' ').toUpperCase()} (Prod. #${productoId})`);
        $('#qcFrame').attr('src', url);
        qcModal.show();
    }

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
            if(fieldId) {
                qcModal.hide();
                const newOption = new Option(text, id, true, true);
                $('#' + fieldId).append(newOption).trigger('change');
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Agregado', showConfirmButton: false, timer: 2000 });
            }
        }
    });

    // ─── LÓGICA DE MATEMÁTICAS Y MILES ───
    function parseNumero(str) {
        if (!str) return 0;
        return parseFloat(str.toString().replace(/,/g, '')) || 0;
    }

    function formatearMilesMoneda(e) {
        let cursorPosition = e.target.selectionStart;
        let originalLength = e.target.value.length;
        let val = e.target.value.replace(/[^0-9.]/g, ''); 
        
        let parts = val.split('.');
        if (parts.length > 2) parts = [parts[0], parts[1]]; 
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        e.target.value = parts.join('.');

        let newLength = e.target.value.length;
        cursorPosition = cursorPosition + (newLength - originalLength);
        e.target.setSelectionRange(cursorPosition, cursorPosition);

        if(e.target.id === 'ultimo_costo_compra' || e.target.id === 'utilidad_porcentaje') calcularPrecioVenta();
        if(e.target.id === 'precio_venta_base') calcularUtilidad();
    }

    function calcularPrecioVenta() {
        let costo = parseNumero($('#ultimo_costo_compra').val());
        let utilidad = parseNumero($('#utilidad_porcentaje').val());
        if (costo >= 0) {
            let precioVenta = costo + (costo * (utilidad / 100));
            let parts = precioVenta.toFixed(0).split('.'); // Sin decimales en Colombia usualmente
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            $('#precio_venta_base').val(parts[0]);
        }
    }

    function calcularUtilidad() {
        let costo = parseNumero($('#ultimo_costo_compra').val());
        let precio = parseNumero($('#precio_venta_base').val());
        if (costo > 0) {
            let pUtilidad = ((precio - costo) / costo) * 100;
            let parts = pUtilidad.toFixed(2).split('.');
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            $('#utilidad_porcentaje').val(parts.join('.'));
        }
    }

    async function loadOptions(ctrl, id) { 
        try {
            const res = await fetch(ctrl, { method:'POST', body: JSON.stringify({action:'list', start:0, length:999}) }); 
            const json = await res.json(); 
            let defaultText = id === 'empresa_id' ? 'Global / Para todas' : '- Seleccione -';
            let html = `<option value="">${defaultText}</option>`; 
            
            if(json.data && json.data.length > 0) {
                json.data.forEach(o => {
                    const textoMostrar = o.nombre || o.descripcion || `ID: ${o.id}`;
                    html += `<option value="${o.id}">${textoMostrar}</option>`; 
                }); 
            }
            $('#'+id).html(html).trigger('change'); 
        } catch(e) {}
    }

    // ─── CRUD ───
    function openModal() { 
        reset(); 
        $('#mTitle').html('<i class="fas fa-plus-circle me-2 text-accent"></i> Nuevo Producto'); 
        $('#general-tab').tab('show'); // Ir a primera pestaña
        modal.show(); 
    }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-edit me-2 text-accent"></i> Editar Producto'); 
        $('#general-tab').tab('show');
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('.select2-simple').val('').trigger('change'); 
        $('#controlar_stock, #estado').val('1').trigger('change');
        $('#tipo_item').val('Producto').trigger('change');
        $('#utilidad_porcentaje').val(''); 
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) { 
                if (['ultimo_costo_compra', 'precio_venta_base', 'costo_promedio_global', 'stock_minimo', 'stock_maximo'].includes(k) && row[k]) {
                    let parts = parseFloat(row[k]).toFixed(2).split('.');
                    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    if(k.includes('stock') || parts[1] === '00') parts = parts[0]; else parts = parts.join('.');
                    $(el).val(parts);
                } else {
                    $(el).val(row[k]);
                }
                if($(el).hasClass('select2-simple')) $(el).trigger('change');
            } 
        }); 
        setTimeout(calcularUtilidad, 200);
    }
    
    async function save() { 
        if(!document.getElementById('form').checkValidity()) { 
            $('#general-tab').tab('show');
            document.getElementById('form').reportValidity(); 
            return; 
        }  
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 

        // Limpiar comas
        ['ultimo_costo_compra', 'precio_venta_base', 'costo_promedio_global', 'stock_minimo', 'stock_maximo'].forEach(campo => {
            if (data[campo]) data[campo] = data[campo].toString().replace(/,/g, '');
        });

        if (data.empresa_id === "") data.empresa_id = null;
        if (data.categoria_id === "") data.categoria_id = null;
        if (data.unidad_medida_id === "") data.unidad_medida_id = null;

        try { 
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado exitosamente', timer:1500, showConfirmButton:false}); 
                if($('#autoClose').is(':checked')) modal.hide(); 
                table.ajax.reload(null, false); 
            } else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Fallo de conexión al servidor', 'error'); } 
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar Producto?', icon:'warning', showCancelButton:true, confirmButtonColor: '#dc2626' }).then(async r => { 
            if(r.isConfirmed) { 
                const res = await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                const json = await res.json();
                if(json.success) table.ajax.reload(null, false); 
                else Swal.fire('Error', 'No se puede eliminar porque tiene movimientos en el inventario.', 'error');
            } 
        }); 
    }
</script>
</body>
</html>