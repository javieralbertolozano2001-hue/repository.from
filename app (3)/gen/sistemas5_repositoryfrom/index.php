<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | sistemas5_repositoryfrom</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- VARIABLES CSS OPTIMIZADAS --- */
        :root {
            /* Dimensiones */
            --sb-width: 280px; /* Un poco más ancho para los submenús */
            --sb-width-collapsed: 70px;
            --header-h: 65px;
            
            /* Colores */
            --primary: #4f46e5;      
            --primary-rgb: 79, 70, 229;
            --bg-body: #f8fafc;      
            --bg-sidebar: #0f172a;   
            --bg-submenu: #1e293b;
            --text-sidebar: #94a3b8; 
            --text-sidebar-hover: #f8fafc;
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
            overflow: hidden;
            margin: 0;
            display: flex;
            height: 100vh;
        }

        a { text-decoration: none; }

        /* --- SIDEBAR --- */
        #sidebar {
            width: var(--sb-width);
            background: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            transition: width var(--trans);
            z-index: 50;
            flex-shrink: 0;
            white-space: nowrap;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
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

        /* Scrollbar */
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
            margin: 1.5rem 0 0.5rem 0.5rem;
            font-weight: 700;
        }
        .collapsed .nav-header { display: none; }

        /* Links Principales */
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-sidebar);
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin-bottom: 4px;
            cursor: pointer;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-link i.icon-main { 
            min-width: 24px; 
            font-size: 1.1rem; 
            margin-right: 12px;
            text-align: center;
        }

        .nav-link i.arrow {
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .nav-link:hover { 
            background: rgba(255,255,255,0.05); 
            color: var(--text-sidebar-hover); 
        }
        
        /* Estado Activo y Menú Abierto */
        .nav-link.active, 
        .nav-link[aria-expanded="true"] { 
            background: rgba(var(--primary-rgb), 0.15); 
            color: #818cf8; 
            font-weight: 500;
        }
        
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 15%; height: 70%;
            width: 3px; background: var(--primary); border-radius: 0 4px 4px 0;
        }

        .nav-link[aria-expanded="true"] i.arrow {
            transform: rotate(180deg);
        }

        /* Submenús (Acordeón) */
        .submenu {
            background: var(--bg-submenu);
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            overflow: hidden;
        }
        
        .submenu .nav-link {
            padding: 0.6rem 1rem 0.6rem 3rem; /* Indentación */
            font-size: 0.85rem;
            margin-bottom: 0;
            border-radius: 0;
        }
        
        .submenu .nav-link::before { display: none; } /* Sin línea lateral en submenús */
        .submenu .nav-link.active {
            background: transparent;
            color: white;
            font-weight: 600;
        }
        .submenu .nav-link.active i { color: var(--primary); }

        /* Estilos Colapsados */
        .collapsed .nav-link { justify-content: center; padding: 0.75rem 0; }
        .collapsed .nav-link i.icon-main { margin-right: 0; }
        .collapsed .nav-link span,
        .collapsed .nav-link i.arrow { display: none; }
        .collapsed .submenu { display: none !important; } /* Oculta submenús al colapsar */

        /* Tooltip simple */
        .collapsed .nav-link:hover::after {
            content: attr(data-tooltip);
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
            flex: 1; display: flex; flex-direction: column;
            position: relative; min-width: 0;
        }

        header {
            height: var(--header-h); background: white;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem; border-bottom: 1px solid #e2e8f0;
            box-shadow: var(--shadow); z-index: 40;
        }

        .btn-toggle {
            background: transparent; border: none; font-size: 1.2rem;
            color: var(--text-main); cursor: pointer; padding: 5px 10px;
            border-radius: 5px; transition: background 0.2s;
        }
        .btn-toggle:hover { background: #f1f5f9; }

        /* --- IFRAME & LOADER --- */
        .iframe-wrapper {
            flex: 1; position: relative; background: #f8fafc; overflow: hidden;
        }

        iframe {
            width: 100%; height: 100%; border: none; display: block;
        }

        .loader {
            position: absolute; inset: 0;
            background: rgba(248, 250, 252, 0.9);
            backdrop-filter: blur(2px);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 10; opacity: 0; pointer-events: none;
            transition: opacity 0.3s;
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
            .brand span, .nav-header, .nav-link span, .nav-link i.arrow { display: block !important; }
            .nav-link { justify-content: flex-start !important; }
            .nav-link i.icon-main { margin-right: 12px !important; }
            .nav-link:hover::after { display: none; }
            .collapsed .submenu { display: block !important; }
        }
    </style>
</head>
<body>

    <div class="overlay" id="overlay"></div>

    <nav id="sidebar">
        <div class="brand">
            <i class="fas fa-database"></i>
            <span class="ms-2 fs-5">Sistemas5</span>
        </div>
        
        <div class="menu-scroll" id="menuContainer">
            
            <div class="nav-header">Módulos</div>
            
            <div class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuContabilidad" role="button" aria-expanded="false" data-tooltip="Contabilidad">
                    <i class="fas fa-file-invoice-dollar icon-main"></i>
                    <span>Contabilidad</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <div class="collapse submenu" id="menuContabilidad" data-bs-parent="#menuContainer">
                    <a class="nav-link" href="Asientos_contables_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Asientos Contables
                    </a>
                    <a class="nav-link" href="Asientos_detalles_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Detalles de Asientos
                    </a>
                    <a class="nav-link" href="Movimientos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Movimientos
                    </a>
                    <a class="nav-link" href="Movimientos_detalles_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Detalles Movimientos
                    </a>
                    <a class="nav-link" href="Impuestos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Impuestos
                    </a>
                    <a class="nav-link" href="Puc_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> PUC
                    </a>
                    <a class="nav-link" href="Caja_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Caja
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuInventario" role="button" aria-expanded="false" data-tooltip="Inventario">
                    <i class="fas fa-boxes icon-main"></i>
                    <span>Inventario</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <div class="collapse submenu" id="menuInventario" data-bs-parent="#menuContainer">
                    <a class="nav-link" href="Productos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Productos
                    </a>
                    <a class="nav-link" href="Categorias_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Categorías
                    </a>
                    <a class="nav-link" href="Bodegas_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Bodegas
                    </a>
                    <a class="nav-link" href="Kardex_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Kardex
                    </a>
                    <a class="nav-link" href="Unidades_medida_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Unidades de Medida
                    </a>
                    <a class="nav-link" href="Codigos_alternos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Códigos Alternos
                    </a>
                    <a class="nav-link" href="Impuestos_prodcutos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Impuestos x Producto
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuNomina" role="button" aria-expanded="false" data-tooltip="RRHH y Nómina">
                    <i class="fas fa-users icon-main"></i>
                    <span>RRHH y Nómina</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <div class="collapse submenu" id="menuNomina" data-bs-parent="#menuContainer">
                    <a class="nav-link" href="Empleados_contratos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Contratos Empleados
                    </a>
                    <a class="nav-link" href="Nomina_cabecera_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Cabecera de Nómina
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuComercial" role="button" aria-expanded="false" data-tooltip="Comercial">
                    <i class="fas fa-handshake icon-main"></i>
                    <span>Comercial</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <div class="collapse submenu" id="menuComercial" data-bs-parent="#menuContainer">
                    <a class="nav-link" href="Terceros_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Terceros (Clientes/Prov)
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuConfiguracion" role="button" aria-expanded="false" data-tooltip="Configuración">
                    <i class="fas fa-cogs icon-main"></i>
                    <span>Configuración</span>
                    <i class="fas fa-chevron-down ms-auto arrow"></i>
                </a>
                <div class="collapse submenu" id="menuConfiguracion" data-bs-parent="#menuContainer">
                    <a class="nav-link" href="Empresas_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Empresas
                    </a>
                    <a class="nav-link" href="Sucursales_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Sucursales
                    </a>
                    <a class="nav-link" href="Departamentos_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Departamentos
                    </a>
                    <a class="nav-link" href="Municipios_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Municipios
                    </a>
                    <a class="nav-link" href="Paises_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Países
                    </a>
                    <a class="nav-link" href="Dian_resoluciones_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Resoluciones DIAN
                    </a>
                    <a class="nav-link" href="Tipos_identificacion_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Tipos Identificación
                    </a>
                    <a class="nav-link" href="Tipos_movimiento_view.php" target="contentFrame">
                        <i class="fas fa-minus me-2" style="font-size: 0.5rem;"></i> Tipos Movimiento
                    </a>
                </div>
            </div>
            
            <div class="nav-header mt-4">Sistema</div>
            <a href="../../views/edit.php?bd=sistemas5_repositoryfrom" class="nav-link" data-tooltip="Ajustes Globales">
                <i class="fas fa-sliders-h icon-main"></i>
                <span>Ajustes</span>
            </a>
            <a href="../../views/reports/" class="nav-link" data-tooltip="Estadísticas">
                <i class="fas fa-chart-pie icon-main"></i>
                <span>Estadísticas</span>
            </a>
            <a href="../../" class="nav-link text-danger mt-2" data-tooltip="Cerrar Sesión">
                <i class="fas fa-power-off icon-main"></i>
                <span>Salir</span>
            </a>
        </div>
    </nav>

    <main id="main-content">
        <header>
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle" id="toggleBtn" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="m-0 fw-bold text-secondary" id="pageTitle">Panel Principal</h5>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-sm-block text-end lh-1">
                    <div class="fw-bold small text-dark">Administrador</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Sesión Activa</small>
                </div>
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" 
                     style="width: 38px; height: 38px; font-size: 0.9rem; font-weight: 600;">
                    AD
                </div>
            </div>
        </header>

        <div class="iframe-wrapper">
            <div class="loader" id="loader">
                <div class="spinner"></div>
                <div class="mt-3 text-secondary small fw-medium">Cargando módulo...</div>
            </div>
            
            <iframe name="contentFrame" id="contentFrame" src="Asientos_contables_view.php"></iframe>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const overlay = document.getElementById('overlay');
            const loader = document.getElementById('loader');
            const frame = document.getElementById('contentFrame');
            const menuContainer = document.getElementById('menuContainer');
            const pageTitle = document.getElementById('pageTitle');
            const isMobile = () => window.innerWidth <= 768;

            // 1. ESTADO DEL SIDEBAR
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
                    localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
                    
                    // Cierra los menús desplegables al colapsar para que no se vean mal
                    if(sidebar.classList.contains('collapsed')) {
                        document.querySelectorAll('.collapse.show').forEach(collapseEl => {
                            let bsCollapse = bootstrap.Collapse.getInstance(collapseEl);
                            if(bsCollapse) bsCollapse.hide();
                        });
                    }
                }
            }

            toggleBtn.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);

            // 2. GESTIÓN DE CLICS EN EL MENÚ
            menuContainer.addEventListener('click', (e) => {
                const link = e.target.closest('.nav-link');
                if (!link || link.getAttribute('href') === '#') return;

                // Si es un título de categoría (tiene submenú)
                if (link.hasAttribute('data-bs-toggle')) {
                    // Si el menú está colapsado en PC, expandirlo automáticamente
                    if (sidebar.classList.contains('collapsed') && !isMobile()) {
                        toggleMenu();
                    }
                    return; // Bootstrap JS se encarga de abrir/cerrar el acordeón
                }

                // Si es un link final que carga en el iframe
                if (link.getAttribute('target') === 'contentFrame') {
                    // Limpiar clases activas
                    document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
                    
                    // Marcar este link como activo
                    link.classList.add('active');
                    
                    // Marcar también la categoría padre como activa
                    const parentCollapse = link.closest('.collapse');
                    if(parentCollapse && parentCollapse.previousElementSibling) {
                        parentCollapse.previousElementSibling.classList.add('active');
                    }
                    
                    // Actualizar Título obteniendo el texto (limpiando espacios)
                    const text = link.innerText.trim();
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

            // 3. GESTIÓN DEL IFRAME
            frame.addEventListener('load', () => {
                loader.classList.remove('active');
            });

            frame.addEventListener('loadstart', () => {
                 setTimeout(() => {
                     if(loader.classList.contains('active')) loader.classList.remove('active');
                 }, 4000); // Timeout de 4 segundos
            });
        });
    </script>
</body>
</html>