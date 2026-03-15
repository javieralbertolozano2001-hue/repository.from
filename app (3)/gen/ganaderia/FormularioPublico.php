<?php
// ==========================================
// API - CONTROLADOR (PHP)
// ==========================================
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php'; // Ajusta esta ruta a tu proyecto real
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $res = ['success' => false, 'error' => 'Sin acción'];
        
        switch ($action) {
            case 'get_formulario_vivo':
                // Traemos TODAS las preguntas creadas por el admin
                $preguntas = $db->executeSQL("SELECT id, texto_pregunta, tipo FROM preguntas ORDER BY id ASC");
                $formulario = [];

                if(isset($preguntas['data']) && is_array($preguntas['data'])) {
                    foreach ($preguntas['data'] as $p) {
                        $pregunta = [
                            'id' => $p['id'],
                            'texto' => $p['texto_pregunta'],
                            'tipo' => $p['tipo'],
                            'opciones' => []
                        ];
                        
                        // Si es múltiple, buscamos sus opciones
                        if ($p['tipo'] === 'multiple') {
                            $opciones = $db->executeSQL("SELECT id, texto_opcion FROM opciones WHERE pregunta_id = " . (int)$p['id']);
                            if(isset($opciones['data'])) {
                                $pregunta['opciones'] = $opciones['data'];
                            }
                        }
                        $formulario[] = $pregunta;
                    }
                }
                $res = ['success' => true, 'data' => $formulario];
                break;

            case 'guardar_respuesta_viva':
                $usuario_id = 1; // Aquí pondrías el ID del usuario logueado
                
                $datos_respuesta = [
                    'usuario_id' => $usuario_id,
                    'pregunta_id' => $input['pregunta_id'],
                    'fecha_respuesta' => date('H:i:s')
                ];

                // Si se acabó el tiempo y mandó vacío, guardamos como "Sin respuesta"
                if (empty($input['valor'])) {
                    $datos_respuesta['respuesta_texto'] = 'Tiempo agotado';
                } else if ($input['tipo'] === 'multiple') {
                    $datos_respuesta['opcion_id'] = $input['valor'];
                } else {
                    $datos_respuesta['respuesta_texto'] = $input['valor'];
                }

                $db->insert('respuestas', $datos_respuesta);
                
                $res = ['success' => true];
                break;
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
    <title>Cuestionario en Vivo</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --primary-green: #34c759; 
            --bg-soft: #f4f7f6; 
            --dark-text: #1c1f23;
        }
        body { 
            background-color: var(--bg-soft); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--dark-text);
            padding-top: 5vh;
        }
        
        .main-container { max-width: 650px; margin: 0 auto; }

        /* Pantalla de Espera */
        #pantalla-espera { text-align: center; padding: 50px 20px; display: none; }
        
        /* Tarjeta de Pregunta */
        .question-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            border: 1px solid rgba(52, 199, 89, 0.2);
            position: relative;
            display: none;
        }

        .pregunta-texto { font-size: 1.4rem; font-weight: 700; margin-bottom: 25px; }

        /* Opciones */
        .form-check {
            border: 2px solid #e1e7eb;
            border-radius: 12px;
            padding: 15px 15px 15px 45px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .form-check:hover { border-color: var(--primary-green); background: #f0fdf4; }
        .form-check-input { width: 1.2em; height: 1.2em; cursor: pointer; }
        .form-check-input:checked { background-color: var(--primary-green); border-color: var(--primary-green); }
        .form-check-label { width: 100%; cursor: pointer; font-weight: 600; }

        /* Timer de progreso */
        .timer-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 15px; font-weight: 700; color: #5c6670;
        }
        .progress { height: 8px; border-radius: 10px; margin-bottom: 30px; background: #e1e7eb; }
        .progress-bar { background-color: var(--primary-green); transition: width 1s linear; }
        .timer-alert { background-color: #dc3545 !important; } /* Rojo cuando queda poco tiempo */

        .btn-green { 
            background-color: var(--primary-green); color: white; border: none; 
            font-weight: 600; padding: 12px 30px; border-radius: 10px; width: 100%;
        }
        .btn-green:hover { background-color: #28a745; color: white; }
    </style>
</head>
<body>

<div class="container main-container">
    
    <div id="pantalla-carga" class="text-center p-5">
        <div class="spinner-border text-success" role="status"></div>
        <p class="mt-3 fw-bold text-muted">Conectando con el evento en vivo...</p>
    </div>

    <div id="pantalla-espera">
        <i class="fas fa-satellite-dish fa-4x text-success mb-4" style="animation: pulse 2s infinite;"></i>
        <h3 class="fw-bold">Al día con las preguntas</h3>
        <p class="text-muted">Si el administrador crea una nueva pregunta, aparecerá aquí automáticamente. No cierres esta ventana.</p>
    </div>

    <div id="pantalla-pregunta" class="question-card">
        <div class="timer-header">
            <span id="indicador-pendientes" class="badge bg-light text-success border">Pregunta en vivo</span>
            <span class="text-success"><i class="fas fa-clock me-1"></i> <span id="tiempo-texto">02:00</span></span>
        </div>
        
        <div class="progress">
            <div id="barra-tiempo" class="progress-bar" role="progressbar" style="width: 100%;"></div>
        </div>

        <form id="form-respuesta" onsubmit="enviarRespuesta(event)">
            <h4 class="pregunta-texto" id="texto-pregunta">Cargando...</h4>
            
            <div id="contenedor-opciones" class="mb-4">
                </div>

            <button type="submit" class="btn btn-green shadow-sm" id="btn-enviar">
                Siguiente Pregunta <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const API_URL = window.location.pathname.split("/").pop(); 
    
    // Memoria local del navegador para saber cuáles preguntas ya respondió el usuario
    let respondidas = JSON.parse(localStorage.getItem('respondidas_ganaderia')) || [];
    let colaPreguntas = []; // Preguntas que llegaron y aún no responde
    let preguntaActual = null;
    let isAnswering = false; // ¿Está viendo una pregunta ahora mismo?
    
    let timerInterval;
    let tiempoRestante = 120; // 2 minutos

    $(document).ready(() => {
        // Primera carga
        buscarNuevasPreguntas();
        
        // Polling: Preguntar al servidor cada 3 segundos si hay preguntas nuevas
        setInterval(buscarNuevasPreguntas, 3000);
    });

    async function buscarNuevasPreguntas() {
        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_formulario_vivo' })
            });
            const json = await res.json();

            if (json.success) {
                const todasLasPreguntas = json.data;
                
                // Filtrar las preguntas que NO están en el array de "respondidas" y que tampoco están en la "cola"
                todasLasPreguntas.forEach(p => {
                    const yaRespondida = respondidas.includes(p.id);
                    const yaEnCola = colaPreguntas.some(q => q.id === p.id);
                    
                    if (!yaRespondida && !yaEnCola && (!preguntaActual || preguntaActual.id !== p.id)) {
                        colaPreguntas.push(p); // Añadir a la lista de espera
                    }
                });

                revisarCola(); // Ver si hay que mostrar algo
            }
        } catch (e) { console.error("Error buscando preguntas", e); }
    }

    function revisarCola() {
        $('#pantalla-carga').hide();

        if (isAnswering) return; // Si está respondiendo, lo dejamos tranquilo

        if (colaPreguntas.length > 0) {
            // Sacamos la primera pregunta de la cola
            preguntaActual = colaPreguntas.shift();
            mostrarPregunta(preguntaActual);
        } else {
            // Si la cola está vacía, mostramos la pantalla de espera
            $('#pantalla-pregunta').hide();
            $('#pantalla-espera').fadeIn();
        }
    }

    function mostrarPregunta(p) {
        isAnswering = true;
        $('#pantalla-espera').hide();
        
        $('#texto-pregunta').text(p.texto);
        const contenedor = $('#contenedor-opciones');
        contenedor.empty();

        // Generar Opciones HTML
        if (p.tipo === 'si_no') {
            contenedor.append(`
                <label class="form-check">
                    <input class="form-check-input" type="radio" name="respuesta" value="Si" required>
                    <span class="form-check-label">Sí</span>
                </label>
                <label class="form-check">
                    <input class="form-check-input" type="radio" name="respuesta" value="No" required>
                    <span class="form-check-label">No</span>
                </label>
            `);
        } else {
            if (p.opciones.length > 0) {
                p.opciones.forEach(opt => {
                    contenedor.append(`
                        <label class="form-check">
                            <input class="form-check-input" type="radio" name="respuesta" value="${opt.id}" required>
                            <span class="form-check-label">${opt.texto_opcion}</span>
                        </label>
                    `);
                });
            } else {
                contenedor.append(`<p class="text-danger">Esta pregunta no tiene opciones configuradas por el admin.</p>`);
                // Si no tiene opciones, permitimos que pase vacía para que no se quede bloqueado
                contenedor.append(`<input type="hidden" name="respuesta" value="Sin opciones">`);
            }
        }

        // Si hay más en cola, lo indicamos
        if(colaPreguntas.length > 0) {
            $('#indicador-pendientes').text(`+${colaPreguntas.length} preguntas en fila`);
        } else {
            $('#indicador-pendientes').text(`Última pregunta`);
        }

        $('#pantalla-pregunta').fadeIn();
        iniciarCronometro();
    }

    function iniciarCronometro() {
        clearInterval(timerInterval);
        tiempoRestante = 120;
        actualizarUI_Cronometro();

        timerInterval = setInterval(() => {
            tiempoRestante--;
            actualizarUI_Cronometro();

            if (tiempoRestante <= 0) {
                clearInterval(timerInterval);
                Swal.fire({ title: 'Tiempo Agotado', text: 'Pasando a la siguiente pregunta...', icon: 'info', timer: 2000, showConfirmButton: false });
                
                // Procesar como "vacío" por tiempo agotado
                procesarEnvio('');
            }
        }, 1000);
    }

    function actualizarUI_Cronometro() {
        const min = Math.floor(tiempoRestante / 60).toString().padStart(2, '0');
        const sec = (tiempoRestante % 60).toString().padStart(2, '0');
        $('#tiempo-texto').text(`${min}:${sec}`);
        
        const porcentaje = (tiempoRestante / 120) * 100;
        $('#barra-tiempo').css('width', porcentaje + '%');

        if (tiempoRestante <= 15) {
            $('#barra-tiempo').addClass('timer-alert');
            $('#tiempo-texto').addClass('text-danger').removeClass('text-success');
        } else {
            $('#barra-tiempo').removeClass('timer-alert');
            $('#tiempo-texto').removeClass('text-danger').addClass('text-success');
        }
    }

    async function enviarRespuesta(e) {
        e.preventDefault();
        
        // Obtener el valor seleccionado
        const formData = new FormData(e.target);
        const valorRespuesta = formData.get('respuesta');
        
        procesarEnvio(valorRespuesta);
    }

    async function procesarEnvio(valor) {
        clearInterval(timerInterval);
        $('#btn-enviar').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        const data = {
            action: 'guardar_respuesta_viva',
            pregunta_id: preguntaActual.id,
            tipo: preguntaActual.tipo,
            valor: valor // Puede ser texto o ID de la opción
        };

        try {
            await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            // Guardar en memoria que ya respondió esta pregunta
            respondidas.push(preguntaActual.id);
            localStorage.setItem('respondidas_ganaderia', JSON.stringify(respondidas));

        } catch (error) { console.error("Error al guardar", error); }

        // Restablecer vista
        $('#btn-enviar').prop('disabled', false).html('Siguiente Pregunta <i class="fas fa-arrow-right ms-2"></i>');
        preguntaActual = null;
        isAnswering = false;

        // Revisar si hay más preguntas inmediatamente
        revisarCola();
    }
</script>

</body>
</html>