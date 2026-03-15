<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php'; // Asegúrate de que esta ruta sea correcta
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

// Si hay una acción AJAX, procesar
if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $res = ['success' => false, 'error' => 'Sin acción'];
        
        switch ($action) {
            case 'list':
                $start = isset($input['start']) ? (int)$input['start'] : 0;
                $length = isset($input['length']) ? (int)$input['length'] : 10;
                
                // Query para traer las preguntas y contar cuántas opciones tiene cada una
                $sql = "SELECT p.*, (SELECT COUNT(*) FROM opciones WHERE pregunta_id = p.id) as total_opciones 
                        FROM preguntas AS p LIMIT $start, $length";
                $data = $db->executeSQL($sql);
                
                $total = $db->executeSQL("SELECT COUNT(*) as count FROM preguntas");
                
                $res = [
                    'success' => true, 
                    'draw' => (int)($input['draw'] ?? 0), 
                    'recordsTotal' => $total['data'][0]['count'] ?? 0, 
                    'recordsFiltered' => $total['data'][0]['count'] ?? 0, 
                    'data' => $data['data'] ?? []
                ];
                break;

            case 'create':
                // 1. Extraer opciones y limpiar input
                $opciones = isset($input['opciones']) ? $input['opciones'] : [];
                unset($input['action'], $input['id'], $input['opciones']);
                
                // 2. Agregar fecha de creación manual (como es LONGTEXT según tu JSON)
                $input['fecha_creacion'] = date('H:i:s'); // o date('Y-m-d H:i:s')
                
                // 3. Insertar Pregunta
                $insert_res = $db->insert('preguntas', $input);
                
                // 4. Buscar el ID que se acaba de insertar (TRUCO VITAL)
                $pregunta_id = null;
                if (isset($insert_res['id'])) {
                    $pregunta_id = $insert_res['id'];
                } else {
                    // Si el controller no devuelve el ID, buscamos el último insertado
                    $last = $db->executeSQL("SELECT MAX(id) as last_id FROM preguntas");
                    $pregunta_id = $last['data'][0]['last_id'] ?? null;
                }

                // 5. Insertar Opciones
                if ($pregunta_id && $input['tipo'] === 'multiple') {
                    foreach ($opciones as $texto_opcion) {
                        if (trim($texto_opcion) !== '') {
                            $db->insert('opciones', [
                                'pregunta_id' => $pregunta_id,
                                'texto_opcion' => trim($texto_opcion)
                            ]);
                        }
                    }
                }
                $res = ['success' => true];
                break;

            case 'update':
                $id = $input['id'];
                $opciones = isset($input['opciones']) ? $input['opciones'] : [];
                unset($input['action'], $input['id'], $input['opciones']);
                
                // Actualizar la pregunta
                $res = $db->update('preguntas', ['id' => $id], $input);
                
                if ($res['success']) {
                    // Borrar todas las opciones viejas de esta pregunta
                    $db->delete('opciones', ['pregunta_id' => $id]);
                    
                    // Si el tipo es múltiple, insertar las nuevas opciones
                    if ($input['tipo'] === 'multiple') {
                        foreach ($opciones as $texto_opcion) {
                            if (trim($texto_opcion) !== '') {
                                $db->insert('opciones', [
                                    'pregunta_id' => $id,
                                    'texto_opcion' => trim($texto_opcion)
                                ]);
                            }
                        }
                    }
                }
                break;

            case 'delete':
                // Borrar primero las opciones para evitar errores de llave foránea
                $db->delete('opciones', ['pregunta_id' => $input['id']]);
                // Luego borrar la pregunta
                $res = $db->delete('preguntas', ['id' => $input['id']]);
                break;
                
            case 'get_opciones':
                $sql = "SELECT texto_opcion FROM opciones WHERE pregunta_id = " . (int)$input['pregunta_id'];
                $data = $db->executeSQL($sql);
                $res = ['success' => true, 'data' => $data['data'] ?? []];
                break;

            default:
                $res = ['success' => false, 'error' => 'Acción no válida'];
        }
        ob_clean();
        echo json_encode($res);
    } catch (Exception $e) {
        ob_clean();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
ob_end_clean();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Preguntas | Ganadería</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --primary-light: #e6f7ed;
            --primary-mid: #34c759;
            --primary-dark: #1a7f37;
            --primary-hover: #28a745;
            --bg-body: #f4f7f6;
            --text-dark: #1c1f23;
            --text-muted: #5c6670;
            --border-color: #d1d9e0;
        }
        
        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--text-dark); 
        }
        
        .main-card { 
            background: rgb(255, 255, 255); 
            border: 1px solid var(--border-color);
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
            overflow: hidden; 
        }
        
        .card-header-clean {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            background: #fff;
        }

        /* Botón estilo moderno */
        .btn-green { 
            background-color: var(--primary-mid); 
            color: white; 
            border:none; 
            font-weight: 600;
            padding: 0.7rem 1.5rem;
            border-radius: 12px;
            transition: all 0.2s;
        }
        .btn-green:hover { 
            background-color: var(--primary-hover); 
            color: white; 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 199, 89, 0.2);
        }

        /* Tabla estilizada */
        .table { 
            color: var(--text-dark); 
            border-color: var(--border-color);
            margin-bottom: 0;
        }
        .table thead th { 
            background: #fafbfc; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 0.05em;
            padding: 1.25rem 1rem;
            border-bottom: 2px solid var(--border-color);
        }
        .table tbody td { 
            padding: 1.25rem 1rem;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover { 
            background-color: var(--primary-light); 
        }

        /* Badges */
        .badge-type {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 8px;
            font-size: 0.8rem;
        }

        /* Modal */
        .modal-content { 
            border-radius: 24px; 
            border: 1px solid var(--border-color); 
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        .modal-header { 
            border-bottom: 1px solid var(--border-color); 
            padding: 1.5rem 2rem; 
            background: #fff;
        }
        .modal-header .modal-title { color: var(--text-dark); fw-bold; }
        .modal-body { padding: 2rem; background-color: #fafbfc; }
        .modal-footer { 
            border-top: 1px solid var(--border-color); 
            padding: 1.2rem 2rem; 
            background: #fff; 
        }

        /* Form Inputs */
        .form-label { font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--border-color);
            padding: 0.75rem 1rem;
            background: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-mid);
            box-shadow: 0 0 0 3px rgba(52, 199, 89, 0.1);
        }

        /* Panel Opciones */
        #panel_opciones .card {
            background: #fff;
            border-radius: 16px;
            border: 1px dashed var(--border-color);
        }
        .option-row { 
            background: #f4f7f6;
            padding: 10px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            border: 1px solid #e1e7eb;
        }
        
        /* DataTables Custom */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-mid) !important;
            border-color: var(--primary-mid) !important;
            color: white !important;
            border-radius: 8px;
        }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container-xl">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Gestor de Cuestionarios</h2>
            <p class="text-muted mb-0">Administra las preguntas y opciones de la base de datos de ganadería</p>
        </div>
        <button class="btn btn-green shadow-sm" onclick="openModal()">
            <i class="fas fa-plus me-2"></i> Crear Pregunta
        </button>
    </div>

    <div class="main-card">
        <div class="card-body p-0">
            <table id="table" class="table table-hover w-100 nowrap"></table>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mTitle"><i class="fas fa-edit me-2 text-success"></i> Configurar Pregunta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <form id="form" onsubmit="return false;">
                    <input type='hidden' id='id' name='id'>
                    
                    <div class="row g-4 mb-4">
                        <div class='col-md-8'>
                            <label class='form-label'>Texto de la pregunta</label>
                            <input type='text' class='form-control form-control-lg' id='texto_pregunta' name='texto_pregunta' placeholder="Escribe la pregunta aquí..." required>
                        </div>
                        <div class='col-md-4'>
                            <label class='form-label'>Tipo de respuesta</label>
                            <select class='form-select form-select-lg' id='tipo' name='tipo' onchange="toggleOpciones()" required>
                                <option value="si_no">Sí / No</option>
                                <option value="multiple">Selección Múltiple</option>
                            </select>
                        </div>
                    </div>

                    <div id="panel_opciones" style="display:none;">
                        <div class="card p-4">
                            <label class="form-label mb-3 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-list-ul me-2 text-success"></i>Opciones de respuesta</span>
                                <button type="button" class="btn btn-sm btn-outline-success" style="border-radius: 8px" onclick="agregarOpcionUi()">
                                    <i class="fas fa-plus me-1"></i> Añadir
                                </button>
                            </label>
                            <div id="lista_opciones_container"></div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light px-4" style="border-radius: 10px" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-green px-5" onclick="save()">
                    <i class="fas fa-save me-2"></i> Guardar Pregunta
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // IMPORTANTE: Asegúrate de que esto tenga el nombre del archivo donde estás pegando este código
    const API = window.location.pathname.split("/").pop(); 
    let table, modal;

    $(document).ready(() => {
        modal = new bootstrap.Modal('#modal');
        
        table = $('#table').DataTable({
            processing: true, serverSide: true, responsive: true,
            ajax: { 
                url: API, type: 'POST', 
                data: d => { d.action = 'list'; return JSON.stringify(d); }, 
                contentType: "application/json",
                dataSrc: j => j.success ? j.data : [] 
            },
            columns: [
                { data: 'id', title: 'ID', width: '60px', className: 'text-muted' },
                { 
                    data: 'texto_pregunta', 
                    title: 'Pregunta',
                    render: data => `<span class="fw-semibold text-dark">${data}</span>`
                },
                { 
                    data: 'tipo', 
                    title: 'Tipo',
                    render: data => {
                        const label = data === 'multiple' ? 'Múltiple' : 'Sí / No';
                        return `<span class="badge-type">${label}</span>`;
                    }
                },
                { 
                    data: null, title: 'Acciones', className: 'text-end', orderable: false, width: '120px',
                    render: row => { 
                        const json = encodeURIComponent(JSON.stringify(row)); 
                        return `
                            <button class='btn btn-sm btn-light text-success me-1' style="border-radius: 8px" onclick="editItem('${json}')"><i class='fas fa-pen'></i></button>
                            <button class='btn btn-sm btn-light text-danger' style="border-radius: 8px" onclick="deleteItem('${row.id}')"><i class='fas fa-trash'></i></button>
                        `; 
                    } 
                }
            ],
            language: { url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json" },
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
            }
        });
    });

    function toggleOpciones() {
        if ($('#tipo').val() === 'multiple') {
            $('#panel_opciones').slideDown();
            if ($('#lista_opciones_container').children().length === 0) {
                agregarOpcionUi();
            }
        } else {
            $('#panel_opciones').slideUp();
        }
    }

    function agregarOpcionUi(valor = '') {
        const html = `
            <div class="option-row d-flex align-items-center">
                <i class="far fa-circle text-muted me-3"></i>
                <input type="text" class="form-control" name="opciones[]" value="${valor}" placeholder="Escribe una opción..." required>
                <button type="button" class="btn btn-link text-danger ms-2 p-0" onclick="$(this).parent().remove()">
                    <i class="fas fa-times-circle fa-lg"></i>
                </button>
            </div>
        `;
        $('#lista_opciones_container').append(html);
    }

    function openModal() { 
        $('#form')[0].reset(); 
        $('#id').val(''); 
        $('#lista_opciones_container').empty();
        toggleOpciones();
        $('#mTitle').html('<i class="fas fa-plus me-2 text-success"></i> Nueva Pregunta'); 
        modal.show(); 
    }

    async function editItem(str) { 
        const row = JSON.parse(decodeURIComponent(str)); 
        $('#form')[0].reset();
        $('#lista_opciones_container').empty();
        
        $('#id').val(row.id);
        $('#texto_pregunta').val(row.texto_pregunta);
        $('#tipo').val(row.tipo).trigger('change');
        
        $('#mTitle').html('<i class="fas fa-pen me-2 text-success"></i> Editar Pregunta'); 
        
        if(row.tipo === 'multiple') {
            try {
                const res = await fetch(API, { 
                    method:'POST', 
                    body: JSON.stringify({ action: 'get_opciones', pregunta_id: row.id }),
                    headers: {'Content-Type': 'application/json'}
                });
                const json = await res.json();
                
                if(json.success && json.data.length > 0) {
                    json.data.forEach(opc => agregarOpcionUi(opc.texto_opcion));
                }
            } catch(e) {}
        }
        
        modal.show(); 
    }

    async function save() { 
        if(!document.getElementById('form').checkValidity()) { 
            document.getElementById('form').reportValidity(); 
            return; 
        }  
        
        const data = {
            id: $('#id').val(),
            texto_pregunta: $('#texto_pregunta').val(),
            tipo: $('#tipo').val(),
            action: $('#id').val() ? 'update' : 'create',
            opciones: []
        };

        if(data.tipo === 'multiple') {
            $('input[name="opciones[]"]').each(function() {
                if($(this).val().trim() !== '') data.opciones.push($(this).val());
            });
            if(data.opciones.length === 0) {
                Swal.fire('Atención', 'Debes añadir al menos una opción para el tipo múltiple.', 'warning');
                return;
            }
        }

        try {
            const res = await fetch(API, { 
                method: 'POST', 
                body: JSON.stringify(data),
                headers: {'Content-Type': 'application/json'}
            });
            const json = await res.json();
            
            if(json.success) { 
                Swal.fire({icon:'success', title:'Guardado correctamente', timer:1500, showConfirmButton:false, customClass: { popup: 'rounded-24' } }); 
                modal.hide(); 
                table.ajax.reload(); 
            } else {
                Swal.fire('Error', json.error, 'error'); 
            }
        } catch(e) { 
            Swal.fire('Error', 'Error de conexión', 'error'); 
        } 
    }

    function deleteItem(id) { 
        Swal.fire({ 
            title:'¿Eliminar pregunta?', 
            text: 'Se borrarán también las opciones asociadas.',
            icon:'warning', 
            showCancelButton:true, 
            confirmButtonColor: '#1a7f37',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            customClass: { popup: 'rounded-24' }
        }).then(async r => { 
            if(r.isConfirmed) { 
                const res = await fetch(API, { 
                    method:'POST', body: JSON.stringify({ action: 'delete', id }), headers: {'Content-Type': 'application/json'}
                }); 
                const json = await res.json();
                if(json.success) {
                    table.ajax.reload(); 
                    Swal.fire({ title: 'Eliminado', icon: 'success', timer: 1000, showConfirmButton: false, customClass: { popup: 'rounded-24' } });
                } else {
                    Swal.fire('Error', 'No se pudo eliminar', 'error');
                }
            } 
        }); 
    }
</script>
</body>
</html>