<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sistemas5_inputystem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --sidebar-width: 260px; --sidebar-bg-gradient: linear-gradient(180deg, #1a1e21 0%, #2c3e50 100%); --bg-content: #f0f2f5; }
        body { height: 100vh; overflow: hidden; display: flex; font-family: 'Poppins', sans-serif; background-color: var(--bg-content); }
        .sidebar { width: var(--sidebar-width); background: var(--sidebar-bg-gradient); color: #e9ecef; display: flex; flex-direction: column; transition: all 0.3s ease; }
        .sidebar.collapsed { margin-left: calc(var(--sidebar-width) * -1); }
        .brand { padding: 25px 20px; font-weight: 600; font-size: 1.3rem; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 12px; color: #fff; }
        .menu { flex: 1; padding: 20px 10px; overflow-y: auto; }
        .menu a { color: rgba(255,255,255,0.7) !important; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; text-decoration: none; display: block; transition: all 0.2s ease; font-size: 0.95rem; }
        .menu a:hover { background: rgba(255,255,255,0.1); color: #fff !important; transform: translateX(5px); }
        .footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .main-wrapper { flex: 1; display: flex; flex-direction: column; position: relative; width: 100%; }
        .top-bar { height: 70px; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; box-shadow: 0 2px 15px rgba(0,0,0,0.04); }
        .toggle-btn { background: none; border: none; font-size: 1.2rem; cursor: pointer; }
        .content { flex: 1; padding: 20px; overflow: hidden; }
        .iframe-card { background: #fff; width: 100%; height: 100%; border-radius: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.05); overflow: hidden; }
        iframe { width: 100%; height: 100%; border: none; }
        @media (max-width: 768px) {
            .sidebar { position: absolute; height: 100%; margin-left: calc(var(--sidebar-width) * -1); z-index: 1000; }
            .sidebar.active { margin-left: 0; }
            .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; }
            .overlay.active { display: block; }
        }
    </style>
</head>
<body>
    <div class="overlay" id="overlay"></div>
    <div class="sidebar" id="sidebar">
        <div class="brand"><i class="fas fa-database text-primary"></i> <span>sistemas5_inputystem</span></div>
        <ul class="menu list-unstyled">
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Categorias_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Categorias
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Clientes_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Clientes
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Contactos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Contactos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Detfacturas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Detfacturas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Empresas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Empresas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Facturas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Facturas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Failed_jobs_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Failed_jobs
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Migrations_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Migrations
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Password_resets_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Password_resets
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Personal_access_tokens_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Personal_access_tokens
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Productos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Productos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Users_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Users
                </a>
            </li></ul>
        <div class="footer">
            <a href="../../views/admin.php" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt"></i> Salir</a>
        </div>
    </div>
    <div class="main-wrapper">
        <div class="top-bar">
            <button class="toggle-btn" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="m-0 text-secondary">Gestión de Datos</h5>
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;"><i class="fas fa-user"></i></div>
        </div>
        <div class="content">
            <div class="iframe-card"><iframe name="contentFrame" src="Categorias_view.php"></iframe></div>
        </div>
    </div>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('overlay');
        function toggle() {
            if (window.innerWidth <= 768) { sidebar.classList.toggle('active'); overlay.classList.toggle('active'); }
            else { sidebar.classList.toggle('collapsed'); }
        }
        toggleBtn.addEventListener('click', toggle);
        overlay.addEventListener('click', toggle);
    </script>
</body>
</html>