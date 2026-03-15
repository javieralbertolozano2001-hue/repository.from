<?php 
// viewer.php
$id = $_GET['id'] ?? die('Error: ID no especificado.'); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generando Informe...</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background-color: #f3f4f6; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        
        /* Header */
        .viewer-header {
            height: 60px; background: white; border-bottom: 1px solid #ddd;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 20px; z-index: 10; flex-shrink: 0;
        }

        /* Área Principal */
        .viewer-body { flex: 1; display: flex; justify-content: center; align-items: center; overflow: hidden; position: relative; }
        
        /* Iframe para HTML/PDF (si el navegador lo soporta) */
        iframe { width: 100%; height: 100%; border: none; background: white; }

        /* Tarjeta de Estado */
        .status-card {
            background: white; padding: 40px; border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center;
            max-width: 500px; width: 90%;
        }
        
        .icon-pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body>

    <div class="viewer-header">
        <div class="d-flex align-items-center">
            <h5 class="m-0 fw-bold text-secondary" id="reportTitle"><i class="fas fa-circle-notch fa-spin me-2"></i> Procesando datos...</h5>
        </div>
        <div>
            <button class="btn btn-primary btn-sm fw-bold disabled" id="btnDownload" onclick="forceDownload()">
                <i class="fas fa-download"></i> Descargar
            </button>
            <a href="index.php" class="btn btn-outline-secondary btn-sm ms-2">Cerrar</a>
        </div>
    </div>

    <div class="viewer-body" id="mainContainer">
        <div class="status-card" id="loadingState">
            <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
            <h5>Generando Informe</h5>
            <p class="text-muted small">Ejecutando consulta a base de datos y construyendo diseño...</p>
        </div>
    </div>

<script>
    const API = '../../app/ExportController.php';
    const REPORT_ID = '<?php echo $id; ?>';
    let fileUrl = '';
    let fileName = 'reporte';

    document.addEventListener('DOMContentLoaded', generateReport);

    // ... (dentro de tu script en viewer.php)

async function generateReport() {
    const container = document.getElementById('mainContainer');
    const titleEl = document.getElementById('reportTitle');
    const btnDownload = document.getElementById('btnDownload');

    // --- NUEVO: Capturar parámetros dinámicos de la URL ---
    const urlParams = new URLSearchParams(window.location.search);
    const params = {};
    urlParams.forEach((value, key) => {
        params[key] = value;
    });
    // -----------------------------------------------------

    try {
        // 1. Petición al Backend incluyendo los parámetros
        const res = await fetch(API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                action: 'execute_export', 
                id: REPORT_ID,
                variables: params // <--- ENVIAMOS TODOS LOS PARÁMETROS AQUÍ
            })
        });

        // ... resto de tu lógica de validación JSON y renderizado ...
        const text = await res.text();
        let json;
        try { json = JSON.parse(text); } 
        catch (e) { throw new Error("Respuesta inválida: " + text.substring(0, 100)); }

        if (json.success) {
            titleEl.innerHTML = `<i class="fas fa-check-circle text-success me-2"></i> ${json.export ? json.export.name : 'Reporte Generado'}`;
            fileUrl = json.download_url;
            fileName = json.filename;
            
            btnDownload.classList.remove('disabled');
            btnDownload.classList.replace('btn-primary', 'btn-success');

            const format = json.export ? json.export.format : 'unknown';

            if (format === 'html') {
                container.innerHTML = `<iframe src="${fileUrl}"></iframe>`;
            } else {
                let icon = 'fa-file-alt';
                let color = 'text-secondary';
                if(format === 'pdf') { icon = 'fa-file-pdf'; color = 'text-danger'; }
                if(format === 'excel') { icon = 'fa-file-excel'; color = 'text-success'; }

                container.innerHTML = `
                    <div class="status-card">
                        <i class="fas ${icon} ${color} mb-3" style="font-size: 4rem;"></i>
                        <h4 class="fw-bold">¡Listo!</h4>
                        <p class="text-muted">El archivo <b>${fileName}</b> se ha generado correctamente.</p>
                        <a href="${fileUrl}" class="btn btn-success btn-lg w-100 shadow mt-3">
                            <i class="fas fa-download me-2"></i> Descargar Ahora
                        </a>
                    </div>
                `;
            }
        } else {
            throw new Error(json.error || "Error al generar.");
        }
    } catch (e) {
        // ... (tu lógica de manejo de errores)
        console.error(e);
        titleEl.innerHTML = `<i class="fas fa-exclamation-triangle text-danger me-2"></i> Error`;
        container.innerHTML = `<div class="status-card border-danger border-top border-4">...${e.message}</div>`;
    }
}

    function forceDownload() {
        if(!fileUrl) return;
        const a = document.createElement('a');
        a.href = fileUrl;
        a.download = fileName;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    }
</script>

</body>
</html>