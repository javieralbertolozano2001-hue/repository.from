<html lang="es"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | sistemas5_pruebasLocal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- VARIABLES CSS OPTIMIZADAS --- */
        :root {
            /* Dimensiones */
            --sb-width: 260px;
            --sb-width-collapsed: 70px;
            --header-h: 65px;
            
            /* Colores */
            --primary: #4f46e5;      /* Indigo 600 */
            --primary-rgb: 79, 70, 229;
            --bg-body: #f1f5f9;      /* Slate 100 */
            --bg-sidebar: #0f172a;   /* Slate 900 */
            --text-sidebar: #94a3b8; /* Slate 400 */
            --text-main: #334155;
            
            /* Efectos */
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --trans: 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Reset Básico */
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            overflow: hidden; /* Evita scroll en el body principal */
            margin: 0;
            display: flex;
            height: 100vh;
        }

        a { text-decoration: none; }

        /* --- SIDEBAR (Optimizada con GPU rendering) --- */
        #sidebar {
            width: var(--sb-width);
            background: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            transition: width var(--trans);
            z-index: 50;
            flex-shrink: 0;
            white-space: nowrap;
        }

        #sidebar.collapsed { width: var(--sb-width-collapsed); }

        .brand {
            height: var(--header-h);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            color: white;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            overflow: hidden;
        }
        
        .brand i { min-width: 30px; font-size: 1.25rem; color: var(--primary); }
        .brand span { transition: opacity 0.2s; }
        .collapsed .brand span { opacity: 0; pointer-events: none; }

        /* Scrollbar personalizado delgado para el menú */
        .menu-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 1rem 0.75rem;
        }
        .menu-scroll::-webkit-scrollbar { width: 5px; }
        .menu-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        .nav-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin: 1rem 0 0.5rem 0.5rem;
            font-weight: 700;
        }
        .collapsed .nav-header { display: none; }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-sidebar);
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin-bottom: 2px;
            cursor: pointer;
            position: relative;
        }

        .nav-link i { 
            min-width: 24px; 
            font-size: 1.1rem; 
            margin-right: 12px;
            text-align: center;
        }

        .nav-link:hover { background: rgba(255,255,255,0.05); color: #e2e8f0; }
        
        .nav-link.active { 
            background: rgba(var(--primary-rgb), 0.15); 
            color: #818cf8; 
            font-weight: 500;
        }
        
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 15%; height: 70%;
            width: 3px; background: var(--primary); border-radius: 0 4px 4px 0;
        }

        /* Estilos Colapsados */
        .collapsed .nav-link { justify-content: center; padding: 0.75rem 0; }
        .collapsed .nav-link i { margin-right: 0; }
        .collapsed .nav-link span { display: none; }

        /* Tooltip simple en CSS puro para modo colapsado */
        .collapsed .nav-link:hover::after {
            content: attr(title);
            position: absolute;
            left: 100%; top: 50%; transform: translateY(-50%);
            background: #1e293b; color: white;
            padding: 0.4rem 0.8rem; border-radius: 4px;
            font-size: 0.8rem; white-space: nowrap;
            z-index: 100; margin-left: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            pointer-events: none;
        }

        /* --- MAIN CONTENT --- */
        #main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
            min-width: 0; /* Fix flexbox overflow */
        }

        header {
            height: var(--header-h);
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: var(--shadow);
            z-index: 40;
        }

        .btn-toggle {
            background: transparent; border: none; font-size: 1.2rem;
            color: var(--text-main); cursor: pointer; padding: 5px;
            border-radius: 5px; transition: background 0.2s;
        }
        .btn-toggle:hover { background: #f1f5f9; }

        /* --- IFRAME & LOADER --- */
        .iframe-wrapper {
            flex: 1;
            position: relative;
            background: white;
            overflow: hidden;
        }

        iframe {
            width: 100%; height: 100%; border: none;
            display: block; /* Elimina espacio fantasma inferior */
        }

        .loader {
            position: absolute; inset: 0;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(2px);
            display: flex; align-items: center; justify-content: center;
            z-index: 10; opacity: 0; pointer-events: none;
            transition: opacity 0.2s;
        }
        
        .loader.active { opacity: 1; pointer-events: auto; }

        .spinner {
            width: 40px; height: 40px;
            border: 3px solid #e2e8f0;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* --- MOBILE --- */
        .overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.5);
            z-index: 45; opacity: 0; pointer-events: none;
            transition: opacity 0.3s;
        }

        @media (max-width: 768px) {
            #sidebar {
                position: absolute; height: 100%;
                transform: translateX(-100%); width: var(--sb-width) !important;
            }
            #sidebar.mobile-open { transform: translateX(0); }
            .overlay.active { opacity: 1; pointer-events: auto; }
            .brand span { opacity: 1 !important; pointer-events: auto !important; }
            .nav-header { display: block !important; }
            .nav-link { justify-content: flex-start !important; }
            .nav-link span { display: block !important; }
            .nav-link i { margin-right: 12px !important; }
            .nav-link:hover::after { display: none; } /* Sin tooltips en móvil */
        }
    </style>
<style>
                . { outline: 2px solid #3b82f6 !important; z-index: 100; position: relative; }
                . { outline: 1px dashed #3b82f6; cursor: pointer; }
                body { min-height: 100vh; padding-bottom: 100px; }
            </style></head>
<body>

    <div class="overlay" id="overlay"></div>

    <nav id="sidebar">
        <div class="brand">
            <i class="fas fa-database"></i>
            <span class="ms-2 fs-5">PRUEBAS</span>
        </div>
        
        <div class="menu-scroll" id="menuContainer">
            <div class="nav-header">Tablas de Datos</div>
            
            <li class="nav-item mb-1">
                <a class="nav-link text-white rounded d-flex align-items-center active" href="Pruebas_view.php" target="contentFrame">TABLAS</a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link text-white rounded d-flex align-items-center" href="Tabla2_view.php" target="contentFrame">
                    <i class="fas fa-table me-3"></i> Tabla2
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link text-white rounded d-flex align-items-center" href="Preubas_view.php" target="contentFrame">
                    <i class="fas fa-table me-3"></i> Preubas
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link text-white rounded d-flex align-items-center" href="Tabla33_view.php" target="contentFrame">
                    <i class="fas fa-table me-3"></i> Tabla33
                </a>
            </li>
            
            <div class="nav-header mt-4">Sistema</div>
            <a href="../../views/edit.php?bd=sistemas5_pruebasLocal" class="nav-link" title="Configuración Global">
                <i class="fas fa-cog"></i>
                <span>Ajustes</span>
            </a>
             <a href="../../views/reports/" class="nav-link" data-tooltip="Estadísticas">
                    <i class="fas fa-chart-bar"></i>
                    <span>Estadísticas</span>
            </a>
            <a href="../../" class="nav-link text-danger" title="Cerrar Sesión">
                <i class="fas fa-power-off"></i>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <main id="main-content">
        <header >
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle" id="toggleBtn" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="m-0 fw-bold text-secondary" id="pageTitle">Panel Principal</h5>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <div class="d-none d-sm-block text-end lh-1">
                    <div class="fw-bold small">USER</div>
                    <small class="text-muted" style="font-size: 0.7rem;">Sesión Activa</small>
                </div>
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-size: 0.9rem;">
                    AD
                </div>
            </div>
        </header>

        <div class="iframe-wrapper">
            <div class="loader active" id="loader">
                <div class="spinner"></div>
            </div>
            
            <iframe name="contentFrame" id="contentFrame" src="Pruebas_view.php" ></iframe>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Referencias DOM
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const overlay = document.getElementById('overlay');
            const loader = document.getElementById('loader');
            const frame = document.getElementById('contentFrame');
            const menuContainer = document.getElementById('menuContainer');
            const pageTitle = document.getElementById('pageTitle');
            const isMobile = () => window.innerWidth <= 768;

            // 1. GESTIÓN DEL SIDEBAR (Con persistencia en localStorage)
            const savedState = localStorage.getItem('sidebarState');
            
            if (!isMobile() && savedState === 'collapsed') {
                sidebar.classList.add('collapsed');
            }

            function toggleMenu() {
                if (isMobile()) {
                    sidebar.classList.toggle('mobile-open');
                    overlay.classList.toggle('active');
                } else {
                    sidebar.classList.toggle('collapsed');
                    // Guardar estado
                    localStorage.setItem('sidebarState', 
                        sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded'
                    );
                }
            }

            toggleBtn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu); // Cerrar al hacer click fuera en móvil

            // 2. EVENT DELEGATION (Optimización Crítica para muchos items)
            // En lugar de añadir un listener a cada link, añadimos uno al contenedor padre.
            menuContainer.addEventListener('click', (e) => {
                const link = e.target.closest('.nav-link');
                
                // Si no es un link o es el botón de salir, ignoramos
                if (!link || link.href.includes('admin.php') || link.href === '#') return;

                // Si tiene target="contentFrame", activamos la lógica de carga
                if (link.getAttribute('target') === 'contentFrame') {
                    // UI Updates
                    document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
                    link.classList.add('active');
                    
                    // Actualizar Título
                    const text = link.querySelector('span')?.innerText;
                    if(text) pageTitle.innerText = text;

                    // Mostrar Loader
                    loader.classList.add('active');

                    // Cerrar sidebar en móvil automáticamente
                    if (isMobile()) {
                        sidebar.classList.remove('mobile-open');
                        overlay.classList.remove('active');
                    }
                }
            });

            // 3. GESTIÓN INTELIGENTE DEL IFRAME
            frame.addEventListener('load', () => {
                loader.classList.remove('active');
            });

            // Timeout de seguridad por si el iframe falla o tarda mucho
            frame.addEventListener('loadstart', () => {
                 setTimeout(() => {
                     // Si después de 5 seg sigue activo, lo quitamos para no bloquear la vista
                     if(loader.classList.contains('active')) loader.classList.remove('active');
                 }, 5000);
            });
        });
    </script>

</body></html>