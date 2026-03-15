<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Tipos de Movimiento</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #4f46e5; --secondary-bg: #f8fafc; }
        body { background-color: var(--secondary-bg); font-family: 'Inter', sans-serif; color: #334155; }
        .card-main { border: none; border-radius: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); overflow: hidden; background: white; }
        .card-header-main { background: white; border-bottom: 1px solid #f1f5f9; padding: 1.5rem; }
        
        /* =========================================================
            ✨ MAGIA: CONVERTIR DATATABLE EN CUADRITOS (CARDS)
            ========================================================= */
        #table thead { display: none !important; }
        #table tbody { 
            display: grid !important; 
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); 
            gap: 1.5rem; 
            padding: 1rem 0; 
            border: none !important;
        }
        #table tbody tr { 
            display: flex !important; 
            flex-direction: column;
            background: #ffffff; 
            border: 1px solid #e2e8f0; 
            border-radius: 16px; 
            padding: 1.5rem; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); 
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease; 
        }
        #table tbody tr:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 12px 20px -3px rgba(0,0,0,0.08); 
            border-color: #c7d2fe;
        }
        #table tbody td { 
            display: block !important; 
            border: none !important; 
            padding: 0 !important; 
            text-align: left !important; 
        }
        #table tbody tr td.dataTables_empty {
            text-align: center !important;
            padding: 2rem !important;
            color: #64748b;
        }
        #table tbody tr:has(.dataTables_empty) { grid-column: 1 / -1; display: block !important; }

        /* Estilos generales */
        .dt-buttons .btn { border-radius: 8px; font-size: 0.85rem; font-weight: 500; margin-right: 5px; }
        .btn-excel { background-color: #10b981 !important; border-color: #10b981 !important; color: white !important; }
        .btn-excel:hover { background-color: #059669 !important; }
        .modal-content { border-radius: 16px; border: none; overflow: hidden; }
        .modal-header { background: linear-gradient(135deg, #4f46e5, #4338ca); color: white; padding: 1.5rem; border: none; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79,70,229,0.15); }
        .section-title { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); font-weight: 700; margin-top: 1rem; margin-bottom: 1rem; border-bottom: 2px solid #e5e7eb; padding-bottom: 0.5rem; }
        
        /* Detalles internos de la tarjeta */
        .card-detail-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px dashed #f1f5f9; font-size: 0.85rem;}
        .card-detail-item:last-child { border-bottom: none; }
        .card-detail-label { color: #64748b; font-weight: 500; }
        .card-detail-value { color: #1e293b; font-weight: 600; text-align: right; max-width: 60%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .hover-primary:hover { background-color: var(--primary-color) !important; color: white !important; border-color: var(--primary-color) !important; }
    </style>
</head>
<body class="p-4">
<div class="container-fluid">
    <div class="card-main mb-4">
        <div class="card-header-main d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <div class="bg-indigo-50 p-3 rounded-circle me-3" style="background-color: #e0e7ff; color: #4338ca;">
                    <i class="fas fa-exchange-alt fa-lg"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Tipos de Movimiento</h4>
                    <small class="text-muted">Configuración de entradas, salidas y cotizaciones</small>
                </div>
            </div>
            <button class="btn btn-primary shadow-sm px-4 rounded-pill fw-medium" onclick="openModal()">
                <i class="fas fa-plus me-2"></i> Nuevo Tipo
            </button>
        </div>
        <div class="card-body p-4">
            <table id="table" class="table w-100"></table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mTitle">
                    <i class="fas fa-edit me-2"></i> Configuración de Tipo de Movimiento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <form id="form" class="row g-4 bg-white p-4 rounded-3 shadow-sm m-0" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>

                    <div class="col-12 mt-0">
                        <div class="section-title mt-0"><i class="fas fa-info-circle me-2"></i>Datos Generales</div>
                    </div>
                    
                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Nombre del Movimiento</label>
                        <input type='text' class='form-control form-control-lg fs-6' id='nombre' name='nombre' placeholder="Ej. Entrada por Compras">
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Bodega Afectada</label>
                        <div class='input-group'>
                            <input type='hidden' id='bodeja_id' name='bodeja_id'>
                            <input type='text' class='form-control bg-light' id='text_bodeja_id' readonly placeholder='Seleccionar bodega...'>
                            <button class='btn btn-outline-primary' type='button' onclick="openSelector('bodegas', 'bodeja_id', 'BodegasController.php')"><i class='fas fa-search'></i></button>
                            <button class='btn btn-outline-success' type='button' onclick="openQuickCreate('bodegas', 'bodeja_id', 'BodegasController.php')"><i class='fas fa-plus'></i></button>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-boxes me-2"></i>Configuración de Stock</div>
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Naturaleza de Stock</label>
                        <select class='form-select' id='naturaleza_stock' name='naturaleza_stock'>
                            <option value="">Seleccione...</option>
                            <option value="ENTRADA">ENTRADA (+) - Afecta Kardex Sumando</option>
                            <option value="SALIDA">SALIDA (-) - Afecta Kardex Restando</option>
                            <option value="NEUTRO">NEUTRO (0) - No afecta el Kardex (Cotizaciones/Pedidos)</option>
                        </select>
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Afecta Costo Promedio</label>
                        <select class='form-select' id='afecta_costo_promedio' name='afecta_costo_promedio'>
                            <option value="1">Sí, afecta el costo</option>
                            <option value="0">No afecta el costo</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-file-invoice-dollar me-2"></i>Configuración Contable</div>
                    </div>

                    <div class='col-md-4'>
                        <label class='form-label fw-bold small text-secondary'>Nat. Contable</label>
                        <select class='form-select' id='naturaleza_contable' name='naturaleza_contable'>
                            <option value="">Seleccione...</option>
                            <option value="DEBITO">Débito</option>
                            <option value="CREDITO">Crédito</option>
                        </select>
                    </div>

                    <div class='col-md-4'>
                        <label class='form-label fw-bold small text-secondary'>Código PUC</label>
                        <div class='input-group'>
                            <input type='hidden' id='codigo_puc' name='codigo_puc'>
                            <input type='text' class='form-control bg-light' id='text_codigo_puc' readonly placeholder='Buscar PUC...'>
                            <button class='btn btn-outline-primary' type='button' onclick="openSelector('puc', 'codigo_puc', 'PucController.php')"><i class='fas fa-search'></i></button>
                            <button class='btn btn-outline-success' type='button' onclick="openQuickCreate('puc', 'codigo_puc', 'PucController.php')"><i class='fas fa-plus'></i></button>
                        </div>
                    </div>

                    <div class='col-md-4'>
                        <label class='form-label fw-bold small text-secondary'>Caja Afectada</label>
                        <div class='input-group'>
                            <input type='hidden' id='caja_afectada' name='caja_afectada'>
                            <input type='text' class='form-control bg-light' id='text_caja_afectada' readonly placeholder='Buscar caja...'>
                            <button class='btn btn-outline-primary' type='button' onclick="openSelector('caja', 'caja_afectada', 'CajaController.php')"><i class='fas fa-search'></i></button>
                            <button class='btn btn-outline-success' type='button' onclick="openQuickCreate('caja', 'caja_afectada', 'CajaController.php')"><i class='fas fa-plus'></i></button>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="section-title"><i class="fas fa-users me-2"></i>Tercero Predeterminado</div>
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Tercero Obligatorio</label>
                        <div class='input-group'>
                            <input type='hidden' id='requiere_tercer' name='requiere_tercer'>
                            <input type='text' class='form-control bg-light' id='text_requiere_tercer' readonly placeholder='Buscar tercero...'>
                            <button class='btn btn-outline-primary' type='button' onclick="openSelector('terceros', 'requiere_tercer', 'TercerosController.php')"><i class='fas fa-search'></i></button>
                            <button class='btn btn-outline-success' type='button' onclick="openQuickCreate('terceros', 'requiere_tercer', 'TercerosController.php')"><i class='fas fa-plus'></i></button>
                        </div>
                    </div>

                    <div class='col-md-6'>
                        <label class='form-label fw-bold small text-secondary'>Tipo Tercero Sugerido</label>
                        <select class='form-select' id='tipo_tercero' name='tipo_tercero'>
                            <option value="">Cualquiera...</option>
                            <option value="CLIENTE">Cliente</option>
                            <option value="PROVEEDOR">Proveedor</option>
                            <option value="EMPLEADO">Empleado</option>
                        </select>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer bg-white border-top">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="autoClose" checked>
                        <label class="form-check-label small text-muted" for="autoClose">
                            Cerrar después de guardar
                        </label>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary me-2 rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4" onclick="save()">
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
                <div class="sticky-top bg-white z-1 border-bottom p-3">
                    <div class="d-flex gap-2 align-items-center">
                        <div class="flex-grow-1">
                            <input type="text" id="selectorSearch" class="form-control form-control-sm" placeholder="Buscar...">
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshSelector()" title="Actualizar"><i class="fas fa-sync-alt"></i></button>
                    </div>
                </div>
                <div style="height: 400px; overflow-y: auto;">
                    <table id="tableSelector" class="table table-hover table-sm w-100"></table>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQuickCreate" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog  modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h6 class="modal-title fw-bold" id="qcTitle" style="color: var(--ink);">Nuevo Registro Rápido</h6>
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
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API = 'Tipos_movimientoController.php';
    let table, modal, selectorModal, tableSelector, qcModal;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');
        qcModal = new bootstrap.Modal('#modalQuickCreate');
        
        $('.select2-auto, .select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: false, pageLength: 12, lengthMenu: [12, 24, 48],
            dom: '<"d-flex justify-content-between align-items-center mb-4"Bf>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-2"></i>Excel', className: 'btn btn-excel px-3' },
                { extend: 'print', text: '<i class="fas fa-print me-2"></i>Imprimir', className: 'btn btn-light border px-3' }
            ],
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json; charset=utf-8", dataSrc: j => j.success ? j.data : [] },
            columns: [
                // Renderizado Especial para Tarjetas
                { 
                    data: 'id', title: 'ID', 
                    render: function(data, type) { 
                        return type === 'display' ? `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 mb-2">ID: ${data}</span>` : data; 
                    } 
                },
                { 
                    data: 'nombre', title: 'Nombre', 
                    render: function(data, type) { 
                        return type === 'display' ? `<div class="fw-bold fs-5 text-dark mb-3 pb-2 border-bottom">${data || 'Sin nombre'}</div>` : data; 
                    } 
                },
                { 
                    data: 'naturaleza_stock', title: 'Nat. Stock', 
                    render: function(data, type) { 
                        if(type !== 'display') return data;
                        let color = data == 'ENTRADA' ? 'text-success' : (data == 'SALIDA' ? 'text-danger' : 'text-secondary');
                        let icon = data == 'ENTRADA' ? 'fa-arrow-down' : (data == 'SALIDA' ? 'fa-arrow-up' : 'fa-minus');
                        return `<div class="card-detail-item"><span class="card-detail-label">Stock:</span><span class="card-detail-value ${color}"><i class="fas ${icon} me-1"></i> ${data || '-'}</span></div>`; 
                    } 
                },
                { 
                    data: 'naturaleza_contable', title: 'Nat. Contable', 
                    render: function(data, type) { 
                        return type === 'display' ? `<div class="card-detail-item"><span class="card-detail-label">Contable:</span><span class="card-detail-value">${data || '-'}</span></div>` : data; 
                    } 
                },
                { 
                    data: 'afecta_costo_promedio', title: 'Costo Promedio', 
                    render: function(data, type) { 
                        if(type !== 'display') return data == 1 ? 'Sí' : 'No';
                        let icon = data == 1 ? '<i class="fas fa-check-circle text-success"></i> Sí' : '<i class="fas fa-times-circle text-muted"></i> No';
                        return `<div class="card-detail-item"><span class="card-detail-label">Afecta Costo:</span><span class="card-detail-value">${icon}</span></div>`; 
                    } 
                },
                { data: 'requiere_tercer', title: 'Tercero', visible: false },
                { data: 'tipo_tercero', title: 'Tipo Tercero', visible: false },
                { data: 'codigo_puc', title: 'PUC', visible: false },
                { data: 'caja_afectada', title: 'Caja', visible: false },
                { data: 'bodeja_id', title: 'Bodega', visible: false },
                { 
                    data: null, title: 'ACCIONES', orderable: false, 
                    render: function(data, type, row) { 
                        if(type !== 'display') return '';
                        const json = encodeURIComponent(JSON.stringify(row)); 
                        return `
                            <div class='mt-auto pt-3 mt-3 d-flex justify-content-end gap-2'>
                <button class='btn btn-sm btn-success rounded-pill px-3 fw-medium shadow-sm' onclick="window.location.href='Movimientos_Unificado.php?tipo_id=${row.id}'" title="Generar este movimiento">
                    <i class='fas fa-play me-1'></i> Generar
                </button>
                
                <button class='btn btn-sm btn-light border text-primary rounded-pill px-3 fw-medium hover-primary' onclick="editItem('${json}')">
                    <i class='fas fa-edit me-1'></i> Editar
                </button>
                
                <button class='btn btn-sm btn-light border text-danger rounded-circle' style="width:32px; height:32px; padding:0;" onclick="deleteItem('${row.id}')" title="Eliminar">
                    <i class='fas fa-trash'></i>
                </button>
            </div>
                        `; 
                    } 
                }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
    });

    // ==========================================
    // LÓGICA DE MODALES Y GUARDADO
    // ==========================================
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
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Agregado', showConfirmButton: false, timer: 3000 });
        }
    });

    function openSelector(table, inputId, ctrl) {
        if (tableSelector) tableSelector.destroy();
        $('#tableSelector').empty();

        $.ajax({
            url: ctrl, type: 'POST', data: {action: 'search_modal'}, dataType: 'json',
            success: function(response) {
                if (!response.success || !response.data || response.data.length === 0) return;
                
                const firstRow = response.data[0];
                const allKeys = Object.keys(firstRow);
                const priorityOrder = ['id', 'codigo', 'text', 'nombre', 'descripcion'];
                let selectedKeys = priorityOrder.filter(k => allKeys.includes(k));
                if (selectedKeys.length === 0) selectedKeys = allKeys.slice(0, 4);
                
                const columns = selectedKeys.map(key => ({ data: key, title: key.toUpperCase(), defaultContent: '' }));
                columns.push({ 
                    data: null, title: 'Acción', orderable: false,
                    render: function(rowData) {
                        let rowId = rowData['id'] || rowData['codigo'] || Object.values(rowData)[0];
                        let displayText = Object.values(rowData).slice(1,3).join(' - ');
                        return `<button class="btn btn-sm btn-success w-100" onclick="selectRow('${inputId}', '${rowId}', '${displayText}')">Elegir</button>`;
                    }
                });
                
                tableSelector = $('#tableSelector').DataTable({ data: response.data, columns: columns, pageLength: 10, responsive: true });
                selectorModal.show();
            }
        });
    }

    function selectRow(inputId, id, text) { $('#' + inputId).val(id); $('#text_' + inputId).val(text); selectorModal.hide(); }
    
    function openModal() { reset(); $('#mTitle').html('<i class="fas fa-plus me-2"></i> Nuevo Tipo de Movimiento'); modal.show(); }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').html('<i class="fas fa-edit me-2"></i> Editar Tipo de Movimiento'); 
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('.select2-auto, .select2-simple').val('').trigger('change'); 
        $('input[type="hidden"]').val(''); 
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) $(el).val(row[k]).trigger('change'); 
            if(document.getElementById('text_'+k)) $('#text_'+k).val("ID: " + row[k]); 
        }); 
    }

    async function save() { 
        if(!document.getElementById('form').checkValidity()) { document.getElementById('form').reportValidity(); return; }  
        const data = Object.fromEntries(new FormData($('#form')[0])); 
        data.action = data.id ? 'update' : 'create'; 
        
        try {
            const res = await fetch(API, { method:'POST', body: JSON.stringify(data) }); 
            const json = await res.json(); 
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado', timer:1500, showConfirmButton:false}); 
                if ($('#autoClose').is(':checked')) modal.hide(); else reset();
                table.ajax.reload(); 
            } else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Error de red', 'error'); } 
    }

    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true, confirmButtonColor: '#d33' }).then(async r => { 
            if(r.isConfirmed) { 
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); 
                table.ajax.reload(); 
            } 
        }); 
    }
</script>
</body>
</html>