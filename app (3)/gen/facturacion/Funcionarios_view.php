<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Funcionarios</title>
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
        <h5 class="mb-0 fw-bold"><i class="fas fa-table text-primary me-2"></i> Funcionarios</h5>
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
    <label class='form-label fw-bold'>TerceroFuncionario </label>

                    <div class='input-group'>
                        <input type='hidden' id='TerceroFuncionario' name='TerceroFuncionario' >
                        <input type='text' class='form-control bg-white' id='text_TerceroFuncionario' readonly placeholder='Buscar...'>
                        <button class='btn btn-primary' type='button' onclick="openSelector('TerceroFuncionario', 'TerceroFuncionario', 'TerceroFuncionarioController.php')">
                            <i class='fas fa-search'></i>
                        </button>
                    </div></div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>FuncionariosPerfiles </label>
    <select class='form-select select2-simple' id='FuncionariosPerfiles' name='FuncionariosPerfiles' style='width:100%' >
        <option value=''>- Seleccione -</option>
    </select>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>LONG </label>
    <input type='text' class='form-control' id='LONG' name='LONG' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Contraseña </label>
    <input type='text' class='form-control' id='Contraseña' name='Contraseña' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Caduca </label>
    <input type='date' class='form-control' id='Caduca' name='Caduca' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>TipoPerfiles </label>

                    <div class='input-group'>
                        <input type='hidden' id='TipoPerfiles' name='TipoPerfiles' >
                        <input type='text' class='form-control bg-white' id='text_TipoPerfiles' readonly placeholder='Buscar...'>
                        <button class='btn btn-primary' type='button' onclick="openSelector('TipoPerfiles', 'TipoPerfiles', 'TipoPerfilesController.php')">
                            <i class='fas fa-search'></i>
                        </button>
                    </div></div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>FuncionariosDependencia </label>
    <select class='form-select select2-simple' id='FuncionariosDependencia' name='FuncionariosDependencia' style='width:100%' >
        <option value=''>- Seleccione -</option>
    </select>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Observacion </label>
    <input type='text' class='form-control' id='Observacion' name='Observacion' >
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Estado </label>
    <div class='form-check form-switch pt-2'><input class='form-check-input' type='checkbox' id='Estado' name='Estado' value='1'></div>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Nomina </label>
    <div class='form-check form-switch pt-2'><input class='form-check-input' type='checkbox' id='Nomina' name='Nomina' value='1'></div>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Firma </label>
    <div class='border rounded p-2 text-center'>
        <canvas id='cnv_Firma' width='300' height='100' class='bg-white border mb-1 w-100'></canvas>
        <button type='button' class='btn btn-xs btn-link text-danger w-100' onclick='window.pad_Firma.clear()'>Limpiar</button>
        <input type='hidden' id='Firma' name='Firma'>
    </div>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>FOTOFirma </label>
    <div class='text-center border p-2 rounded'>
        <img id='prev_FOTOFirma' src='https://via.placeholder.com/100?text=Foto' class='img-fluid mb-2 rounded' style='max-height:80px'>
        <input type='file' class='form-control form-control-sm' accept='image/*' onchange="toBase64(this, 'FOTOFirma', 'img')" >
        <input type='hidden' id='FOTOFirma' name='FOTOFirma'>
    </div>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>Foto </label>
    <div class='text-center border p-2 rounded'>
        <img id='prev_Foto' src='https://via.placeholder.com/100?text=Foto' class='img-fluid mb-2 rounded' style='max-height:80px'>
        <input type='file' class='form-control form-control-sm' accept='image/*' onchange="toBase64(this, 'Foto', 'img')" >
        <input type='hidden' id='Foto' name='Foto'>
    </div>
</div>
<div class='col-md-6 mb-3'>
    <label class='form-label fw-bold'>PerfilFuncionario </label>
    <select class='form-select select2-simple' id='PerfilFuncionario' name='PerfilFuncionario' style='width:100%' >
        <option value=''>- Seleccione -</option>
    </select>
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
    const API = 'FuncionariosController.php';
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
            columns: [ { data: 'id', title: 'ID', width: '30px' },
{ data: 'TerceroFuncionario', title: 'TerceroFuncionario', defaultContent: '' },
{ data: 'FuncionariosPerfiles', title: 'FuncionariosPerfiles', defaultContent: '' },
{ data: 'LONG', title: 'LONG', defaultContent: '' },
{ data: 'Contraseña', title: 'Contraseña', defaultContent: '' },
{ data: 'Caduca', title: 'Caduca', defaultContent: '' },
{ data: 'TipoPerfiles', title: 'TipoPerfiles', defaultContent: '' },
{ data: 'FuncionariosDependencia', title: 'FuncionariosDependencia', defaultContent: '' },
{ data: 'Observacion', title: 'Observacion', defaultContent: '' },
{ data: 'Estado', title: 'Estado', defaultContent: '' },
{ data: 'Nomina', title: 'Nomina', defaultContent: '' },
{ data: 'Firma', title: 'Firma', render: d => d ? '<i class="fas fa-pen-nib text-success"></i>' : '-' },
{ data: 'FOTOFirma', title: 'FOTOFirma', render: d => d ? `<img src='${d}' height='30' class='rounded'>` : '' },
{ data: 'Foto', title: 'Foto', render: d => d ? `<img src='${d}' height='30' class='rounded'>` : '' },
{ data: 'PerfilFuncionario', title: 'PerfilFuncionario', defaultContent: '' },
{
            data: null, title: 'ACCIONES', className: 'text-end', orderable: false, width: '100px',
            render: row => {
                const json = encodeURIComponent(JSON.stringify(row));
                return `<div class='btn-group'>
                    <button class='btn btn-sm btn-outline-primary' onclick="editItem('${json}')"><i class='fas fa-edit'></i></button>
                    <button class='btn btn-sm btn-outline-danger' onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button>
                </div>`;
            }
        } ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" }
        });

        
        window.pad_Firma = new SignaturePad(document.getElementById('cnv_Firma'));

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
                else if(el.type === 'password') el.required = false; // No obligar pass al editar
                else $(el).val(row[k]).trigger('change');
            }
            if(document.getElementById('text_'+k)) {
                $('#text_'+k).val("ID: " + row[k]); 
            }
            // Preview imagenes
            if(document.getElementById('prev_'+k)) {
                $('#prev_'+k).attr('src', row[k] || 'https://via.placeholder.com/100?text=Foto');
            }
        });
    }

    async function save() {
        // Validación HTML5
        if(!document.getElementById('form').checkValidity()) {
            document.getElementById('form').reportValidity();
            return;
        }

        if(!window.pad_Firma.isEmpty()) $('#Firma').val(window.pad_Firma.toDataURL());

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