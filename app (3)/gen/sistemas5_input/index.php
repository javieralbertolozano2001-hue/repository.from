<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard sistemas5_input</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #212529;
            --sidebar-bg-gradient: linear-gradient(180deg, #1a1e21 0%, #2c3e50 100%);
            --accent-color: #0d6efd;
            --text-light: #e9ecef;
            --bg-content: #f0f2f5;
        }

        body { 
            height: 100vh; 
            overflow: hidden; 
            display: flex; 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-content);
        }

        /* --- Sidebar Styling --- */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--sidebar-bg-gradient); 
            color: var(--text-light); 
            display: flex; 
            flex-direction: column; 
            flex-shrink: 0; 
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .sidebar.collapsed {
            margin-left: calc(var(--sidebar-width) * -1);
        }

        .brand { 
            padding: 25px 20px; 
            font-weight: 600; 
            font-size: 1.3rem; 
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            color: #fff;
        }

        .menu { 
            flex: 1; 
            padding: 20px 10px; 
            overflow-y: auto; 
        }

        /* Estilo para los items del menú generados por PHP */
        .menu a, .nav-link {
            color: rgba(255,255,255,0.7) !important;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            text-decoration: none;
            display: block;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .menu a:hover, .nav-link:hover, .nav-link:focus { 
            background: rgba(255,255,255,0.1); 
            color: #fff !important;
            transform: translateX(5px);
        }

        .menu i { margin-right: 10px; width: 20px; text-align: center; }

        .footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }

        /* --- Content Area --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            width: 100%;
        }

        /* Top Navbar */
        .top-bar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
        }

        .toggle-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: #555;
            cursor: pointer;
            padding: 5px;
        }

        /* Iframe Container */
        .content { 
            flex: 1; 
            padding: 20px; 
            overflow: hidden; 
        }

        .iframe-card {
            background: #fff;
            width: 100%;
            height: 100%;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            overflow: hidden;
            position: relative;
        }

        iframe { width: 100%; height: 100%; border: none; }

        /* Scrollbar personalizado para el menú */
        .menu::-webkit-scrollbar { width: 6px; }
        .menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 3px; }

        /* Responsiveness */
        @media (max-width: 768px) {
            .sidebar { position: absolute; height: 100%; margin-left: calc(var(--sidebar-width) * -1); }
            .sidebar.active { margin-left: 0; }
            .overlay {
                display: none;
                position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5); z-index: 999;
            }
            .overlay.active { display: block; }
        }
    </style>
</head>
<body>

    <div class="overlay" id="overlay"></div>

    <div class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fas fa-database text-primary"></i> 
            <span>sistemas5_input</span>
        </div>
        
        <div class="menu">
            
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Actualizarprecios_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Actualizarprecios
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Bancos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Bancos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Bodegas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Bodegas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Bodegasproductos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Bodegasproductos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Cajas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Cajas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Cargos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Cargos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Cargosempleados_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Cargosempleados
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Carteracreditos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Carteracreditos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Clientes_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Clientes
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Codigoalternos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Codigoalternos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Codigos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Codigos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Configurarcarteracredicos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Configurarcarteracredicos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Cuentas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Cuentas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Cuentas_movimientos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Cuentas_movimientos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Empleados_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Empleados
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Empresas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Empresas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Facturacionelectronica_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Facturacionelectronica
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Failed_jobs_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Failed_jobs
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Familia1s_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Familia1s
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Familia2s_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Familia2s
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Familia3s_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Familia3s
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Fechasvencidos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Fechasvencidos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Impuestos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Impuestos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Impuestos_productos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Impuestos_productos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Migrations_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Migrations
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Movimientos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Movimientos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Movimientos_impuestos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Movimientos_impuestos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Movimientosbasicos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Movimientosbasicos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Movimientosdatallados_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Movimientosdatallados
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Municipios_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Municipios
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Parametizarcajas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Parametizarcajas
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
                <a class='nav-link text-white rounded d-flex align-items-center' href='Preciosproductos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Preciosproductos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Productos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Productos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Proveedores_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Proveedores
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Proveedoreusuarios_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Proveedoreusuarios
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Resoluciones_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Resoluciones
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Tipodocumetos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Tipodocumetos
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Tipopersona_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Tipopersona
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Unidadmedidas_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Unidadmedidas
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Users_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Users
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Usuariobasicos_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Usuariobasicos
                </a>
            </li>
        </div>

        <div class="footer">
            <a href="../../views/admin.php" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="top-bar">
            <div class="d-flex align-items-center gap-3">
                <button class="toggle-btn" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="m-0 text-secondary">Gestión de Datos</h5>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">Base de datos</small>
                    <span class="fw-bold text-dark" style="font-size: 0.9rem;">Admin</span>
                </div>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="iframe-card">
                <iframe name="contentFrame" src="Actualizarprecios_view.php"></iframe>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Lógica simple para colapsar sidebar
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('overlay');

        function toggleSidebar() {
            // En móvil usa la clase 'active', en escritorio 'collapsed'
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            } else {
                sidebar.classList.toggle('collapsed');
            }
        }

        toggleBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Ajustar al redimensionar ventana
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                sidebar.classList.remove('collapsed');
            }
        });
    </script>
</body>
</html>