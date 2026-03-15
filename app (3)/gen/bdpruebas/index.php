<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sb-width: 260px; --sb-width-collapsed: 70px; --header-h: 65px; --primary: #4f46e5; --bg-body: #f1f5f9; --bg-sidebar: #0f172a; --text-sidebar: #94a3b8; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-body); overflow: hidden; margin: 0; display: flex; height: 100vh; }
        #sidebar { width: var(--sb-width); background: var(--bg-sidebar); display: flex; flex-direction: column; transition: width 0.3s; z-index: 50; flex-shrink: 0; white-space: nowrap; }
        #sidebar.collapsed { width: var(--sb-width-collapsed); }
        .brand { height: var(--header-h); display: flex; align-items: center; padding: 0 1.5rem; color: white; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.05); overflow: hidden; }
        .brand i { min-width: 30px; font-size: 1.25rem; color: var(--primary); }
        .collapsed .brand span { opacity: 0; }
        .menu-scroll { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 1rem 0.75rem; }
        .menu-scroll::-webkit-scrollbar { width: 5px; }
        .menu-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .nav-header { font-size: 0.75rem; text-transform: uppercase; color: #475569; margin: 1rem 0 0.5rem 0.5rem; font-weight: 700; }
        .collapsed .nav-header { display: none; }
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: var(--text-sidebar); border-radius: 0.5rem; transition: all 0.2s; margin-bottom: 2px; cursor: pointer; position: relative; }
        .nav-link i { min-width: 24px; font-size: 1.1rem; margin-right: 12px; text-align: center; }
        .nav-link:hover { background: rgba(255,255,255,0.05); color: #e2e8f0; }
        .nav-link.active { background: rgba(79, 70, 229, 0.15); color: #818cf8; font-weight: 500; }
        .nav-link.active::before { content: ''; position: absolute; left: 0; top: 15%; height: 70%; width: 3px; background: var(--primary); border-radius: 0 4px 4px 0; }
        .collapsed .nav-link { justify-content: center; padding: 0.75rem 0; }
        .collapsed .nav-link i { margin-right: 0; }
        .collapsed .nav-link span { display: none; }
        #main-content { flex: 1; display: flex; flex-direction: column; position: relative; min-width: 0; }
        header { height: var(--header-h); background: white; display: flex; align-items: center; justify-content: space-between; padding: 0 1.5rem; border-bottom: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); z-index: 40; }
        .btn-toggle { background: transparent; border: none; font-size: 1.2rem; color: #334155; cursor: pointer; padding: 5px; border-radius: 5px; }
        .btn-toggle:hover { background: #f1f5f9; }
        .iframe-wrapper { flex: 1; position: relative; background: white; overflow: hidden; }
        iframe { width: 100%; height: 100%; border: none; display: block; }
    </style>
</head>
<body>
    <nav id="sidebar">
        <div class="brand"><i class="fas fa-database"></i><span class="ms-2 fs-5 text-truncate">ss</span></div>
        <div class="menu-scroll" id="menuContainer">
            <div class="nav-header">Tablas</div>
            
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Pruebas112_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Pruebas112
                </a>
            </li>
            <li class='nav-item mb-1'>
                <a class='nav-link text-white rounded d-flex align-items-center' href='Creados222_view.php' target='contentFrame'>
                    <i class='fas fa-table me-3'></i> Creados222
                </a>
            </li>
            <div class="nav-header mt-4">Sistema</div>
            <a href="../../views/dashboard.php" class="nav-link text-danger"><i class="fas fa-power-off"></i><span>Salir</span></a>
        </div>
    </nav>
    <main id="main-content">
        <header>
            <div class="d-flex align-items-center gap-3">
                <button class="btn-toggle" id="toggleBtn"><i class="fas fa-bars"></i></button>
                <h5 class="m-0 fw-bold text-secondary" id="pageTitle">Panel Principal</h5>
            </div>
        </header>
        <div class="iframe-wrapper">
            <iframe name="contentFrame" id="contentFrame" src="Pruebas112_view.php"></iframe>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const menuContainer = document.getElementById('menuContainer');
            const pageTitle = document.getElementById('pageTitle');

            if (window.innerWidth > 768 && localStorage.getItem('sidebarState') === 'collapsed') {
                sidebar.classList.add('collapsed');
            }

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded');
            });

            menuContainer.addEventListener('click', (e) => {
                const link = e.target.closest('.nav-link');
                if (!link || link.href.includes('dashboard.php')) return;
                
                if (link.getAttribute('target') === 'contentFrame') {
                    document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
                    link.classList.add('active');
                    const text = link.querySelector('span')?.innerText;
                    if(text) pageTitle.innerText = text;
                }
            });
        });
    </script>
</body>
</html>