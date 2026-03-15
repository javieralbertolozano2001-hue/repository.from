<!DOCTYPE html>
<?php
// Al inicio de dashboard.php
$base_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
?>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | DB Manager</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --sidebar-width: 260px;
            --header-height: 70px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body { background-color: var(--bg-body); color: var(--text-main); height: 100vh; overflow: hidden; display: flex; }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            color: white;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 50;
        }

        .logo {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo i { color: var(--primary); margin-right: 0.75rem; }

        .nav-links { flex: 1; padding: 1.5rem 0.75rem; overflow-y: auto; }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); }
        .nav-item i { width: 1.5rem; margin-right: 0.75rem; text-align: center; }

        /* --- Main Content --- */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; position: relative; }

        /* Header */
        .header {
            height: var(--header-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }

        .toggle-btn { background: none; border: none; font-size: 1.25rem; color: var(--secondary); cursor: pointer; display: none; }
        
        .header-status {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: #f8fafc;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            border: 1px solid var(--border);
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .dot { width: 8px; height: 8px; border-radius: 50%; }
        .dot.connected { background: var(--success); box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2); }
        .dot.disconnected { background: var(--danger); }

        /* Content Scroll Area */
        .scroll-area {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
        }

        /* --- Cards & Widgets --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: var(--bg-card);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-title { font-size: 1.1rem; font-weight: 600; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; }

        /* Connection Controls */
        .control-group { display: flex; gap: 0.75rem; flex-wrap: wrap; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            gap: 0.5rem;
        }

        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.2); }
        .btn-success { background: var(--success); color: white; }
        .btn-secondary { background: white; border: 1px solid var(--border); color: var(--text-main); }
        .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; }
        
        .btn:disabled { opacity: 0.7; cursor: not-allowed; }

        /* Form Elements */
        .input-group { margin-bottom: 1rem; }
        .input-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        .input-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

        /* Data Table */
        .table-wrapper {
            background: var(--bg-card);
            border-radius: 1rem;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .toolbar { padding: 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .search-bar { position: relative; width: 300px; max-width: 100%; }
        .search-bar i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--secondary); }
        .search-bar input { width: 100%; padding-left: 2.5rem; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 1rem 1.5rem; background: #f8fafc; font-weight: 600; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--secondary); }
        td { padding: 1rem 1.5rem; border-top: 1px solid var(--border); font-size: 0.95rem; }
        tr:hover td { background: #f8fafc; }

        .action-btn { background: none; border: none; cursor: pointer; color: var(--secondary); padding: 0.4rem; border-radius: 0.25rem; transition: color 0.2s; }
        .action-btn:hover { background: #f1f5f9; color: var(--primary); }
        .action-btn.delete:hover { color: var(--danger); }

        /* Toasts */
        .toast-container { position: fixed; bottom: 2rem; right: 2rem; z-index: 100; display: flex; flex-direction: column; gap: 0.75rem; }
        .toast {
            background: white; padding: 1rem 1.5rem; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            display: flex; align-items: center; gap: 0.75rem; animation: slideIn 0.3s ease; border-left: 4px solid transparent; min-width: 300px;
        }
        .toast.success { border-left-color: var(--success); }
        .toast.error { border-left-color: var(--danger); }
        .toast.warning { border-left-color: var(--warning); }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

        /* Modal */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 60; display: none; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s; }
        .modal-overlay.active { display: flex; opacity: 1; }
        .modal-card { background: white; width: 90%; max-width: 500px; border-radius: 1rem; padding: 2rem; transform: scale(0.95); transition: transform 0.2s; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .modal-overlay.active .modal-card { transform: scale(1); }

        /* --- Responsive Tweaks --- */
        @media (max-width: 1024px) {
            .sidebar { position: fixed; left: -100%; height: 100%; box-shadow: 5px 0 25px rgba(0,0,0,0.1); }
            .sidebar.active { left: 0; }
            .toggle-btn { display: block; }
            .header { padding: 0 1rem; }
        }

        @media (max-width: 768px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .control-group { width: 100%; }
            .control-group .btn { flex: 1; }
            
            /* Responsive Table -> Cards */
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            tr { border: 1px solid var(--border); margin-bottom: 1rem; border-radius: 0.75rem; background: white; padding: 1rem; }
            td { border: none; padding: 0.5rem 0; position: relative; padding-left: 50%; display: flex; justify-content: space-between; align-items: center; }
            td:before { position: absolute; left: 0; width: 45%; white-space: nowrap; font-weight: 600; color: var(--secondary); content: attr(data-label); }
            .action-cell { justify-content: flex-end; gap: 0.5rem; padding-left: 0; margin-top: 1rem; border-top: 1px solid var(--border); padding-top: 1rem; }
            .action-cell:before { display: none; }
        }
    </style>
</head>

<body>

    <div class="toast-container" id="toastContainer"></div>

    <div class="modal-overlay" id="configModal">
        <div class="modal-card">
            <div class="card-header" style="margin-bottom: 1.5rem;">
                <h3 class="card-title"><i class="fas fa-server"></i> Configurar Conexión</h3>
                <button class="action-btn" onclick="toggleModal('configModal')"><i class="fas fa-times"></i></button>
            </div>
            
            <div class="input-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Host</label>
                <input type="text" id="modalHost" class="input-control" placeholder="localhost">
            </div>
            <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="input-group">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Puerto</label>
                    <input type="text" id="modalPort" class="input-control" placeholder="3306">
                </div>
                <div class="input-group">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Usuario</label>
                    <input type="text" id="modalUsername" class="input-control" placeholder="root">
                </div>
            </div>
            <div class="input-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Contraseña</label>
                <input type="password" id="modalPassword" class="input-control">
            </div>
            <div class="input-group">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Motor BD</label>
                <select id="modalDbType" class="input-control">
                    <option value="mysql">MySQL</option>
                    <option value="postgresql">PostgreSQL</option>
                    <option value="sqlserver">SQL Server</option>
                </select>
            </div>

            <div class="control-group" style="margin-top: 2rem;">
                <button class="btn btn-secondary" onclick="testConnection()" id="btnTest">
                    <i class="fas fa-plug"></i> Probar
                </button>
                <button class="btn btn-primary" onclick="saveConnectionConfig()" style="flex:1;">
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>

    <nav class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-layer-group"></i> DB Manager
        </div>
        <div class="nav-links">
            <a href="#" class="nav-item active"><i class="fas fa-database"></i> Bases de Datos</a>
            <a href="#" class="nav-item" onclick="toggleModal('configModal')"><i class="fas fa-sliders-h"></i> Configuración</a>
            <a href="../views/reports" class="nav-item"><i class="fas fa-chart-pie"></i> Reportes</a>
            <a href="../views/admin_sync.php" class="nav-item" id="link-sync" onclick="switchMainView('sync')"><i class="fas fa-sync-alt"></i> Sincronización Web</a>
        </div>
    </nav>

    <main class="main-content">
        <header class="header">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <button class="toggle-btn" onclick="document.getElementById('sidebar').classList.toggle('active')">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 style="font-size: 1.25rem; font-weight: 600;">Dashboard</h2>
            </div>

            <div class="header-status">
                <div class="status-badge">
                    <div class="dot disconnected" id="statusDot"></div>
                    <span id="statusText">Desconectado</span>
                </div>
                <small class="text-muted" id="lastConnectionTime" style="display: none; border-left: 1px solid #ccc; padding-left: 10px;">--:--</small>
            </div>
        </header>

        <div class="scroll-area">
            
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-plus-circle" style="color: var(--primary);"></i> Nueva Base de Datos</h3>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="text" id="dbName" class="input-control" placeholder="nombre_bd_nueva" style="flex: 1;">
                        <button class="btn btn-primary" onclick="createDatabase()" id="btnCreate">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <small style="color: var(--secondary); display: block; margin-top: 0.5rem;">Solo letras minúsculas, números y guiones bajos.</small>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-network-wired" style="color: var(--success);"></i> Control de Conexión</h3>
                    </div>
                    <div class="control-group">
                        <button class="btn btn-success" onclick="manualConnect()" id="btnConnect" style="flex: 1;">
                            <i class="fas fa-power-off"></i> Conectar
                        </button>
                        <button class="btn btn-danger" onclick="manualDisconnect()" id="btnDisconnect" style="flex: 1;">
                            <i class="fas fa-times"></i> Desconectar
                        </button>
                        <button class="btn btn-secondary" onclick="loadDatabases()" title="Refrescar">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <div style="margin-top: 1rem; font-size: 0.85rem; color: var(--secondary);">
                        Host Actual: <strong id="displayHost">localhost</strong>
                    </div>
                </div>
            </div>

            <div class="table-wrapper">
                <div class="toolbar">
                    <h3 class="card-title">Bases de Datos <span style="background: var(--bg-body); padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; margin-left: 10px;" id="dbCount">0</span></h3>
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" class="input-control" placeholder="Buscar..." onkeyup="filterTable()">
                    </div>
                </div>

                <div id="loadingState" style="padding: 3rem; text-align: center; color: var(--secondary); display: none;">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p style="margin-top: 1rem;">Cargando recursos...</p>
                </div>

                <div id="emptyState" style="padding: 3rem; text-align: center; color: var(--secondary); display: none;">
                    <i class="fas fa-server fa-3x" style="opacity: 0.3; margin-bottom: 1rem;"></i>
                    <p>No hay conexión establecida o no se encontraron bases de datos.</p>
                </div>

                <table id="dbTable">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Nombre</th>
                            <th>Tamaño</th>
                            <th>Tablas</th>
                            <th>Motor</th>
                            <th style="text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem; text-align: center; color: var(--secondary); font-size: 0.8rem;">
                &copy; <?php echo date("Y"); ?> DB Manager Pro v2.5
            </div>
        </div>
    </main>

    <script>
        // --- CONSTANTES ---
        const CONTROLLER_URL = '../app/ConfiguradorController.php';
        
        // --- ESTADO GLOBAL ---
        let appState = {
            connected: false,
            databases: [],
            config: { host: 'localhost', port: '3306', username: 'root', dbType: 'mysql' }
        };

        // --- UTILS ---
        const $ = (id) => document.getElementById(id);
        
        function showToast(msg, type = 'success') {
            const container = $('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-circle' : 'info-circle')}" style="color: var(--${type})"></i>
                <span style="font-weight: 500; font-size: 0.9rem;">${msg}</span>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        function toggleModal(id) {
            const el = $(id);
            el.classList.toggle('active');
            if(el.classList.contains('active')) {
                // Rellenar datos actuales
                $('modalHost').value = appState.config.host || 'localhost';
                $('modalPort').value = appState.config.port || '3306';
                $('modalUsername').value = appState.config.username || 'root';
                $('modalDbType').value = appState.config.dbType || 'mysql';
            }
        }

        async function apiCall(action, data = {}) {
            try {
                const res = await fetch(CONTROLLER_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action, ...data })
                });
                return await res.json();
            } catch (e) {
                console.error(e);
                return { success: false, error: 'Error de comunicación con el servidor' };
            }
        }

        function updateUIStatus(connected, lastTime = null) {
            appState.connected = connected;
            const dot = $('statusDot');
            const text = $('statusText');
            
            if (connected) {
                dot.className = 'dot connected';
                text.textContent = 'Conectado';
                text.style.color = 'var(--success)';
                if(lastTime) {
                    $('lastConnectionTime').style.display = 'inline';
                    $('lastConnectionTime').textContent = lastTime;
                }
                loadDatabases();
            } else {
                dot.className = 'dot disconnected';
                text.textContent = 'Desconectado';
                text.style.color = 'var(--danger)';
                $('lastConnectionTime').style.display = 'none';
                $('tableBody').innerHTML = '';
                $('emptyState').style.display = 'block';
                $('dbTable').style.display = 'none';
            }
        }

        // --- FUNCIONES PRINCIPALES ---

        async function init() {
            const res = await apiCall('get_status');
            if (res.success) {
                appState.config = res.config || appState.config;
                $('displayHost').innerText = appState.config.host;
                updateUIStatus(res.connected, res.lastModified);
            }
        }

        async function manualConnect() {
            const btn = $('btnConnect');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            
            const res = await apiCall('manual_connect');
            
            if (res.success) {
                showToast(res.message);
                updateUIStatus(true, new Date().toLocaleTimeString());
            } else {
                showToast(res.error, 'error');
                updateUIStatus(false);
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-power-off"></i> Conectar';
        }

        async function manualDisconnect() {
            if(!confirm('¿Detener conexión?')) return;
            const res = await apiCall('manual_disconnect');
            if (res.success) {
                showToast('Desconectado correctamente', 'warning');
                updateUIStatus(false);
            }
        }

        async function loadDatabases() {
            if (!appState.connected) return;
            
            $('loadingState').style.display = 'block';
            $('emptyState').style.display = 'none';
            $('dbTable').style.display = 'none';

            const res = await apiCall('get_databases');
            $('loadingState').style.display = 'none';

            if (res.success && res.databases.length > 0) {
                appState.databases = res.databases;
                renderTable(res.databases);
                $('dbTable').style.display = 'table';
            } else {
                $('emptyState').style.display = 'block';
                if(res.error) showToast(res.error, 'error');
            }
        }

        function renderTable(data) {
            const tbody = $('tableBody');
            tbody.innerHTML = '';
            $('dbCount').innerText = data.length;

            data.forEach((db, i) => {
                const tr = document.createElement('tr');
                // Lógica de Responsividad: data-label es vital para la vista móvil
                tr.innerHTML = `
                    <td data-label="#">${i + 1}</td>
                    <td data-label="Nombre">
                        <div style="font-weight: 600; color: var(--primary);">
                            ${db.name}
                            ${db.system ? '<i class="fas fa-shield-alt text-muted" style="margin-left:5px; font-size:0.7em" title="Sistema"></i>' : ''}
                        </div>
                    </td>
                    <td data-label="Tamaño">${formatBytes(db.size)}</td>
                    <td data-label="Tablas">${db.tables || 0}</td>
                    <td data-label="Motor" style="text-transform: capitalize;">${appState.config.dbType}</td>
                    <td data-label="Acciones" class="action-cell">
                        <button class="action-btn" title="Ver Tablas" onclick="goToSchemes('${db.name}')"><i class="fas fa-eye"></i></button>
                        <button class="action-btn" title="IDE SQL" onclick="goToIDE('${db.name}')"><i class="fas fa-terminal"></i></button>
                        ${!db.system ? `<button class="action-btn delete" title="Eliminar" onclick="deleteDb('${db.name}')"><i class="fas fa-trash"></i></button>` : ''}
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        async function createDatabase() {
            const input = $('dbName');
            const name = input.value.trim();
            if(!name) return showToast('Ingresa un nombre válido', 'warning');
            
            const btn = $('btnCreate');
            btn.disabled = true;
            
            const res = await apiCall('create_database', { name });
            if(res.success) {
                showToast('Base de datos creada');
                input.value = '';
                loadDatabases();
            } else {
                showToast(res.error, 'error');
            }
            btn.disabled = false;
        }

        async function deleteDb(name) {
            if(!confirm(`¿ELIMINAR "${name}"? Esta acción es irreversible.`)) return;
            const res = await apiCall('drop_database', { name });
            if(res.success) {
                showToast('Base de datos eliminada', 'success');
                loadDatabases();
            } else {
                showToast(res.error, 'error');
            }
        }

        // --- NAVEGACIÓN Y CONFIGURACIÓN ---

        function goToSchemes(dbName) {
            apiCall('set_current_database', { database: dbName }).then(res => {
                if(res.success) window.location.href = '../views/schemes.php?bd=' + dbName;
            });
        }
        
        function goToIDE(dbName) {
            window.location.href = '../views/ide.php?bd=' + dbName;
        }

        function filterTable() {
            const term = $('searchInput').value.toLowerCase();
            const filtered = appState.databases.filter(db => db.name.toLowerCase().includes(term));
            renderTable(filtered);
        }

        async function testConnection() {
            const btn = $('btnTest');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ...';
            
            const tempConfig = {
                host: $('modalHost').value,
                port: $('modalPort').value,
                username: $('modalUsername').value,
                password: $('modalPassword').value,
                dbType: $('modalDbType').value
            };

            const res = await apiCall('test_temporary', { test_config: tempConfig });
            if(res.success) showToast('Conexión Exitosa', 'success');
            else showToast('Fallo: ' + res.error, 'error');
            
            btn.innerHTML = '<i class="fas fa-plug"></i> Probar';
        }

        async function saveConnectionConfig() {
            const newConfig = {
                host: $('modalHost').value,
                port: $('modalPort').value,
                username: $('modalUsername').value,
                password: $('modalPassword').value,
                dbType: $('modalDbType').value
            };
            
            const res = await apiCall('update_config_only', { config: newConfig });
            if(res.success) {
                showToast('Configuración guardada');
                toggleModal('configModal');
                $('displayHost').innerText = newConfig.host;
            } else {
                showToast(res.error, 'error');
            }
        }

        function formatBytes(bytes, decimals = 2) {
            if (!bytes) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(decimals)) + ' ' + sizes[i];
        }

        // Permitir Enter en input de creación
        $('dbName').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') createDatabase();
        });

        // Inicio
        document.addEventListener('DOMContentLoaded', init);

    </script>
</body>
</html>