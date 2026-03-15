<?php
// ==========================================
// API - CONTROLADOR (PHP)
// ==========================================
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php'; // Ajusta la ruta si es necesario
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        if ($action === 'get_stats') {
            // 1. Obtener métricas generales
            $total_query = $db->executeSQL("SELECT COUNT(*) as total FROM respuestas");
            $total_respuestas = $total_query['data'][0]['total'] ?? 0;

            // 2. Obtener todas las preguntas
            $preguntas = $db->executeSQL("SELECT id, texto_pregunta, tipo FROM preguntas");
            $estadisticas = [];

            if (!empty($preguntas['data'])) {
                foreach ($preguntas['data'] as $p) {
                    $p_id = $p['id'];
                    $labels = [];
                    $data = [];

                    if ($p['tipo'] === 'si_no') {
                        // Agrupar respuestas de texto (Sí, No, Tiempo agotado)
                        $sql = "SELECT respuesta_texto as etiqueta, COUNT(*) as cantidad 
                                FROM respuestas 
                                WHERE pregunta_id = $p_id 
                                GROUP BY respuesta_texto";
                    } else {
                        // Agrupar respuestas múltiples cruzando con la tabla opciones
                        $sql = "SELECT COALESCE(o.texto_opcion, r.respuesta_texto, 'Desconocido') as etiqueta, COUNT(*) as cantidad
                                FROM respuestas r
                                LEFT JOIN opciones o ON r.opcion_id = o.id
                                WHERE r.pregunta_id = $p_id
                                GROUP BY etiqueta";
                    }

                    $res = $db->executeSQL($sql);
                    
                    if (!empty($res['data'])) {
                        foreach ($res['data'] as $row) {
                            $labels[] = $row['etiqueta'] ? $row['etiqueta'] : 'Sin responder';
                            $data[] = (int)$row['cantidad'];
                        }
                    }

                    // Solo agregamos la pregunta si tiene al menos una respuesta
                    if (array_sum($data) > 0) {
                        $estadisticas[] = [
                            'pregunta' => $p['texto_pregunta'],
                            'tipo' => $p['tipo'],
                            'labels' => $labels,
                            'data' => $data
                        ];
                    }
                }
            }

            echo json_encode([
                'success' => true, 
                'total_respuestas' => $total_respuestas, 
                'charts' => $estadisticas
            ]);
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
    <title>Estadísticas | Ganadería</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { 
            --bg-body: #f8fafc;
            --primary: #4f46e5;
            --success: #10b981;
        }
        body { 
            background-color: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #334155;
            padding: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .chart-container {
            position: relative;
            flex-grow: 1;
            min-height: 250px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
        }

        .summary-card {
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
            margin-bottom: 2rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    
    <div class="row">
        <div class="col-md-4">
            <div class="summary-card d-flex align-items-center">
                <div class="me-4">
                    <i class="fas fa-chart-pie fa-3x opacity-75"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-normal opacity-75">Total de Respuestas</h5>
                    <h2 class="mb-0 fw-bold" id="total-respuestas">0</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4" id="charts-container">
        <div class="col-12 text-center" id="loader">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Analizando datos...</p>
        </div>
    </div>

</div>

<script>
    // Paleta de colores atractiva para los gráficos
    const colorPalette = [
        '#4f46e5', '#10b981', '#f59e0b', '#ef4444', 
        '#8b5cf6', '#06b6d4', '#f97316', '#14b8a6'
    ];

    document.addEventListener('DOMContentLoaded', cargarEstadisticas);

    async function cargarEstadisticas() {
        const API_URL = window.location.pathname.split("/").pop(); 

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_stats' })
            });
            const json = await res.json();

            document.getElementById('loader').style.display = 'none';

            if (json.success) {
                document.getElementById('total-respuestas').innerText = json.total_respuestas;
                renderizarGraficos(json.charts);
            } else {
                mostrarError('No se pudieron cargar las estadísticas.');
            }
        } catch (error) {
            document.getElementById('loader').style.display = 'none';
            mostrarError('Error de conexión al servidor.');
        }
    }

    function renderizarGraficos(chartsData) {
        const container = document.getElementById('charts-container');

        if (chartsData.length === 0) {
            container.innerHTML = `
                <div class="col-12 empty-state">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h4>No hay datos suficientes</h4>
                    <p>Aún no se han registrado respuestas para generar estadísticas.</p>
                </div>
            `;
            return;
        }

        chartsData.forEach((item, index) => {
            // Crear la tarjeta (Card) para el gráfico
            const col = document.createElement('div');
            col.className = 'col-md-6 col-lg-4';
            
            const canvasId = `chart-${index}`;
            
            col.innerHTML = `
                <div class="stat-card">
                    <h6 class="fw-bold text-center mb-0">${item.pregunta}</h6>
                    <div class="chart-container">
                        <canvas id="${canvasId}"></canvas>
                    </div>
                </div>
            `;
            container.appendChild(col);

            // Determinar tipo de gráfico: Dona para Si/No, Barras para Múltiple
            const chartType = item.tipo === 'si_no' ? 'doughnut' : 'bar';

            // Dibujar el gráfico con Chart.js
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: chartType,
                data: {
                    labels: item.labels,
                    datasets: [{
                        label: 'Votos',
                        data: item.data,
                        backgroundColor: colorPalette,
                        borderWidth: 0,
                        borderRadius: chartType === 'bar' ? 6 : 0 // Bordes redondeados si son barras
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: chartType === 'doughnut',
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            display: chartType === 'bar',
                            beginAtZero: true,
                            ticks: { precision: 0 } // Solo números enteros
                        },
                        x: { display: chartType === 'bar' }
                    }
                }
            });
        });
    }

    function mostrarError(mensaje) {
        document.getElementById('charts-container').innerHTML = `
            <div class="col-12 text-center text-danger mt-5">
                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                <h5>${mensaje}</h5>
            </div>
        `;
    }
</script>

</body>
</html>