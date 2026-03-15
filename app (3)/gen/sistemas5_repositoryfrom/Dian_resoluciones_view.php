<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Dian Resoluciones</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        :root {
            --primary-color: #6366f1; /* Indigo moderno */
            --primary-hover: #4f46e5;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-radius: 12px;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            padding-top: 1.5rem;
        }

        /* --- Card Styles --- */
        .main-card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            background: var(--card-bg);
            margin-bottom: 2rem;
            transition: transform 0.2s ease;
        }

        .card-header-custom {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem 2rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-icon {
            width: 48px;
            height: 48px;
            background: #e0e7ff;
            color: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-right: 1rem;
        }

        /* --- Buttons --- */
        .btn-primary-custom {
            background-color: var(--primary-color);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
            transition: all 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .dt-buttons .btn {
            border-radius: 8px !important;
            border: 1px solid #e2e8f0 !important;
            background: white !important;
            color: var(--text-muted) !important;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            padding: 0.4rem 0.8rem;
        }
        .dt-buttons .btn:hover {
            background: #f1f5f9 !important;
            color: var(--text-main) !important;
        }
        .dt-buttons .btn-excel {
            color: #10b981 !important;
            border-color: #d1fae5 !important;
            background: #ecfdf5 !important;
        }

        /* --- Table --- */
        #table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100% !important;
        }
        #table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        #table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.9rem;
        }
        #table tbody tr:hover {
            background-color: #f8fafc;
        }
        
        /* --- Modal & Form --- */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
        }
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), #4f46e5);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
            border-radius: 16px 16px 0 0;
        }
        .modal-title { font-weight: 600; font-size: 1.1rem; }
        .btn-close-white { filter: brightness(0) invert(1); }

        .form-section-title {
            color: var(--primary-color);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e0e7ff;
            margin-top: 1rem;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 0.4rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 0.6rem 0.8rem;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        
        /* Input Group Custom */
        .input-group-custom .btn {
            z-index: 0;
        }
        .input-group-custom .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
    </style>
</head>
<body class="p-3 p-md-4">

<div class="container-fluid">
    <div class="main-card">
        <div class="card-header-custom">
            <div class="d-flex align-items-center">
                <div class="page-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Dian Resoluciones</h4>
                    <small class="text-muted">Administración y control de numeración</small>
                </div>
            </div>
            <button class="btn btn-primary-custom text-white" onclick="openModal()">
                <i class="fas fa-plus me-2"></i> Nuevo Registro
            </button>
        </div>
        
        <div class="card-body p-4">
            <table id="table" class="table align-middle w-100 nowrap"></table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-white bg-opacity-25 p-2 rounded-circle">
                        <i class="fas fa-edit fa-fw"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="mTitle">Gestión de Registro</h5>
                        <small class="opacity-75" style="font-size: 0.8rem;">Complete los detalles de la resolución</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body bg-light p-4">
                <form id="form" class="needs-validation" onsubmit="return false;" novalidate>
                    <input type="hidden" id="id" name="id">

                    <div class="bg-white p-4 rounded-3 shadow-sm mb-4">
                        <h6 class="form-section-title"><i class="fas fa-info-circle me-2"></i>Información General</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Sucursal</label>
                                <div class="input-group input-group-custom">
                                    <input type='hidden' id='sucursal_id' name='sucursal_id'>
                                    <input type='text' class='form-control bg-white' id='text_sucursal_id' readonly placeholder='Seleccione una sucursal...' style="cursor: pointer;" onclick="openSelector('sucursales', 'sucursal_id', 'SucursalesController.php')">
                                    <button class="btn btn-outline-secondary bg-white text-primary border-start-0" type="button" onclick="openSelector('sucursales', 'sucursal_id', 'SucursalesController.php')">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary bg-white text-success" type="button" onclick="openQuickCreate('sucursales', 'sucursal_id', 'SucursalesController.php')">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tipo de Documento</label>
                                <select class="form-select" id="tipo_documento" name="tipo_documento">
                                    <option value="">Seleccione...</option>
                                    <option value="Factura">Factura Electrónica</option>
                                    <option value="POS">POS Electrónico</option>
                                    <option value="NotaCredito">Nota Crédito</option>
                                    <option value="NotaDebito">Nota Débito</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Número de Resolución</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-hashtag"></i></span>
                                    <input type="text" class="form-control" id="numero_resolucion" name="numero_resolucion" placeholder="Ej: 1876000...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Fecha Resolución</label>
                                <input type="date" class="form-control" id="fecha_resolucion" name="fecha_resolucion">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-danger">Fecha Vencimiento</label>
                                <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento">
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <h6 class="form-section-title"><i class="fas fa-sort-numeric-up me-2"></i>Numeración y Rangos</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Prefijo</label>
                                        <input type="text" class="form-control fw-bold text-uppercase" id="prefijo" name="prefijo" placeholder="Ej: SETT">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Rango Desde</label>
                                        <input type="number" class="form-control" id="rango_desde" name="rango_desde">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Rango Hasta</label>
                                        <input type="number" class="form-control" id="rango_hasta" name="rango_hasta">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Consecutivo Actual</label>
                                        <div class="progress" style="height: 5px; margin-bottom: 5px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 0%" id="progressBar"></div>
                                        </div>
                                        <input type="number" class="form-control border-success" id="consecutivo_actual" name="consecutivo_actual">
                                        <small class="text-muted">Este valor se actualiza automáticamente con la facturación.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <h6 class="form-section-title"><i class="fas fa-cogs me-2"></i>Configuración Técnica</h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Clave Técnica</label>
                                        <textarea class="form-control" id="clave_tecnica" name="clave_tecnica" rows="3" placeholder="Clave proporcionada por la DIAN" style="font-size: 0.8rem; font-family: monospace;"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Estado</label>
                                        <select class="form-select" id="estado" name="estado">
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
            
            <div class="modal-footer bg-white border-top-0 py-3">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoClose">
                        <label class="form-check-label text-muted small" for="autoClose">Cerrar al guardar</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light text-muted fw-medium px-4" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary-custom px-4" onclick="save()">
                            <i class="fas fa-save me-2"></i>Guardar Cambios
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelector" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title m-0"><i class="fas fa-search me-2"></i>Búsqueda Avanzada</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="bg-light p-3 border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-filter text-muted"></i></span>
                        <input type="text" id="selectorSearch" class="form-control border-start-0" placeholder="Escriba para buscar...">
                        <button class="btn btn-white border" onclick="refreshSelector()"><i class="fas fa-sync-alt text-primary"></i></button>
                    </div>
                </div>
                <div style="height: 400px; overflow-y: auto;" class="p-0">
                    <table id="tableSelector" class="table table-hover w-100 mb-0"></table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQuickCreate" tabindex="-1" style="z-index: 1070;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light border-bottom-0">
                <h6 class="modal-title fw-bold text-primary" id="qcTitle">Creación Rápida</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height: 550px;">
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
    const API = 'Dian_resolucionesController.php';
    let table, modal, selectorModal, tableSelector, qcModal;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');
        qcModal = new bootstrap.Modal('#modalQuickCreate');
        
        $('.select2-auto').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });

        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true, pageLength: 10,
            dom: '<"d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2"Bf>rt<"d-flex flex-wrap justify-content-between align-items-center mt-4"ip>',
            buttons: [
                { extend: 'excelHtml5', text: '<i class="fas fa-file-excel me-2"></i>Excel', className: 'btn btn-sm btn-excel shadow-sm' },
                { extend: 'print', text: '<i class="fas fa-print me-2"></i>Imprimir', className: 'btn btn-sm btn-light border shadow-sm' },
                { extend: 'copy', text: '<i class="far fa-copy"></i>', className: 'btn btn-sm btn-light border shadow-sm', titleAttr: 'Copiar' }
            ],
            ajax: { url: API, type: 'POST', data: d => { d.action = 'list'; return JSON.stringify(d); }, contentType: "application/json; charset=utf-8", dataSrc: j => j.success ? j.data : [] },
            columns: [
                { data: 'id', title: '#', width: '30px', className: 'fw-bold text-muted text-center' },
                { data: 'sucursal_id', title: 'Sucursal', render: (data) => `<span class="badge bg-light text-dark border"><i class="fas fa-store me-1 text-primary"></i> ${data}</span>` },
                { data: 'tipo_documento', title: 'Tipo Doc', className: 'fw-medium' },
                { data: 'numero_resolucion', title: 'N° Resolución' },
                { data: 'prefijo', title: 'Prefijo', className: 'text-center fw-bold text-primary' },
                { data: 'rango_desde', title: 'Desde', className: 'text-end font-monospace' },
                { data: 'rango_hasta', title: 'Hasta', className: 'text-end font-monospace' },
                { data: 'consecutivo_actual', title: 'Actual', className: 'text-end font-monospace fw-bold text-success' },
                { data: 'fecha_vencimiento', title: 'Vence', render: (data) => `<small class="text-danger"><i class="far fa-calendar me-1"></i>${data}</small>` },
                { data: 'estado', title: 'Estado', className: 'text-center', render: (data) => data == 1 ? '<span class="badge bg-success bg-opacity-10 text-success rounded-pill">Activo</span>' : '<span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Inactivo</span>' },
                { data: null, title: '', className: 'text-end', orderable: false, width: '80px', render: row => { 
                    const json = encodeURIComponent(JSON.stringify(row)); 
                    return `
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border-0 text-muted" type="button" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                        <ul class="dropdown-menu shadow border-0">
                            <li><a class="dropdown-item" href="#" onclick="editItem('${json}')"><i class="fas fa-edit me-2 text-primary"></i>Editar</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" onclick="deleteItem('${row.id}')"><i class="fas fa-trash-alt me-2"></i>Eliminar</a></li>
                        </ul>
                    </div>`; 
                }}
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });
    });

    // --- Lógica del Negocio (Manteniendo tu funcionalidad original) ---
    function openQuickCreate(targetTable, fieldId, ctrl) {
        $('#qcFrame').attr('src', 'about:blank');
        const url = targetTable.charAt(0).toUpperCase() + targetTable.slice(1) + '_view.php';
        $('#qcTitle').text('Crear nuevo registro: ' + targetTable);
        $('#qcFrame').attr('src', url);
        qcModal.show();
    }

    window.addEventListener('message', function(event) {
        if (event.data.type === 'quickCreateSuccess') {
            const { id, text, fieldId } = event.data;
            qcModal.hide();
            const newOption = new Option(text, id, true, true);
            $('#' + fieldId).append(newOption).trigger('change');
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Registro agregado', showConfirmButton: false, timer: 3000 });
        }
    });

    function openSelector(table, inputId, ctrl) {
        // (Tu lógica original de selector aquí - simplificada para el ejemplo visual, asegurate de copiar tu función completa si es compleja)
        if (tableSelector) tableSelector.destroy();
        $.ajax({
            url: ctrl, type: 'POST', data: {action: 'search_modal'}, dataType: 'json',
            success: function(response) {
                if (!response.success || !response.data) return Swal.fire('Error', 'Sin datos', 'error');
                // Lógica de columnas simplificada para no extender demasiado el código, usa la tuya si prefieres
                let cols = Object.keys(response.data[0]).slice(0,5).map(k => ({data: k, title: k.toUpperCase()}));
                cols.push({data:null, render: (d,t,r) => `<button class='btn btn-sm btn-primary' onclick="selectRow('${inputId}', '${r.id}', '${Object.values(r)[1]}')">Sel</button>`});
                
                tableSelector = $('#tableSelector').DataTable({
                    data: response.data, columns: cols, responsive: true, language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
                });
                selectorModal.show();
            }
        });
    }

    function selectRow(inputId, id, text) { $('#' + inputId).val(id); $('#text_' + inputId).val(text); selectorModal.hide(); }
    
    function openModal() { reset(); $('#mTitle').text('Nuevo Registro'); modal.show(); }
    
    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        fill(row); 
        $('#mTitle').text('Editar Resolución ' + (row.numero_resolucion || '')); 
        modal.show(); 
    }
    
    function reset() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('input[type="hidden"]').val(''); 
        // Reset barra de progreso visual si existiera
        $('#progressBar').css('width', '0%');
    }
    
    function fill(row) { 
        reset(); 
        Object.keys(row).forEach(k => { 
            const el = document.getElementById(k); 
            if(el) $(el).val(row[k]); 
            if(document.getElementById('text_'+k)) $('#text_'+k).val(row[k]); 
        });
        // Calculo visual de progreso (ejemplo)
        if(row.rango_hasta > 0 && row.consecutivo_actual > 0) {
            let pct = (row.consecutivo_actual / row.rango_hasta) * 100;
            $('#progressBar').css('width', pct + '%');
        }
    }
    
    async function save() { 
        if(!document.getElementById('form').checkValidity()) { 
            document.getElementById('form').classList.add('was-validated'); 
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
                table.ajax.reload(); 
            } else Swal.fire('Error', json.error, 'error'); 
        } catch(e) { Swal.fire('Error', 'Error de red', 'error'); } 
    }
    
    function deleteItem(id) { 
        Swal.fire({ title:'¿Eliminar registro?', text: "No podrás revertir esto", icon:'warning', showCancelButton:true, confirmButtonColor: '#ef4444', confirmButtonText: 'Sí, eliminar' }).then(async r => { 
            if(r.isConfirmed) { await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) }); table.ajax.reload(); } 
        }); 
    }
</script>
</body>
</html>