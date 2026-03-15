<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Informes</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', system-ui, sans-serif; }
        
        /* Tarjetas */
        .report-card { 
            transition: all 0.3s ease; border: 1px solid #e2e8f0; 
            border-radius: 12px; overflow: hidden; background: white;
        }
        .report-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08); border-color: #cbd5e1; }
        
        /* Iconos de Formato */
        .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 22px; margin-right: 15px; flex-shrink: 0; }
        
        .bg-pdf   { background: #fee2e2; color: #dc2626; } /* Rojo */
        .bg-excel { background: #dcfce7; color: #16a34a; } /* Verde */
        .bg-word  { background: #dbeafe; color: #2563eb; } /* Azul */
        .bg-html  { background: #ffedd5; color: #ea580c; } /* Naranja */
        .bg-csv   { background: #f3f4f6; color: #4b5563; } /* Gris */

        /* Header */
        .page-header { background: white; padding: 20px; border-bottom: 1px solid #e2e8f0; margin-bottom: 30px; }
    </style>
</head>
<body>

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold text-dark m-0"><i class="fas fa-folder-open text-primary me-2"></i>Mis Reportes</h4>
            <small class="text-muted">Gestiona y descarga tus informes personalizados.</small>
        </div>
        <div>
            <a href="../admin.php" class="btn btn-outline-secondary btn-sm me-2"><i class="fas fa-arrow-left"></i> Volver</a>
            <a href="designer.php" class="btn btn-primary btn-sm fw-bold shadow-sm"><i class="fas fa-plus"></i> CREAR IDE</a>
            <a href="reports.php" class="btn btn-success btn-sm fw-bold shadow-sm"><i class="fas fa-plus"></i> CREAR GRAFICAMENTE</a>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="row g-4" id="reportList">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted small">Cargando biblioteca...</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API = '../../app/ExportController.php';

        document.addEventListener('DOMContentLoaded', loadReports);

        async function loadReports() {
            try {
                const res = await fetch(API, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ action: 'list_exports' })
                });
                const json = await res.json();
                
                const container = document.getElementById('reportList');
                container.innerHTML = '';

                if (json.success && json.exports.length > 0) {
                    json.exports.forEach(r => {
                        // Lógica de Iconos (AHORA SOPORTA WORD Y HTML)
                        let iconClass = 'bg-csv';
                        let icon = 'fa-file-alt';
                        let formatLabel = r.format ? r.format.toUpperCase() : 'GENÉRICO';

                        if(r.format === 'pdf')   { iconClass = 'bg-pdf';   icon = 'fa-file-pdf'; }
                        if(r.format === 'excel') { iconClass = 'bg-excel'; icon = 'fa-file-excel'; }
                        if(r.format === 'word')  { iconClass = 'bg-word';  icon = 'fa-file-word'; } // Nuevo
                        if(r.format === 'html')  { iconClass = 'bg-html';  icon = 'fa-code'; }      // Nuevo

                        const card = `
                            <div class="col-md-6 col-lg-4 col-xl-3">
                                <div class="card h-100 report-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start mb-3">
                                            <div class="icon-box ${iconClass}">
                                                <i class="fas ${icon}"></i>
                                            </div>
                                            <div class="flex-grow-1" style="min-width:0;">
                                                <h6 class="fw-bold text-dark text-truncate mb-1" title="${r.name}">${r.name}</h6>
                                                <span class="badge bg-light text-secondary border fw-normal" style="font-size:10px;">
                                                    <i class="fas fa-database me-1"></i> ${r.database}
                                                </span>
                                            </div>
                                            <div class="dropdown ms-2">
                                                <button class="btn btn-sm btn-link text-muted p-0" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                    <li><a class="dropdown-item small" href="#" onclick="downloadDirect('${r.id}', this)"><i class="fas fa-download text-success me-2"></i> Descargar</a></li>
                                                    <li><a class="dropdown-item small" href="designer.php?id=${r.id}"><i class="fas fa-pen text-primary me-2"></i> Editar Diseño</a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item small text-danger" href="#" onclick="deleteReport('${r.id}')"><i class="fas fa-trash me-2"></i> Eliminar</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="card-text text-muted small text-truncate mb-3" style="font-size: 0.85rem;">
                                            ${r.description || 'Sin descripción disponible.'}
                                        </p>
                                    </div>
                                    <div class="card-footer bg-white border-top-0 pt-0 pb-3 d-flex gap-2">
                                        <button onclick="downloadDirect('${r.id}', this)" class="btn btn-outline-primary btn-sm w-100 fw-bold" style="font-size:12px;">
                                            <i class="fas fa-cloud-download-alt"></i> GENERAR
                                        </button>
                                        <a href="designer.php?id=${r.id}" class="btn btn-light btn-sm text-muted" title="Editar"><i class="fas fa-cog"></i></a>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                } else {
                    // Estado vacío bonito
                    container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <div class="mb-3 p-4 d-inline-block rounded-circle bg-white shadow-sm">
                                <i class="fas fa-folder-plus fa-3x text-primary opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-secondary">No tienes reportes aún</h5>
                            <p class="text-muted small">Empieza diseñando tu primer informe profesional.</p>
                            <a href="designer.php" class="btn btn-primary btn-sm px-4 fw-bold rounded-pill mt-2">Crear Informe</a>
                        </div>
                    `;
                }
            } catch (e) {
                console.error(e);
                document.getElementById('reportList').innerHTML = `<div class="col-12 text-center text-danger py-5"><i class="fas fa-exclamation-triangle"></i> Error al cargar conexión.</div>`;
            }
        }

        // --- Función para Descarga Directa (Sin ir a viewer.php) ---
        async function downloadDirect(id, btn) {window.open(`viewer.php?id=${id}`, '_blank');
            
        }

        async function deleteReport(id) {
            if(!confirm('¿Estás seguro de eliminar este informe permanentemente?')) return;
            try {
                await fetch(API, { method: 'POST', body: JSON.stringify({ action: 'delete_export', id: id }) });
                loadReports(); // Recargar lista
            } catch(e) { alert('Error al eliminar'); }
        }
    </script>
</body>
</html>