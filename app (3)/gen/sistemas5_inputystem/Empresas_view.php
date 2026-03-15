<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Empresas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>.select2-container{width:100%!important} .modal-body{max-height:75vh;overflow-y:auto;}</style>
</head>
<body class="bg-light p-3">

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="fas fa-table text-primary me-2"></i> Empresas</h5>
        <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-plus me-2"></i>Nuevo</button>
    </div>
    <div class="card-body">
        <table id="table" class="table table-hover w-100"></table>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="mTitle">Registro</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form" class="row" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Nombre </label>
    <input type='text' class='form-control' id='Nombre' name='Nombre' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Nit </label>
    <input type='text' class='form-control' id='Nit' name='Nit' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Direccion </label>
    <input type='text' class='form-control' id='Direccion' name='Direccion' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Telefono </label>
    <input type='text' class='form-control' id='Telefono' name='Telefono' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Celular </label>
    <input type='text' class='form-control' id='celular' name='celular' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Logo </label>
    <input type='text' class='form-control' id='Logo' name='Logo' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Eslogan </label>
    <input type='text' class='form-control' id='Eslogan' name='Eslogan' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Estado </label>
    <input type='text' class='form-control' id='Estado' name='Estado' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorprincipal </label>
    <input type='text' class='form-control' id='Colorprincipal' name='Colorprincipal' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorletras </label>
    <input type='text' class='form-control' id='Colorletras' name='Colorletras' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorfondo </label>
    <input type='text' class='form-control' id='Colorfondo' name='Colorfondo' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>ColorSegundario </label>
    <input type='text' class='form-control' id='ColorSegundario' name='ColorSegundario' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorbotones </label>
    <input type='text' class='form-control' id='Colorbotones' name='Colorbotones' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorpiepagina </label>
    <input type='text' class='form-control' id='Colorpiepagina' name='Colorpiepagina' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Colorletrapie </label>
    <input type='text' class='form-control' id='Colorletrapie' name='Colorletrapie' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Created at </label>
    <input type='time' class='form-control' id='created_at' name='created_at' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Updated at </label>
    <input type='time' class='form-control' id='updated_at' name='updated_at' >
</div>

                    </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="save()">Guardar Datos</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelector" tabindex="-1" style="z-index: 1060;">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title">Seleccionar</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table id="tableSelector" class="table table-hover table-sm w-100 mb-0"></table>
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
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
    const API = 'EmpresasController.php';
    let table, modal, selectorModal, tableSelector;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        selectorModal = new bootstrap.Modal('#modalSelector');

        $('.select2-auto, .select2-simple').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal') });

        table = $('#table').DataTable({
            processing: true, serverSide: true,
            ajax: { 
                url: API, type: 'POST', 
                data: d => { d.action = 'list'; return JSON.stringify(d); },
                contentType: "application/json; charset=utf-8",
                dataSrc: j => j.success ? j.data : [] 
            },
            columns: [ 
                // MARKER_COLUMNS_START
{ data: 'id', title: 'ID', width: '30px' },
{ data: 'Nombre', title: 'Nombre', defaultContent: '' },
{ data: 'Nit', title: 'Nit', defaultContent: '' },
{ data: 'Direccion', title: 'Direccion', defaultContent: '' },
{ data: 'Telefono', title: 'Telefono', defaultContent: '' },
{ data: 'celular', title: 'Celular', defaultContent: '' },
{ data: 'Logo', title: 'Logo', defaultContent: '' },
{ data: 'Eslogan', title: 'Eslogan', defaultContent: '' },
{ data: 'Estado', title: 'Estado', defaultContent: '' },
{ data: 'Colorprincipal', title: 'Colorprincipal', defaultContent: '' },
{ data: 'Colorletras', title: 'Colorletras', defaultContent: '' },
{ data: 'Colorfondo', title: 'Colorfondo', defaultContent: '' },
{ data: 'ColorSegundario', title: 'ColorSegundario', defaultContent: '' },
{ data: 'Colorbotones', title: 'Colorbotones', defaultContent: '' },
{ data: 'Colorpiepagina', title: 'Colorpiepagina', defaultContent: '' },
{ data: 'Colorletrapie', title: 'Colorletrapie', defaultContent: '' },
{ data: 'created_at', title: 'Created at', defaultContent: '' },
{ data: 'updated_at', title: 'Updated at', defaultContent: '' },
{ data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px', render: row => { const json = encodeURIComponent(JSON.stringify(row)); return `<div class='btn-group'><button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'> </i></button><button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button>
        <button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button>
        
        </div>`; } }
// MARKER_COLUMNS_END
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });

        
        
    });

    function openSelector(table, inputId, ctrl) {
        if (tableSelector) tableSelector.destroy();
        tableSelector = $('#tableSelector').DataTable({
            ajax: { url: ctrl, type: 'POST', data: {action: 'options'}, dataSrc: j => j.success ? j.data : [] },
            columns: [
                { data: 'id', title: 'ID' },
                { data: 'text', title: 'Descripción' },
                { data: null, title: '...', className:'text-end', render: row => 
                    `<button class="btn btn-sm btn-success" onclick="selectRow('${inputId}', '${row.id}', '${row.text}')"><i class="fas fa-check"></i></button>` 
                }
            ],
            pageLength: 8, lengthChange: false
        });
        selectorModal.show();
    }

    function selectRow(inputId, id, text) {
        $('#' + inputId).val(id);
        $('#text_' + inputId).val(text);
        selectorModal.hide();
    }

    async function loadOptions(ctrl, id) {
        const res = await fetch(ctrl, { method:'POST', body: JSON.stringify({action:'options'}) });
        const json = await res.json();
        let html = '<option value="">Seleccione...</option>';
        if(json.data) json.data.forEach(o => html += `<option value="${o.id}">${o.text}</option>`);
        $('#'+id).html(html).trigger('change');
    }

    function openModal() { reset(); $('#mTitle').text('Nuevo Registro'); modal.show(); }

    function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str));
        fill(row); 
        $('#mTitle').text('Editar Registro');
        modal.show(); 
    }

    function reset() {
        $('#form')[0].reset();
        $('#id').val('');
        $('.select2-auto, .select2-simple').val('').trigger('change');
        $('input[type="hidden"]').val('');
        $('img[id^="prev_"]').attr('src', 'https://via.placeholder.com/100?text=Foto');
        $('canvas').each((i,c) => { const p = window['pad_'+c.id.replace('cnv_','')]; if(p) p.clear(); });
        
        // Reset password fields required attr
        $('input[type="password"]').prop('required', true); 
    }

    function fill(row) {
        reset();
        Object.keys(row).forEach(k => {
            const el = document.getElementById(k);
            if(el) {
                if(el.type === 'checkbox') el.checked = (row[k] == 1);
                else if(el.type === 'password') el.required = false; 
                else $(el).val(row[k]).trigger('change');
            }
            if(document.getElementById('text_'+k)) {
                $('#text_'+k).val("ID: " + row[k]); 
            }
            if(document.getElementById('prev_'+k)) {
                $('#prev_'+k).attr('src', row[k] || 'https://via.placeholder.com/100?text=Foto');
            }
        });
    }

    async function save() {
        if(!document.getElementById('form').checkValidity()) {
            document.getElementById('form').reportValidity();
            return;
        }

        
        const data = Object.fromEntries(new FormData($('#form')[0]));
        data.action = data.id ? 'update' : 'create';
        
        const res = await fetch(API, { method:'POST', body: JSON.stringify(data) });
        const json = await res.json();
        if(json.success) {
            Swal.fire({icon:'success', title:'Guardado', timer:800, showConfirmButton:false});
            modal.hide(); table.ajax.reload();
        } else Swal.fire('Error', json.error, 'error');
    }

    function deleteItem(id) {
        Swal.fire({ title:'¿Eliminar?', icon:'warning', showCancelButton:true }).then(async r => {
            if(r.isConfirmed) {
                await fetch(API, { method:'POST', body: JSON.stringify({action:'delete', id}) });
                table.ajax.reload();
            }
        });
    }

    function toBase64(input, id, type) {
        if(input.files[0]) {
            const r = new FileReader();
            r.onload = e => {
                $('#'+id).val(e.target.result);
                if(type==='img') $('#prev_'+id).attr('src', e.target.result);
                if(type==='file') $('#info_'+id).text('Archivo cargado: ' + input.files[0].name);
            };
            r.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>