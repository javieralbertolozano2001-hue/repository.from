<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard facturacion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { height: 100vh; overflow: hidden; display: flex; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: #111827; color: #fff; display: flex; flex-direction: column; flex-shrink: 0; }
        .brand { padding: 20px; font-weight: bold; font-size: 1.2rem; border-bottom: 1px solid #374151; display:flex; align-items:center; gap:10px; }
        .menu { flex: 1; padding: 15px; overflow-y: auto; }
        .nav-link:hover, .nav-link:focus { background: #374151; }
        .footer { padding: 15px; border-top: 1px solid #374151; }
        .content { flex: 1; background: #f3f4f6; position: relative; }
        iframe { width: 100%; height: 100%; border: none; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-database text-primary"></i> facturacion</div>
        <ul class="nav flex-column menu">
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Contratos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Contratos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='TipoDocumento_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> TipoDocumento
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Departamento_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Departamento
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Municipio_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Municipio
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Pais_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Pais
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Tercero_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Tercero
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Sexo_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Sexo
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Genero_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Genero
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='TipoContrato_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> TipoContrato
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Regimen_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Regimen
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Discapacidad_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Discapacidad
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='DiscapacidadTercero_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> DiscapacidadTercero
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Funcionarios_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Funcionarios
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='TipoPerfiles_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> TipoPerfiles
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Perfiles_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Perfiles
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Dependencia_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Dependencia
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Especialistas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Especialistas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='PerfilFuncionarios_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> PerfilFuncionarios
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Sedes_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Sedes
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Servicio_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Servicio
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Producto_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Producto
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Semana_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Semana
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Agenda_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Agenda
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='AgendaServicio_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> AgendaServicio
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='FormularioServiciosPrestados_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> FormularioServiciosPrestados
                </a>
            </li></ul>
        <div class="footer">
            <a href="../../views/admin.php" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-arrow-left"></i> Salir</a>
        </div>
    </div>
    <div class="content">
        <iframe name="contentFrame" src="Contratos_view.php"></iframe>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>