<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganadería Pro | Dashboard</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            /* Colores inspirados en naturaleza y tecnología */
            --primary: #10b981;       /* Esmeralda vivo */
            --primary-dark: #059669;
            --bg-sidebar: #064e3b;   /* Verde bosque profundo */
            --bg-body: #f8fafc;
            --accent: #fbbf24;       /* Ambar para alertas/detalles */
            
            --sb-width: 280px;
            --sb-width-collapsed: 80px;
            --header-h: 70px;
            --trans: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
            overflow: hidden;
            display: flex;
            height: 100vh;
        }

        /* --- SIDEBAR REFINADO --- */
        #sidebar {
            width: var(--sb-width);
            background: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            transition: width var(--trans);
            z-index: 50;
            position: relative;
            box-shadow: 10px 0 30px rgba(0,0,0,0.1);
        }

        #sidebar.collapsed { width: var(--sb-width-collapsed); }

        .brand {
            height: var(--header-h);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            background: rgba(0,0,0,0.2);
            margin-bottom: 1rem;
        }
        
        .brand i { 
            font-size: 1.5rem; 
            color: var(--primary);
            filter: drop-shadow(0 0 8px rgba(16, 185, 129, 0.4));
        }
        
        .brand span { 
            font-weight: 700; 
            letter-spacing: -0.5px; 
            color: #fff;
            transition: opacity 0.3s;
            margin-left: 12px;
        }

        .menu-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 0 1rem;
        }

        .menu-scroll::-webkit-scrollbar { width: 4px; }
        .menu-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        .nav-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #6ee7b7;
            margin: 1.5rem 0 0.75rem 0.5rem;
            opacity: 0.6;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: #d1d5db;
            border-radius: var(--radius);
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
            border: 1px solid transparent;
        }

        .nav-link i { min-width: 28px; font-size: 1.2rem; }

        .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            transform: translateX(4px);
        }
        
        .nav-link.active { 
            background: var(--primary); 
            color: white;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);
        }

        .nav-link.text-danger:hover {
            background: #ef4444;
            color: white;
        }

        /* --- HEADER ESTILO GLASS --- */
        header {
            height: var(--header-h);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .btn-toggle {
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center;
            background: #f1f5f9; border: none; border-radius: 10px;
            color: var(--bg-sidebar); cursor: pointer; transition: 0.3s;
        }
        .btn-toggle:hover { background: var(--primary); color: white; }

        /* --- CONTENIDO --- */
        #main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }

        .iframe-wrapper {
            flex: 1;
            padding: 1.5rem;
            background: #f1f5f9;
        }

        iframe {
            width: 100%; height: 100%; border: none;
            border-radius: var(--radius);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            background: white;
        }

        /* --- PERFIL DE USUARIO --- */
        .user-profile {
            background: #fff;
            padding: 5px 15px 5px 5px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: 0.3s;
        }
        .user-profile:hover { border-color: var(--primary); box-shadow: var(--shadow); }

        .avatar {
            width: 35px; height: 35px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 0.8rem;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            #sidebar { position: absolute; height: 100%; transform: translateX(-100%); width: 280px !important; }
            #sidebar.mobile-open { transform: translateX(0); }
        }
    </style>
</head>
<body>

    <div class="overlay" id="overlay"></div>

    <nav id="sidebar">
        <div class="brand">
            <i class="fas fa-cow"></i>
            <span>GanaderíaPro</span>
        </div>
        
        <div class="menu-scroll" id="menuContainer">
            <div class="nav-header">Gestión de Campo</div>
            
            <a class='nav-link' href='GestionFormularios.php' target='contentFrame' title="Preguntas">
                <i class='fas fa-clipboard-question'></i> <span>Preguntas</span>
            </a>
            
            <a class='nav-link' href='Respuestas_view.php' target='contentFrame' title="Respuestas">
                <i class='fas fa-file-invoice'></i> <span>Respuestas</span>
            </a>

            <a class='nav-link' href='Usuarios_view.php' target='contentFrame' title="Usuarios">
                <i class='fas fa-users-gear'></i> <span>Usuarios</span>
            </a>
            
            <div class="nav-header">Análisis</div>
            
             <a href="estadisticas.php" class="nav-link" target="contentFrame">
                <i class="fas fa-chart-pie"></i> <span>Estadísticas</span>
            </a>
            <a href="estadisticas_users.php" class="nav-link" target="contentFrame">
                <i class="fas fa-chart-line"></i> <span>Asistencia</span>
            </a>
   <a class='nav-link' href='ruleta.php' title="Ruleta">
    <i class='fas fa-dice'></i> <span>Ruleta</span>
</a>
            <div style="margin-top: auto; padding-bottom: 2rem;">
                <a href="../../" class="nav-link text-danger">
                    <i class="fas fa-right-from-bracket"></i> <span>Cerrar Sesión</span>
                </a>
            </div>
        </div>
    </nav>

    <main id="main-content">
        <header>
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle" id="toggleBtn">
                    <i class="fas fa-bars-staggered"></i>
                </button>
                <h5 class="m-0 fw-bold" style="color: #334155;" id="pageTitle">Panel de Control</h5>
            </div>
            
            <div class="user-profile">
                <div class="avatar">AD</div>
                <div class="d-none d-sm-block">
                    <div class="fw-bold" style="font-size: 0.85rem;">Admin Ganadero</div>
                    <div class="text-success" style="font-size: 0.7rem;"><i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i> En línea</div>
                </div>
            </div>
        </header>

        <div class="iframe-wrapper">
            <div class="loader" id="loader">
                <div class="spinner"></div>
            </div>
            <iframe name="contentFrame" id="contentFrame" src="estadisticas_preguntas.php"></iframe>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const loader = document.getElementById('loader');
            const frame = document.getElementById('contentFrame');
            const pageTitle = document.getElementById('pageTitle');
            const links = document.querySelectorAll('.nav-link');

            // Toggle Sidebar
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                if(window.innerWidth <= 768) sidebar.classList.toggle('mobile-open');
            });

            // Manejo de clicks y estado activo
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('target') === 'contentFrame') {
                        links.forEach(l => l.classList.remove('active'));
                        this.classList.add('active');
                        pageTitle.innerText = this.querySelector('span').innerText;
                        
                        // Si es móvil, cerrar sidebar al clickear
                        if(window.innerWidth <= 768) sidebar.classList.remove('mobile-open');
                    }
                });
            });
        });
    </script>
</body>
</html>