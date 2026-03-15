<?php
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php';
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

// Si hay una acción AJAX, procesar el JSON
if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $res = ['success'=>false, 'error'=>'Sin acción'];
        switch($action) {
            case 'list': 
                $start = isset($input['start']) ? (int)$input['start'] : 0;
                $length = isset($input['length']) ? (int)$input['length'] : 10;
                $data = $db->executeSQL("SELECT t1.* FROM usuarios AS t1 LIMIT $start, $length");
                $total = $db->executeSQL("SELECT COUNT(*) as count FROM usuarios");
                $res = ['success' => true, 'draw' => (int)($input['draw'] ?? 0), 'recordsTotal' => $total['data'][0]['count'] ?? 0, 'recordsFiltered' => $total['data'][0]['count'] ?? 0, 'data' => $data['data'] ?? []];
                break;
                
            case 'create': 
                unset($input['action'], $input['id']);
                if(!empty($input['passwords'])) {
                    $input['passwords'] = password_hash($input['passwords'], PASSWORD_DEFAULT);
                } else {
                    unset($input['passwords']);
                }
                $res = $db->insert('usuarios', $input); 
                break;
                
            case 'update': 
                $id=$input['id']; unset($input['action'], $input['id']);
                if(!empty($input['passwords'])) {
                    $input['passwords'] = password_hash($input['passwords'], PASSWORD_DEFAULT);
                } else {
                    unset($input['passwords']);
                }
                $res = $db->update('usuarios', ['id'=>$id], $input); 
                break;
                
            case 'delete': 
                $res = $db->delete('usuarios', ['id'=>$input['id']]); 
                break;
                
            case 'options': 
                $data = $db->executeSQL("SELECT id, nombre as text FROM usuarios LIMIT 50"); 
                $res = ['success'=>true, 'data'=> $data['data'] ?? []]; 
                break;
                
            case 'search_modal': 
                $data = $db->executeSQL("SELECT * FROM usuarios LIMIT 50"); 
                $res = ['success'=>true, 'data'=> $data['data'] ?? []]; 
                break;

            // ==========================================
            // ESTADÍSTICAS CORREGIDAS SEGÚN EL ESQUEMA
            // ==========================================
            case 'get_user_stats':
                // Apuntamos a la columna 'estados' tal cual está en tu esquema
                $sql = "SELECT estados as estado_valor, COUNT(*) as cantidad FROM usuarios GROUP BY estados";
                $data = $db->executeSQL($sql);
                
                if (!isset($data['data'])) {
                    throw new Exception("Error al leer la tabla usuarios.");
                }

                $activos = 0;
                $inactivos = 0;
                
                foreach ($data['data'] as $row) {
                    $valor = strtolower(trim((string)$row['estado_valor']));
                    
                    // Condición para sumar a activos
                    if (in_array($valor, ['activo', 'activa', '1', 'true', 'si', 'a'])) {
                        $activos += (int)$row['cantidad'];
                    } else {
                        // Cualquier otro valor (inactivo, 0, vacío, null) suma a inactivos
                        $inactivos += (int)$row['cantidad'];
                    }
                }

                $res = [
                    'success' => true, 
                    'activos' => $activos, 
                    'inactivos' => $inactivos,
                    'total' => $activos + $inactivos
                ];
                break;

            default: 
                $res = ['success'=>false, 'error'=>'Acción no válida'];
        }
        ob_clean();
        echo json_encode($res);
    } catch(Exception $e) {
        ob_clean();
        echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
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
    <title>Estadísticas de Usuarios</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { 
            --bg-body: #f1f5f9;
            --success: #10b981;
            --danger: #ef4444;
            --primary: #4f46e5;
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
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 20px;
        }

        .bg-success-light { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .bg-danger-light { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .bg-primary-light { background: rgba(79, 70, 229, 0.1); color: var(--primary); }

        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            position: relative;
            height: 350px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="container-fluid max-w-7xl mx-auto">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Métricas de Usuarios</h3>
            <p class="text-muted">Proporción de cuentas activas e inactivas en el sistema.</p>
        </div>
    </div>

    <div id="error-alert" class="alert alert-danger" style="display:none; border-radius: 12px;"></div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-primary-light"><i class="fas fa-users"></i></div>
                <div>
                    <h6 class="text-muted mb-1">Total Usuarios</h6>
                    <h3 class="fw-bold mb-0" id="count-total">...</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-success-light"><i class="fas fa-user-check"></i></div>
                <div>
                    <h6 class="text-muted mb-1">Usuarios Activos</h6>
                    <h3 class="fw-bold mb-0" id="count-activos">...</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon bg-danger-light"><i class="fas fa-user-times"></i></div>
                <div>
                    <h6 class="text-muted mb-1">Usuarios Inactivos</h6>
                    <h3 class="fw-bold mb-0" id="count-inactivos">...</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="chart-container">
                <canvas id="usersChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
    let miGrafico = null;

    document.addEventListener('DOMContentLoaded', cargarEstadisticas);

    async function cargarEstadisticas() {
        const API_URL = window.location.pathname.split("/").pop(); 

        try {
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'get_user_stats' })
            });
            const json = await res.json();

            if (json.success) {
                document.getElementById('count-total').innerText = json.total;
                document.getElementById('count-activos').innerText = json.activos;
                document.getElementById('count-inactivos').innerText = json.inactivos;

                renderizarGrafico(json.activos, json.inactivos);
            } else {
                document.getElementById('error-alert').style.display = 'block';
                document.getElementById('error-alert').innerText = `Error: ${json.error}`;
                renderizarGrafico(0, 0);
            }
        } catch (error) {
            document.getElementById('error-alert').style.display = 'block';
            document.getElementById('error-alert').innerText = "Error de red al intentar cargar las estadísticas.";
        }
    }

    function renderizarGrafico(activos, inactivos) {
        const ctx = document.getElementById('usersChart').getContext('2d');
        
        if (miGrafico) {
            miGrafico.destroy();
        }

        const noData = (activos === 0 && inactivos === 0);

        miGrafico = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: noData ? ['Sin datos'] : ['Activos', 'Inactivos'],
                datasets: [{
                    data: noData ? [1] : [activos, inactivos],
                    backgroundColor: noData ? ['#e2e8f0'] : ['#10b981', '#ef4444'], 
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%', 
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 14 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if(noData) return ' No hay datos calculados';
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                label += context.raw + ' usuarios';
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }
</script>

</body>
</html>