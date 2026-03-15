<?php
// ==========================================
// API - CONTROLADOR (PHP)
// ==========================================
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php'; 
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        if ($action === 'get_usuarios_activos') {
            // Buscamos SOLO a los usuarios con estado Activo
            $sql = "SELECT numero_documento as id, nombre FROM usuarios WHERE LOWER(TRIM(estados)) IN ('activo', 'activa', '1', 'si', 'true', 'a')";
            $data = $db->executeSQL($sql);
            
            if (!isset($data['data'])) {
                throw new Exception("Error al leer la base de datos.");
            }

            echo json_encode([
                'success' => true, 
                'usuarios' => $data['data']
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Acción desconocida']);
        }
    } catch (Exception $e) {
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
    <title>Sorteo Premium | Ganadería</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-dark: #1a0b2e;
            --bg-light: #30194d;
            --gold: #ffd700;
            --gold-dark: #ccac00;
            --text-color: #f8fafc;
        }

        body {
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at top, var(--bg-light) 0%, var(--bg-dark) 100%);
            color: var(--text-color);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* SE CAMBIÓ overflow: hidden A auto PARA PERMITIR SCROLL */
            overflow-x: hidden;
            overflow-y: auto;
            padding: 3rem 0; /* Espaciado arriba y abajo para el scroll */
        }

        /* Envoltura general flex para alinear ruleta y botones */
        #roulette-wrapper {
            /* Se activará desde JS como 'flex' */
            align-items: center;
            justify-content: center;
            gap: 50px; /* Espacio entre la ruleta y los botones */
            flex-wrap: wrap; /* Permite que los botones bajen en móviles */
            margin-top: 30px;
        }

        .roulette-container {
            position: relative;
            width: 450px;
            height: 450px;
            /* Se quitó el margin: 0 auto; estricto para que flex lo centre mejor */
        }

        .wheel-wrapper {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            box-shadow: 0 0 50px rgba(255, 215, 0, 0.2), inset 0 0 20px rgba(0,0,0,0.5);
            border: 10px solid var(--gold);
            background: #fff;
            overflow: hidden;
            position: relative;
        }

        #wheel-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }

        .arrow-pointer {
            position: absolute;
            top: 50%;
            right: -35px;
            transform: translateY(-50%);
            width: 0; 
            height: 0; 
            border-top: 30px solid transparent;
            border-bottom: 30px solid transparent;
            border-right: 50px solid #ff2a2a; 
            z-index: 20;
            filter: drop-shadow(-4px 4px 6px rgba(0,0,0,0.6));
        }

        .center-pin {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            background: radial-gradient(circle, #fff, #ddd);
            border: 8px solid var(--gold);
            border-radius: 50%;
            z-index: 15;
            box-shadow: 0 6px 15px rgba(0,0,0,0.6);
        }

        /* CONTENEDOR DE BOTONES LATERALES */
        .btn-controls {
            display: flex;
            flex-direction: column; /* Apila los botones uno sobre otro */
            justify-content: center;
            gap: 25px;
            min-width: 200px;
        }

        .btn-spin {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: #1a0b2e;
            border: none;
            border-radius: 50px;
            padding: 18px 40px;
            font-size: 1.3rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 10px 25px rgba(255, 215, 0, 0.4);
            transition: all 0.3s;
            cursor: pointer;
            width: 100%;
        }

        .btn-spin:hover:not(:disabled) {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(255, 215, 0, 0.6);
            color: #000;
        }

        .btn-stop {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 18px 40px;
            font-size: 1.3rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 10px 25px rgba(255, 65, 108, 0.4);
            transition: all 0.3s;
            cursor: pointer;
            width: 100%;
        }

        .btn-stop:hover:not(:disabled) {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(255, 65, 108, 0.6);
            color: white;
        }

        .btn-spin:disabled, .btn-stop:disabled {
            background: #475569;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
            opacity: 0.6;
            color: #cbd5e1;
        }

        h1.text-warning {
            color: var(--gold) !important;
            text-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        }

        #confetti-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100vw; height: 100vh;
            pointer-events: none;
            z-index: 9999;
        }
        
        @media (max-width: 768px) {
            .roulette-container {
                width: 350px;
                height: 350px;
            }
        }
    </style>
</head>
<body>

<canvas id="confetti-canvas"></canvas>

<div class="container text-center py-4">
    <h1 class="fw-extrabold mb-2 text-warning"><i class="fas fa-crown me-2"></i> GRAN SORTEO VIP</h1>
    <p class="text-light opacity-75 mb-4 fs-5">Participan únicamente los usuarios con estado Activo</p>

    <div id="roulette-wrapper" style="display:none;">
        
        <div class="roulette-container">
            <div class="arrow-pointer"></div>
            <div class="center-pin"></div>
            <div id="wheel-wrapper" class="wheel-wrapper">
                <canvas id="wheel-canvas" width="600" height="600"></canvas>
            </div>
        </div>
        
        <div class="btn-controls">
            <button id="btn-girar" class="btn btn-spin" onclick="iniciarGiro()">
                <i class="fas fa-play-circle me-2"></i> Girar
            </button>
            <button id="btn-detener" class="btn btn-stop" onclick="detenerGiro()" disabled>
                <i class="fas fa-hand-paper me-2"></i> Detener
            </button>
        </div>
        
    </div>

    <div id="loader">
        <div class="spinner-border text-warning" style="width: 4rem; height: 4rem;" role="status"></div>
        <h4 class="mt-4 fw-bold">Buscando participantes...</h4>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
    const API_URL = window.location.pathname.split("/").pop(); 
    let usuarios = [];
    
    let currentRotation = 0;
    let isSpinning = false;
    let isStopping = false;
    let spinSpeed = 0;
    let animationFrameId;
    
    const colores = ['#ff4b2b', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#eab308', '#14b8a6', '#f43f5e'];

    document.addEventListener('DOMContentLoaded', cargarUsuarios);

    async function cargarUsuarios() {
        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_usuarios_activos' })
            });
            const json = await res.json();

            document.getElementById('loader').style.display = 'none';

            if (json.success) {
                usuarios = json.usuarios;
                
                if (usuarios.length < 2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Participantes insuficientes',
                        text: 'Necesitas al menos 2 usuarios en estado "Activo".',
                        background: '#1a0b2e', color: '#fff'
                    });
                    return;
                }

                // AHORA LO MOSTRAMOS COMO FLEX PARA QUE SE ALINEEN EN COLUMNAS
                document.getElementById('roulette-wrapper').style.display = 'flex';
                dibujarRuleta();

            } else {
                Swal.fire('Error', json.error, 'error');
            }
        } catch (error) {
            Swal.fire('Error de red', 'No se pudo conectar con el servidor', 'error');
        }
    }

    function dibujarRuleta() {
        const canvas = document.getElementById('wheel-canvas');
        const ctx = canvas.getContext('2d');
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        const radius = centerX;
        
        const sliceAngle = (2 * Math.PI) / usuarios.length;
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        for (let i = 0; i < usuarios.length; i++) {
            ctx.beginPath();
            ctx.moveTo(centerX, centerY);
            ctx.arc(centerX, centerY, radius, i * sliceAngle, (i + 1) * sliceAngle);
            ctx.closePath();
            
            ctx.fillStyle = colores[i % colores.length];
            ctx.fill();
            
            ctx.lineWidth = 3;
            ctx.strokeStyle = "#ffffff";
            ctx.stroke();

            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(i * sliceAngle + sliceAngle / 2);
            
            ctx.textAlign = "right";
            ctx.fillStyle = "#ffffff";
            ctx.font = "bold 28px 'Plus Jakarta Sans'";
            ctx.shadowColor = "rgba(0,0,0,0.6)";
            ctx.shadowBlur = 5;
            
            let texto = usuarios[i].nombre;
            if (texto.length > 18) texto = texto.substring(0, 15) + '...';
            
            ctx.fillText(texto, radius - 40, 10);
            ctx.restore();
        }
    }

    function animate() {
        const wheel = document.getElementById('wheel-wrapper');

        if (isStopping) {
            spinSpeed *= 0.98; 
            
            if (spinSpeed < 0.2) {
                spinSpeed = 0;
                isSpinning = false;
                isStopping = false;
                cancelAnimationFrame(animationFrameId);
                
                document.getElementById('btn-girar').disabled = false;
                document.getElementById('btn-detener').disabled = true;
                document.getElementById('btn-detener').innerHTML = '<i class="fas fa-hand-paper me-2"></i> Detener';
                
                calcularGanador(currentRotation);
                return; 
            }
        }

        currentRotation += spinSpeed;
        wheel.style.transform = `rotate(${currentRotation}deg)`;
        
        animationFrameId = requestAnimationFrame(animate);
    }

    function iniciarGiro() {
        if (isSpinning) return;
        
        isSpinning = true;
        isStopping = false;
        
        document.getElementById('btn-girar').disabled = true;
        document.getElementById('btn-detener').disabled = false;
        
        if(animationFrameId) cancelAnimationFrame(animationFrameId);
        
        spinSpeed = Math.random() * 5 + 15; 
        animate();
    }

    function detenerGiro() {
        if (!isSpinning || isStopping) return;
        
        isStopping = true;
        
        document.getElementById('btn-detener').disabled = true;
        document.getElementById('btn-detener').innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Calculando...';
    }

    function calcularGanador(rotacionTotal) {
        const sliceAngleDeg = 360 / usuarios.length;
        const rotacionNormalizada = rotacionTotal % 360;
        const anguloGanador = (360 - rotacionNormalizada) % 360;
        
        const winnerIndex = Math.floor(anguloGanador / sliceAngleDeg);
        const ganador = usuarios[winnerIndex];

        lanzarConfetti();

        Swal.fire({
            title: '¡TENEMOS GANADOR!',
            html: `<div style="font-size:2.5rem; font-weight:800; color:#ffd700; margin: 20px 0; text-shadow: 0 2px 10px rgba(255, 215, 0, 0.4);">
                    <i class="fas fa-crown text-warning mb-3"></i><br>
                    ${ganador.nombre}
                   </div>
                   <p class="text-light opacity-75">ID de usuario: #${ganador.id}</p>`,
            background: '#1a0b2e',
            color: '#fff',
            confirmButtonText: '¡Celebrar!',
            confirmButtonColor: '#ffd700',
            backdrop: `rgba(0,0,0,0.9)`
        }).then(() => {
            document.querySelector('.swal2-confirm').style.color = '#1a0b2e';
        });
    }

    function lanzarConfetti() {
        var duration = 3 * 1000;
        var animationEnd = Date.now() + duration;
        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 99999 };

        function randomInRange(min, max) {
            return Math.random() * (max - min) + min;
        }

        var interval = setInterval(function() {
            var timeLeft = animationEnd - Date.now();
            if (timeLeft <= 0) return clearInterval(interval);

            var particleCount = 50 * (timeLeft / duration);
            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
            confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
        }, 250);
    }
</script>

</body>
</html>