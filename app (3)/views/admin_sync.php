<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB Sync Manager Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .bg-glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-slate-900 text-slate-200 min-h-screen font-sans">

    <nav class="bg-slate-800 border-b border-slate-700 p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-lg text-white">
                    <i class="fas fa-database fa-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-xl tracking-tight">Sync<span class="text-blue-500">Master</span></h1>
                    <p class="text-[10px] uppercase text-slate-400 font-bold tracking-widest">Database Synchronizer</p>
                </div>
            </div>
            <div class="flex bg-slate-700 rounded-lg p-1">
                <button onclick="switchTab('config')" id="btn-tab-config" class="px-4 py-2 rounded-md text-sm font-medium transition active bg-blue-600 text-white">
                    <i class="fas fa-cog mr-2"></i>Configuración
                </button>
                <button onclick="switchTab('dashboard')" id="btn-tab-dashboard" class="px-4 py-2 rounded-md text-sm font-medium transition text-slate-400 hover:text-white">
                    <i class="fas fa-sync mr-2"></i>Sincronización
                </button>
            </div>
        </div>
    </nav>

    <main class="container mx-auto py-8 px-4">
        
        <div id="tab-config" class="tab-content active space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-slate-800 rounded-xl p-6 border border-slate-700 shadow-xl">
                        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                            <i class="fas fa-id-card text-blue-500"></i> Perfiles de Sync
                        </h2>
                        <div id="profiles-list" class="space-y-2 mb-4">
                            </div>
                        <button onclick="showNewProfileModal()" class="w-full py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm transition border border-dashed border-slate-500">
                            <i class="fas fa-plus mr-2"></i>Nuevo Perfil
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <form id="config-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-slate-800 rounded-xl p-6 border border-slate-700 shadow-xl relative overflow-hidden">
                                <div class="absolute top-0 right-0 p-2 bg-green-600/20 text-green-500 text-[10px] font-bold px-3 rounded-bl-xl">ORIGEN LOCAL</div>
                                <h3 class="font-bold mb-4 text-slate-400 uppercase text-xs tracking-widest">Base de Datos Local</h3>
                                <div class="space-y-3">
                                    <input type="text" name="local_host" placeholder="Host (localhost)" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    <input type="text" name="local_db" placeholder="Nombre de BD" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="local_user" placeholder="Usuario" class="bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                        <input type="password" name="local_pass" placeholder="Password" class="bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-800 rounded-xl p-6 border border-slate-700 shadow-xl relative overflow-hidden">
                                <div class="absolute top-0 right-0 p-2 bg-blue-600/20 text-blue-500 text-[10px] font-bold px-3 rounded-bl-xl">DESTINO WEB</div>
                                <h3 class="font-bold mb-4 text-slate-400 uppercase text-xs tracking-widest">Base de Datos Web / API</h3>
                                <div class="space-y-3">
                                    <input type="text" name="web_url" placeholder="URL de la API (opcional)" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm text-blue-300">
                                    <input type="text" name="web_host" placeholder="Host Remoto (si es conexión directa)" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    <input type="text" name="web_db" placeholder="Nombre de BD Remota" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    <div class="grid grid-cols-2 gap-2">
                                        <input type="text" name="web_user" placeholder="Usuario" class="bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                        <input type="password" name="web_pass" placeholder="Password" class="bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-800 rounded-xl p-6 border border-slate-700 shadow-xl">
                            <h3 class="font-bold mb-4 text-slate-400 uppercase text-xs">Ajustes de Sincronización</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Modo</label>
                                    <select name="sync_mode" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                        <option value="bidirectional">Bidireccional (Ambos)</option>
                                        <option value="local_to_web">Solo Local ➔ Web</option>
                                        <option value="web_to_local">Solo Web ➔ Local</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-slate-500 mb-1">Conflicto</label>
                                    <select name="conflict_resolution" class="w-full bg-slate-900 border border-slate-700 rounded-lg p-2 text-sm">
                                        <option value="local_wins">Local tiene prioridad</option>
                                        <option value="web_wins">Web tiene prioridad</option>
                                        <option value="timestamp">Fecha más reciente</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" onclick="saveActiveConfig()" class="w-full bg-blue-600 hover:bg-blue-500 py-2 rounded-lg font-bold transition">
                                        <i class="fas fa-save mr-2"></i>Guardar Cambios
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="tab-dashboard" class="tab-content space-y-6">
            <div class="flex flex-wrap gap-4 mb-6">
                <div id="conn-local-indicator" class="bg-slate-800 px-4 py-2 rounded-full border border-slate-700 flex items-center gap-2 text-xs">
                    <span class="w-2 h-2 rounded-full bg-slate-500"></span> Local: Desconectado
                </div>
                <div id="conn-web-indicator" class="bg-slate-800 px-4 py-2 rounded-full border border-slate-700 flex items-center gap-2 text-xs">
                    <span class="w-2 h-2 rounded-full bg-slate-500"></span> Web: Desconectado
                </div>
                <button onclick="checkConnections()" class="text-xs text-blue-400 hover:underline">Re-comprobar</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <div class="lg:col-span-3 bg-slate-800 rounded-xl overflow-hidden border border-slate-700">
                    <div class="p-4 bg-slate-700/50 flex justify-between items-center">
                        <h2 class="font-bold">Tablas en Sincronía</h2>
                        <button onclick="syncAll()" class="bg-blue-600 hover:bg-blue-500 px-4 py-1.5 rounded text-xs font-bold transition">
                            Sincronizar Todo Ahora
                        </button>
                    </div>
                    <table class="w-full text-sm">
                        <thead class="bg-slate-900/50 text-slate-400">
                            <tr>
                                <th class="p-4 text-left">Nombre de Tabla</th>
                                <th class="p-4 text-left">Estado</th>
                                <th class="p-4 text-center">Registros</th>
                                <th class="p-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="sync-table-body">
                            </tbody>
                    </table>
                </div>

                <div class="bg-black/30 rounded-xl p-4 border border-slate-700 h-[500px] flex flex-col font-mono text-[10px]">
                    <h3 class="text-slate-500 uppercase mb-2 border-b border-slate-800 pb-2">Terminal de Eventos</h3>
                    <div id="terminal-output" class="flex-1 overflow-y-auto space-y-1 text-slate-300">
                        <div class="text-blue-500">Esperando orden...</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const API_URL = 'SyncController.php';
        let activeProfile = 'default';

        // Navegación entre pestañas
        function switchTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            document.getElementById('tab-' + tabId).classList.add('active');
            
            document.querySelectorAll('nav button').forEach(el => el.classList.remove('bg-blue-600', 'text-white'));
            document.getElementById('btn-tab-' + tabId).classList.add('bg-blue-600', 'text-white');

            if(tabId === 'dashboard') checkConnections();
        }

        async function callApi(action, data = {}) {
            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ action, ...data })
                });
                return await response.json();
            } catch (e) {
                console.error("Error API:", e);
                logTerminal("ERROR: No se pudo contactar con el controlador", "red");
            }
        }

        function logTerminal(msg, color = "blue") {
            const out = document.getElementById('terminal-output');
            const time = new Date().toLocaleTimeString();
            const colors = { blue: 'text-blue-400', green: 'text-green-400', red: 'text-red-400', yellow: 'text-yellow-400' };
            out.innerHTML += `<div class="${colors[color]}">[${time}] ${msg}</div>`;
            out.scrollTop = out.scrollHeight;
        }

        // Cargar perfiles y configuración activa
        async function loadAppData() {
            const res = await callApi('get_config');
            if(res.success) {
                renderProfiles(res.config); // Nota: ajusté esto según tu estructura XML
                fillForm(res.config);
            }
            
            // Cargar perfiles desde el método loadProfiles de tu controlador
            const profilesRes = await callApi('get_status'); // Usamos status para ver qué tablas hay
            if(profilesRes.success) {
                renderSyncTables(profilesRes.status.tables);
            }
        }

        function renderProfiles(config) {
            const list = document.getElementById('profiles-list');
            // Aquí simularíamos la lista de perfiles, en producción recorrerías res.profiles
            list.innerHTML = `
                <div class="p-3 rounded-lg bg-blue-600/10 border border-blue-600/50 flex justify-between items-center">
                    <span class="text-sm font-bold">Perfil Activo</span>
                    <i class="fas fa-check-circle text-blue-500"></i>
                </div>
            `;
        }

        function fillForm(config) {
            const f = document.getElementById('config-form');
            f.local_host.value = config.local_db.host;
            f.local_db.value = config.local_db.database;
            f.local_user.value = config.local_db.username;
            f.local_pass.value = config.local_db.password;

            f.web_url.value = config.web_db.url;
            f.web_host.value = config.web_db.host;
            f.web_db.value = config.web_db.database;
            f.web_user.value = config.web_db.username;
            f.web_pass.value = config.web_db.password;

            f.sync_mode.value = config.sync_settings.mode;
            f.conflict_resolution.value = config.sync_settings.conflict_resolution;
        }

        async function saveActiveConfig() {
            const f = document.getElementById('config-form');
            const updates = {
                config: {
                    local_db: {
                        host: f.local_host.value,
                        database: f.local_db.value,
                        username: f.local_user.value,
                        password: f.local_pass.value,
                        enabled: true
                    },
                    web_db: {
                        url: f.web_url.value,
                        host: f.web_host.value,
                        database: f.web_db.value,
                        username: f.web_user.value,
                        password: f.web_pass.value,
                        enabled: true
                    },
                    sync_settings: {
                        mode: f.sync_mode.value,
                        conflict_resolution: f.conflict_resolution.value
                    }
                }
            };

            logTerminal("Guardando configuración...", "yellow");
            const res = await callApi('save_config', updates);
            if(res.success) {
                logTerminal("Configuración guardada con éxito", "green");
                checkConnections();
            }
        }

        async function checkConnections() {
            logTerminal("Verificando enlaces...");
            const res = await callApi('test_connections');
            
            const localInd = document.getElementById('conn-local-indicator');
            const webInd = document.getElementById('conn-web-indicator');

            if(res.connections.local) {
                localInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Local: Conectado';
                logTerminal("Local DB OK", "green");
            } else {
                localInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-red-500"></span> Local: Falló';
            }

            if(res.connections.web) {
                webInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span> Web: Conectado';
                logTerminal("Web Link OK", "green");
            } else {
                webInd.innerHTML = '<span class="w-2 h-2 rounded-full bg-red-500"></span> Web: Falló';
            }
        }

        function renderSyncTables(tables) {
            const tbody = document.getElementById('sync-table-body');
            tbody.innerHTML = '';
            for (const [name, info] of Object.entries(tables)) {
                tbody.innerHTML += `
                    <tr class="border-b border-slate-700/50 hover:bg-slate-700/20 transition">
                        <td class="p-4 font-mono text-blue-400">${name}</td>
                        <td class="p-4 text-[10px]">
                            <span class="text-slate-500">Último:</span> ${info.last_sync || 'N/A'}<br>
                            <span class="text-slate-500">Modo:</span> ${info.direction}
                        </td>
                        <td class="p-4 text-center text-slate-400">${info.sync_count}</td>
                        <td class="p-4 text-right">
                            <button onclick="syncSingleTable('${name}')" class="bg-slate-700 hover:bg-blue-600 p-2 rounded transition">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }
        }

        async function syncSingleTable(name) {
            logTerminal(`Sincronizando tabla ${name}...`, "blue");
            const res = await callApi('sync_table', { table_name: name });
            if(res.success) {
                logTerminal(`✓ ${name} terminada.`, "green");
                loadAppData(); // Recargar conteos
            } else {
                logTerminal(`✗ Error en ${name}: ${res.error}`, "red");
            }
        }

        async function syncAll() {
            logTerminal("Iniciando sincronización masiva...", "yellow");
            const res = await callApi('sync_all');
            if(res.success) {
                logTerminal(`Sincronización completa. Tablas procesadas: ${res.total_tables}`, "green");
                loadAppData();
            }
        }

        window.onload = loadAppData;
    </script>
</body>
</html>