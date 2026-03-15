<?php
// views/schemes.php - VERSIÓN DEFINITIVA: RELACIONES AUTOMÁTICAS (BD/XML) + GPU RENDERING

try {
    if (!file_exists(__DIR__ . '/../app/ConfiguradorController.php'))
        throw new Exception("Error base: Faltan controladores.");
    require_once __DIR__ . '/../app/ConfiguradorController.php';
    require_once __DIR__ . '/../app/SchemaController.php';
    require_once __DIR__ . '/../app/ViewSchemaController.php';
} catch (Exception $e) {
    die("<h3 style='color:red;text-align:center;margin-top:50px'>Error Crítico: " . $e->getMessage() . "</h3>");
}

$config = ConfiguradorController::loadConfig();
$selectedDatabase = $_GET['bd'] ?? $config['current_database'] ?? '';
$isConnected = $config['connected'] ?? false;

$error = '';
$tablesJson = '[]';
$fuenteDatos = '';

function mapToUIType($mysqlType, $key)
{
    if ($key === 'PRI')
        return 'pk';
    $mt = strtolower($mysqlType);
    if (strpos($mt, 'int') !== false)
        return 'number';
    if (strpos($mt, 'tinyint') !== false || strpos($mt, 'boolean') !== false)
        return 'boolean';
    if (strpos($mt, 'date') !== false)
        return 'date';
    if (strpos($mt, 'time') !== false)
        return 'time';
    return 'text';
}

// FUNCIÓN CLAVE: OBTENER RELACIONES REALES DE LA BD
function getForeignKeysFromDB($dbname, $config)
{
    $fks = [];
    try {
        // Intenta conectar usando credenciales de config o defaults comunes
        $host = $config['db_host'] ?? 'localhost';
        $user = $config['db_user'] ?? 'root';
        $pass = $config['db_pass'] ?? '';

        $mysqli = new mysqli($host, $user, $pass, $dbname);
        if ($mysqli->connect_error)
            return [];

        $sql = "SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME 
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = '$dbname' AND REFERENCED_TABLE_NAME IS NOT NULL";

        $result = $mysqli->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $fks[$row['TABLE_NAME']][$row['COLUMN_NAME']] = $row['REFERENCED_TABLE_NAME'];
            }
        }
        $mysqli->close();
    } catch (Exception $e) { /* Silencioso si falla conexión directa */
    }
    return $fks;
}

if (empty($selectedDatabase)) {
    $error = 'Base de datos no seleccionada.';
} else {
    try {
        if ($selectedDatabase !== ($config['current_database'] ?? '')) {
            ConfiguradorController::setCurrentDatabase($selectedDatabase);
        }

        $view = new ViewSchemaController();
        $schema = new SchemaController();
        $schema->setDatabase($selectedDatabase);

        $xmlData = $view->getEsquemaBD($selectedDatabase);

        if ($xmlData && !empty($xmlData['tablas'])) {
            // A. CARGA DESDE XML (Mantiene posiciones y configs)
            $fuenteDatos = 'xml';
            $tempTables = [];
            foreach ($xmlData['tablas'] as $t) {
                $cols = [];
                foreach ($t['columnas'] as $c) {
                    $cols[] = [
                        'name' => (string) $c['nombre'],
                        'type' => (string) $c['tipo'],
                        'db_type' => (string) ($c['db_type'] ?? 'LONGTEXT'),
                        'target' => isset($c['fk']['tabla']) ? (string) $c['fk']['tabla'] : null
                    ];
                }
                $tempTables[] = [
                    'id' => 'tbl_' . md5((string) $t['nombre']),
                    'name' => (string) $t['nombre'],
                    'x' => isset($t['x']) ? (int) $t['x'] : 0,
                    'y' => isset($t['y']) ? (int) $t['y'] : 0,
                    'api' => (string) ($t['api'] ?? 'true'),
                    'ws' => (string) ($t['ws'] ?? 'false'),
                    'local' => (string) ($t['local'] ?? 'true'),
                    'web' => (string) ($t['web'] ?? 'true'),
                    'gen_crud' => (string) ($t['gen_crud'] ?? 'true'),
                    'columns' => $cols
                ];
            }
            $tablesJson = json_encode($tempTables);

        } else {
            // B. CARGA DESDE BD (Lee estructura real + Relaciones FK)
            if ($isConnected) {
                $res = $schema->getTables();
                if (isset($res['success']) && $res['success']) {
                    $fuenteDatos = 'mysql_imported';

                    // PASO CRÍTICO: Leer FKs reales para dibujar líneas
                    $dbFks = getForeignKeysFromDB($selectedDatabase, $config);

                    $tempTables = [];
                    foreach ($res['tables'] as $tbl) {
                        $tableName = $tbl['name'];

                        // Config por defecto
                        $configTabla = [
                            'api' => 'true',
                            'ws' => 'false',
                            'local' => 'true',
                            'web' => 'true',
                            'gen_crud' => 'true',
                            'label' => ucfirst($tableName),
                            'columnas' => []
                        ];

                        $colsVisual = [];
                        foreach ($tbl['columns'] as $col) {
                            $colName = $col['name'];
                            $uiType = mapToUIType($col['type'], $col['key']);
                            $dbType = 'LONGTEXT';
                            $target = null;

                            // Detectar FK desde la BD
                            if (isset($dbFks[$tableName][$colName])) {
                                $uiType = 'select_tabla'; // Forzar tipo visual de relación
                                $target = $dbFks[$tableName][$colName];
                                $dbType = 'INT';
                            }

                            if ($uiType === 'pk')
                                $dbType = 'INT AUTO_INCREMENT PRIMARY KEY';
                            if (substr($colName, -3) === '_id' && !$target) {
                                $dbType = 'INT';
                                $uiType = 'number';
                            }

                            // Guardar en XML
                            $configTabla['columnas'][] = [
                                'nombre' => $colName,
                                'tipo' => $uiType,
                                'label' => ucfirst($colName),
                                'requerido' => $col['nullable'] ? 'false' : 'true',
                                'db_type' => $dbType,
                                'fk' => $target ? ['tabla' => $target, 'campo' => 'id'] : null
                            ];

                            // Guardar para Visualización inmediata
                            $colsVisual[] = [
                                'name' => $colName,
                                'type' => $uiType,
                                'db_type' => $dbType,
                                'target' => $target // ¡Aquí está la magia para el dibujo!
                            ];
                        }

                        // Guardar el XML inicial automáticamente
                        $view->guardarTabla($selectedDatabase, $tableName, $configTabla);

                        $tempTables[] = [
                            'id' => 'tbl_' . md5($tableName),
                            'name' => $tableName,
                            'x' => 0,
                            'y' => 0,
                            'api' => 'true',
                            'ws' => 'false',
                            'local' => 'true',
                            'web' => 'true',
                            'gen_crud' => 'true',
                            'columns' => $colsVisual
                        ];
                    }
                    $tablesJson = json_encode($tempTables);
                } else {
                    $error = 'Error BD: ' . ($res['error'] ?? 'Desconocido');
                }
            } else {
                $fuenteDatos = 'new';
                $tablesJson = '[]';
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
$selectedDatabaseJs = addslashes($selectedDatabase);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Schema Pro: <?php echo htmlspecialchars($selectedDatabase); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f1f5f9;
            --accent: #2563eb;
            --text: #0f172a;
            --border: #cbd5e1;
            --card: #ffffff;
            --header-h: 50px;
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            background: var(--bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            overflow: hidden;
            color: var(--text);
        }

        /* Estilos Específicos de Botones */
        .btn-panic {
            background: #475569;
            border-color: #64748b;
        }

        .btn-reset {
            background: #b91c1c;
            border-color: #ef4444;
            color: white;
        }

        /* Rojo fuerte */
        .btn-reset:hover {
            background: #dc2626;
            box-shadow: 0 0 10px rgba(220, 38, 38, 0.5);
        }

        .btn-xml {
            background: #2563eb;
            border-color: #3b82f6;
        }

        /* Azul */
        .btn-xml:hover {
            background: #1d4ed8;
        }

        .btn-crud {
            background: #475569;
            border-color: #64748b;
        }

        /* Gris */
        .btn-crud:hover {
            background: #334155;
        }

        .btn-db {
            background: #059669;
            border-color: #10b981;
        }

        /* Verde */
        .btn-db:hover {
            background: #047857;
        }

        .btn-all {
            background: white;
            color: #4f46e5;
            border-color: white;
            font-weight: 800;
        }

        .btn-all:hover {
            background: #e0e7ff;
        }

        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--header-h);
            background: linear-gradient(90deg, #1e293b, #334155);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .app-title {
            font-weight: 700;
            font-size: 15px;
            margin-left: 10px;
        }

        .db-badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            margin-left: 8px;
        }

        .toolbar {
            display: flex;
            gap: 8px;
        }

        .btn-tool {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            padding: 0 12px;
            height: 32px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-tool:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .btn-tool.active {
            background: var(--accent);
            color: white;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
        }

        .btn-save {
            background: #10b981;
            color: white;
        }

        /* VIEWPORT & WORLD (Optimización GPU) */
        #viewport {
            width: 100vw;
            height: calc(100vh - var(--header-h));
            margin-top: var(--header-h);
            cursor: default;
            position: relative;
            overflow: hidden;
            background: var(--bg);
        }

        #world {
            position: absolute;
            width: 0;
            height: 0;
            transform-origin: 0 0;
            will-change: transform;
        }

        #connections {
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 1;
        }

        .table-node {
            position: absolute;
            width: 260px;
            background: var(--card);
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            z-index: 10;
            display: flex;
            flex-direction: column;
            /* TRUCO DE RENDIMIENTO: translate3d activa la GPU */
            transform: translate3d(0, 0, 0);
            will-change: transform;
        }

        .table-node:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
            border-color: #94a3b8;
            z-index: 100;
        }

        .table-node.dragging {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            z-index: 200;
            cursor: grabbing;
            opacity: 0.95;
        }

        .table-header {
            padding: 8px 12px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: move;
        }

        .table-title {
            font-weight: 800;
            font-size: 13px;
            color: #1e293b;
        }

        .header-actions {
            display: flex;
            gap: 6px;
        }

        .icon-btn {
            cursor: pointer;
            color: #94a3b8;
            font-size: 13px;
            padding: 2px;
        }

        .icon-btn:hover {
            color: var(--accent);
        }

        .icon-btn.del:hover {
            color: #ef4444;
        }

        /* Estilos para los 5 botones/badges */
        .table-settings {
            display: flex;
            gap: 3px;
            padding: 4px 10px;
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            align-items: center;
            justify-content: space-between;
        }

        .setting-group {
            display: flex;
            gap: 3px;
        }

        .setting-badge {
            font-size: 9px;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 3px;
            cursor: pointer;
            color: #cbd5e1;
            border: 1px solid #e2e8f0;
            user-select: none;
            transition: all 0.1s;
        }

        .setting-badge.active-crud {
            background: #ffedd5;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .setting-badge.active-api {
            background: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
        }

        .setting-badge.active-ws {
            background: #fae8ff;
            color: #86198f;
            border-color: #e9d5ff;
        }

        .setting-badge.active-loc {
            background: #f3f4f6;
            color: #374151;
            border-color: #d1d5db;
        }

        .setting-badge.active-web {
            background: #dcfce7;
            color: #15803d;
            border-color: #bbf7d0;
        }

        .col-list {
            padding: 4px 0;
            min-height: 20px;
        }

        .col-item {
            padding: 5px 12px;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f8fafc;
            color: #475569;
        }

        .col-badge {
            font-size: 9px;
            padding: 1px 4px;
            border-radius: 3px;
            font-weight: 700;
            text-transform: uppercase;
            background: #f1f5f9;
            color: #64748b;
            margin-right: 5px;
        }

        .type-pk {
            background: #fee2e2;
            color: #991b1b;
        }

        .type-fk {
            background: #dbeafe;
            color: #1e40af;
        }

        .add-row {
            border-top: 1px solid #f1f5f9;
            padding: 8px;
            text-align: center;
            color: var(--accent);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            background: #fff;
        }

        .zoom-controls {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            z-index: 900;
        }

        .fab {
            width: 35px;
            height: 35px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            color: #475569;
            font-weight: bold;
        }

        .fab:hover {
            background: #f8fafc;
            color: var(--accent);
        }

        .float-modal {
            position: absolute;
            width: 240px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 15px;
            z-index: 500;
            display: none;
            border: 1px solid var(--border);
        }

        .float-modal input,
        .float-modal select {
            width: 100%;
            margin-bottom: 8px;
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 12px;
        }

        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: #1e293b;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            opacity: 0;
            transition: all 0.3s;
            pointer-events: none;
            z-index: 2000;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .sql-drawer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50vh;
            background: white;
            border-top: 1px solid var(--border);
            transition: transform 0.3s;
            z-index: 1200;
            transform: translateY(100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
        }

        .sql-drawer.open {
            transform: translateY(0);
        }
        .float-modal {
            position: fixed; /* Cambiado a fixed para que no dependa de la posición del scroll */
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%); /* Centrado perfecto */
            width: 320px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            padding: 24px;
            z-index: 3000;
            display: none;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: modalAppear 0.3s ease-out;
        }
        
        @keyframes modalAppear {
            from { opacity: 0; transform: translate(-50%, -40%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }
        
        .float-modal label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .float-modal input[type="text"],
        .float-modal select {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
            transition: border-color 0.2s;
        }
        
        .float-modal input:focus {
            outline: none;
            border-color: var(--accent);
            background: #fff;
        }
        
        /* Checkbox estilizado */
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            cursor: pointer;
        }
        
        /* Mejora en las filas de las columnas (Table Node) */
        .col-item {
            padding: 8px 12px;
            transition: background 0.2s;
        }
        
        .col-item:hover {
            background: #f1f5f9;
        }
    </style>
</head>

<body>

    <?php if ($error): ?>
        <div
            style="display:flex; height:100vh; justify-content:center; align-items:center; flex-direction:column; color:#ef4444; padding:20px; text-align:center;">
            <h3><?php echo $error; ?></h3>
            <button class="btn-tool active" onclick="location.href='../views/dashboard.php'" style="margin-top:20px;">Volver</button>
        </div>
        <?php exit; ?>
    <?php endif; ?>

    <div class="top-bar">
        <div style="display:flex; align-items:center;">
            <div class="app-title">InputSchema <small style="opacity:0.6; font-weight:400">| V4</small></div>
            <span class="db-badge"><?php echo htmlspecialchars($selectedDatabase); ?>
                (<?php echo strtoupper($fuenteDatos); ?>)</span>
        </div>
        <div class="toolbar">




            <button class="btn-tool btn-xml" id="btnXml" onclick="saveXML()">
                <i class="fas fa-file-code"></i> 1. XML
            </button>
            <button class="btn-tool btn-xml" id="btnXmlDownload" onclick="saveAndDownload()">
                <i class="fas fa-file-download"></i> Descargar XML
            </button>
            <button class="btn-tool btn-crud" id="btnCrud" onclick="generateCRUDOnly()">
                <i class="fas fa-laptop-code"></i> 2. CRUD
            </button>
             
            <button class="btn-tool btn-db" id="btnDb" onclick="syncDBOnly()">
                <i class="fas fa-database"></i> 3. BD
            </button>
            <button class="btn-tool btn-info" id="btnCrud" onclick="location.href='../views/edit.php?bd=<?php echo $selectedDatabase; ?>'">
    <i class="fas fa-laptop-code"></i> 4. Editar Vista
</button>
            <button class="btn-tool btn-all" id="btnAll" onclick="saveAll()">
                <i class="fas fa-check-double"></i> TODO
            </button>
            <div style="display:flex; gap: 5px; align-items: center; background: rgba(255,255,255,0.1); padding: 2px; border-radius: 6px;">
            <select id="sqlDialect" style="background: transparent; color: white; border: none; font-size: 13px; font-weight: 600; cursor: pointer; outline: none; padding-left: 5px;">
                <option value="mysql" style="color: black;">MySQL / MariaDB</option>
                <option value="pgsql" style="color: black;">PostgreSQL</option>
                <option value="sqlite" style="color: black;">SQLite</option>
                <option value="sqlserver" style="color: black;">SQL Server</option>
            </select>
            <button class="btn-tool btn-xml" style="background: #0ea5e9; border-color: #0284c7; margin:0;" onclick="downloadSQL()">
                <i class="fas fa-file-export"></i> SQL
            </button>
        </div>
            <button class="btn-tool" id="btnMode" onclick="togglePanMode()" title="Mover"><i
                    class="fas fa-hand-paper"></i></button>
            <button class="btn-tool" onclick="organizeTables()" title="Organizar"><i
                    class="fas fa-sitemap"></i></button>
            <button class="btn-tool" onclick="addTableVisual()" title="Nueva Tabla"><i class="fas fa-plus"></i></button>
            <button class="btn-tool" onclick="toggleSqlDrawer()"><i class="fas fa-code"></i></button>
            <button class="btn-tool btn-save" id="btnSave" onclick="saveSchema()"><i class="fas fa-save"></i>
                Guardar</button>
            <button class="btn-tool btn-primary" onclick="generateCRUD()"><i class="fas fa-magic"></i> Generar</button>
            <button class="btn-tool" style="background:#ef4444;" onclick="location.href='../views/dashboard.php'"><i
                    class="fas fa-sign-out-alt"></i></button>
        </div>
    </div>

    <div id="viewport">
        <div id="world">
            <canvas id="connections" width="8000" height="8000"></canvas>
        </div>
    </div>

    <div class="zoom-controls">
        <div class="fab" onclick="zoom(0.1)" title="Zoom In">+</div>
        <div class="fab" onclick="resetZoom()" style="font-size:10px;">1:1</div>
        <div class="fab" onclick="zoom(-0.1)" title="Zoom Out">-</div>
    </div>

   <div id="fieldModal" class="float-modal">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h3 style="margin:0; font-size:16px;">Configurar Campo</h3>
        <i class="fas fa-times" onclick="closeModal()" style="cursor:pointer; color:#94a3b8;"></i>
    </div>
    
    <input type="hidden" id="fId">
    
    <label>Nombre del Campo</label>
    <input type="text" id="fName" placeholder="ej. nombre_usuario">
    
    <div class="checkbox-container" onclick="document.getElementById('fNoNUll').click()">
        <input type="checkbox" id="fNoNUll" style="width:18px; height:18px; cursor:pointer;">
        <span style="font-size:13px; color:#475569;">¿Campo Obligatorio?</span>
    </div>
    
    <label>Tipo de Dato</label>
    <select id="fType" onchange="toggleTarget(this.value)">
            <optgroup label="Básicos">
                <option value="text">Texto</option>
                <option value="number">Número</option>
                <option value="email">email</option>
                <option value="password">Contraseña</option>
                <option value="date">Fecha</option>
                <option value="time">Hora</option>
                <option value="datetime-loca">Hora/Dia</option>
                <option value="boolean">Booleano</option>
            </optgroup>
            <optgroup label="Relaciones">
                <option value="select">Select FK</option>
                <option value="select2">Select2 FK</option>
                <option value="select_tabla">Relación</option>
            </optgroup>
            <optgroup label="Archivos">
                <option value="file">Archivo</option>
                <option value="imagen">Imagen</option>
                <option value="firma">Firma</option>
            </optgroup>
            <optgroup label="Sistema">
                <option value="pk">Primary Key</option>
            </optgroup>
        </select>
    
    <div id="targetWrapper" style="display:none; background:#eff6ff; padding:10px; border-radius:8px; margin-bottom:15px;">
        <label style="color:#1e40af;">Tabla Destino</label>
        <select id="fTarget" style="margin-bottom:0; border-color:#bfdbfe;"></select>
    </div>
    
    <div style="display:flex; gap:10px; margin-top:10px;">
        <button class="btn-tool" style="flex:1; justify-content:center; background:#e2e8f0; color:#475569;" onclick="closeModal()">Cancelar</button>
        <button class="btn-tool btn-primary" style="flex:1; justify-content:center;" onclick="confirmField()">Guardar Campo</button>
    </div>
</div>

    <div id="tableEditModal" class="float-modal">
        <input type="hidden" id="editTableId">
        <label>Nombre</label><input type="text" id="editTableName">
        <button class="btn-tool btn-primary" style="width:100%; margin-top:10px;"
            onclick="confirmEditTable()">Actualizar</button>
    </div>

    <div id="sqlDrawer" class="sql-drawer">
        <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
            <h3>SQL Import</h3><i class="fas fa-times" onclick="toggleSqlDrawer()" style="cursor:pointer"></i>
        </div>
        <textarea id="sqlInput" style="flex:1; padding:10px; margin-bottom:10px; font-family:monospace;"
            placeholder="CREATE TABLE..."></textarea>
        <button class="btn-tool btn-primary" style="justify-content:center;" onclick="parseSQL()">Procesar</button>
    </div>

    <div id="toast" class="toast">Mensaje</div>

    <script>
        // CONFIG
        const DB_NAME = '<?php echo $selectedDatabaseJs; ?>';
        const RELATIONAL_TYPES = ['select', 'select2', 'select_check', 'select_tabla'];
        let tables = <?php echo $tablesJson; ?>;

        // ESTADO VISUAL
        let scale = 1, pos = { x: 0, y: 0 };
        let isPanMode = false, isDragging = false, startPan = { x: 0, y: 0 };
        let activeDrag = null, dragOffset = { x: 0, y: 0 };
        let currentTableId = null, editingColName = null;
        let isDrawPending = false;

        // CACHÉ DE TABLAS
        let tableMap = {};

        const world = document.getElementById('world');
        const canvas = document.getElementById('connections');
        const ctx = canvas.getContext('2d');

        // INICIALIZACIÓN
        window.onload = () => {
            if (tables.length > 0 && (!tables[0].x || tables[0].x === 0)) organizeTables();
            else renderStructure();
            centerView();
            requestDraw();
        };

        // RENDER LOOP ON DEMAND
        function requestDraw() {
            if (!isDrawPending) {
                isDrawPending = true;
                requestAnimationFrame(() => {
                    drawConnections();
                    isDrawPending = false;
                });
            }
        }

        function renderStructure() {
            document.querySelectorAll('.table-node').forEach(e => e.remove());
            tableMap = {};

            tables.forEach(t => {
                tableMap[t.name] = t;

                if (!t.id) t.id = 'tbl_' + Math.random().toString(36).substr(2, 9);
                // Defaults
                if (!t.gen_crud) t.gen_crud = 'true';
                if (!t.api) t.api = 'true';
                if (!t.ws) t.ws = 'false';
                if (!t.local) t.local = 'true';
                if (!t.web) t.web = 'true';

                const node = document.createElement('div');
                node.className = 'table-node';
                node.id = t.id;
                node.style.transform = `translate(${t.x}px, ${t.y}px)`;

                let colsHtml = '';
                t.columns.forEach(c => {
                    let badge = 't-txt';
                    if (c.type === 'pk') badge = 't-pk';
                    else if (RELATIONAL_TYPES.includes(c.type)) badge = 't-fk';

                    colsHtml += `
                    <div class="col-item">
                        <div style="display:flex;align-items:center">
                            <i class="fas fa-pen icon-btn" onclick="openFieldModal('${t.id}', this, '${c.name}')"></i>
                            
                            <span class="col-badge ${badge}">${c.type}</span>
                            <span>${c.name}</span>
                        </div>
                        <i class="fas fa-times icon-btn del" onclick="deleteCol('${t.id}', '${c.name}')"></i>
                    </div>`;
                });

                node.innerHTML = `
                <div class="table-header" onmousedown="startDrag(event, '${t.id}')">
                    <span class="table-title">${t.name}</span>
                    <div class="header-actions">
                        <i class="fas fa-cog icon-btn" onclick="openTableEdit('${t.id}', this)"></i>
                        <i class="fas fa-trash icon-btn del" onclick="deleteTable('${t.id}')"></i>
                    </div>
                </div>
                <div class="table-settings">
                    <div class="setting-group">
                        <span class="setting-badge ${t.gen_crud === 'true' ? 'active-crud' : ''}" onclick="toggleSetting('${t.id}','gen_crud')">CRUD</span>
                        <span class="setting-badge ${t.api === 'true' ? 'active-api' : ''}" onclick="toggleSetting('${t.id}','api')">API</span>
                        <span class="setting-badge ${t.ws === 'true' ? 'active-ws' : ''}" onclick="toggleSetting('${t.id}','ws')">WS</span>
                    </div>
                    <div class="setting-group">
                        <span class="setting-badge ${t.local === 'true' ? 'active-loc' : ''}" onclick="toggleSetting('${t.id}','local')">LOC</span>
                        <span class="setting-badge ${t.web === 'true' ? 'active-web' : ''}" onclick="toggleSetting('${t.id}','web')">WEB</span>
                    </div>
                </div>
                <div class="col-list">${colsHtml}</div>
                <div class="add-row" onclick="openFieldModal('${t.id}', this, null)">+ Campo</div>
                `;
                world.appendChild(node);
            });
            requestDraw();
        }
        function downloadSQL() {
    const dialect = document.getElementById('sqlDialect').value;
    let sqlContent = `-- Esquema SQL generado para: ${DB_NAME}\n`;
    sqlContent += `-- Motor de Base de Datos: ${dialect.toUpperCase()}\n`;
    sqlContent += `-- Fecha de generación: ${new Date().toLocaleString()}\n\n`;

    // 1. CONFIGURACIÓN INICIAL SEGÚN EL MOTOR
    let q = '`'; // Quote por defecto (MySQL)
    
    if (dialect === 'mysql') {
        sqlContent += `CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\`;\nUSE \`${DB_NAME}\`;\n\n`;
        sqlContent += `SET FOREIGN_KEY_CHECKS=0;\n\n`;
        q = '`';
    } else if (dialect === 'pgsql') {
        // En PostgreSQL la creación de BD suele hacerse fuera del script de tablas
        sqlContent += `-- Nota: Ejecuta este script conectado a tu base de datos destino.\n`;
        sqlContent += `SET session_replication_role = 'replica'; -- Desactiva validación de FKs temporalmente\n\n`;
        q = '"';
    } else if (dialect === 'sqlite') {
        sqlContent += `PRAGMA foreign_keys = OFF;\n\n`;
        q = '"';
    } else if (dialect === 'sqlserver') {
        sqlContent += `USE [${DB_NAME}];\nGO\n\n`;
        q = ''; // SQL server suele usar corchetes [] o nada si el nombre es simple
    }

    // 2. GENERACIÓN DE TABLAS
    tables.forEach(t => {
        let tableName = dialect === 'sqlserver' ? `[${t.name}]` : `${q}${t.name}${q}`;
        
        // Comandos para borrar la tabla si existe
        if (dialect === 'mysql') sqlContent += `DROP TABLE IF EXISTS ${tableName};\n`;
        if (dialect === 'pgsql') sqlContent += `DROP TABLE IF EXISTS ${tableName} CASCADE;\n`;
        if (dialect === 'sqlite') sqlContent += `DROP TABLE IF EXISTS ${tableName};\n`;
        if (dialect === 'sqlserver') sqlContent += `IF OBJECT_ID('${t.name}', 'U') IS NOT NULL DROP TABLE ${tableName};\n`;

        sqlContent += `CREATE TABLE ${tableName} (\n`;
        
        let colDefs = [];
        let fkDefs = [];

        t.columns.forEach(c => {
            let isRequired = (c.required === true || c.required === 'true') ? 'NOT NULL' : 'DEFAULT NULL';
            if (c.type === 'pk') isRequired = ''; // PKs tienen su propia regla
            
            let dbType = '';
            let colName = dialect === 'sqlserver' ? `[${c.name}]` : `${q}${c.name}${q}`;

            // 3. MAPEO DE TIPOS DE DATOS POR MOTOR
            switch(dialect) {
                case 'mysql':
                    if (c.type === 'pk') dbType = 'INT AUTO_INCREMENT PRIMARY KEY';
                    else if (c.type === 'number' || RELATIONAL_TYPES.includes(c.type)) dbType = 'INT';
                    else if (c.type === 'boolean') dbType = 'TINYINT(1)';
                    else if (c.type === 'date') dbType = 'DATE';
                    else if (c.type === 'time') dbType = 'TIME';
                    else if (c.type === 'datetime-loca') dbType = 'DATETIME';
                    else dbType = 'LONGTEXT';
                    break;

                case 'pgsql':
                    if (c.type === 'pk') dbType = 'SERIAL PRIMARY KEY';
                    else if (c.type === 'number' || RELATIONAL_TYPES.includes(c.type)) dbType = 'INTEGER';
                    else if (c.type === 'boolean') dbType = 'BOOLEAN';
                    else if (c.type === 'date') dbType = 'DATE';
                    else if (c.type === 'time') dbType = 'TIME';
                    else if (c.type === 'datetime-loca') dbType = 'TIMESTAMP';
                    else dbType = 'TEXT';
                    break;

                case 'sqlite':
                    if (c.type === 'pk') dbType = 'INTEGER PRIMARY KEY AUTOINCREMENT';
                    else if (c.type === 'number' || RELATIONAL_TYPES.includes(c.type)) dbType = 'INTEGER';
                    else if (c.type === 'boolean') dbType = 'INTEGER'; // SQLite no tiene boolean real
                    else if (c.type === 'date' || c.type === 'time' || c.type === 'datetime-loca') dbType = 'TEXT';
                    else dbType = 'TEXT';
                    break;

                case 'sqlserver':
                    if (c.type === 'pk') dbType = 'INT IDENTITY(1,1) PRIMARY KEY';
                    else if (c.type === 'number' || RELATIONAL_TYPES.includes(c.type)) dbType = 'INT';
                    else if (c.type === 'boolean') dbType = 'BIT';
                    else if (c.type === 'date') dbType = 'DATE';
                    else if (c.type === 'time') dbType = 'TIME';
                    else if (c.type === 'datetime-loca') dbType = 'DATETIME';
                    else dbType = 'NVARCHAR(MAX)';
                    break;
            }

            colDefs.push(`  ${colName} ${dbType} ${isRequired}`.trim());

            // 4. PREPARAR CLAVES FORÁNEAS (FOREIGN KEYS)
            if (RELATIONAL_TYPES.includes(c.type) && c.target) {
                let targetTable = dialect === 'sqlserver' ? `[${c.target}]` : `${q}${c.target}${q}`;
                let targetId = dialect === 'sqlserver' ? `[id]` : `${q}id${q}`;
                
                fkDefs.push(`  CONSTRAINT fk_${t.name}_${c.name} FOREIGN KEY (${colName}) REFERENCES ${targetTable}(${targetId}) ON DELETE CASCADE`);
            }
        });

        // Unir columnas y claves foráneas
        let allDefs = colDefs.concat(fkDefs);
        sqlContent += allDefs.join(',\n') + '\n';
        
        // Cierre de la tabla según motor
        if (dialect === 'mysql') {
            sqlContent += `) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;\n\n`;
        } else {
            sqlContent += `);\n`;
            if (dialect === 'sqlserver') sqlContent += `GO\n`;
            sqlContent += `\n`;
        }
    });

    // 5. CONFIGURACIÓN FINAL (Reactivar FKs)
    if (dialect === 'mysql') {
        sqlContent += `SET FOREIGN_KEY_CHECKS=1;\n`;
    } else if (dialect === 'pgsql') {
        sqlContent += `SET session_replication_role = 'origin';\n`;
    } else if (dialect === 'sqlite') {
        sqlContent += `PRAGMA foreign_keys = ON;\n`;
    }

    // 6. DESCARGA DEL ARCHIVO
    const blob = new Blob([sqlContent], { type: 'text/sql' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    
    a.href = url;
    a.download = `${DB_NAME}_${dialect}.sql`;
    document.body.appendChild(a);
    a.click();
    
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
    
    toast(`🐘 Archivo ${dialect.toUpperCase()} descargado`);
}

        // LÍNEAS DE RELACIÓN CON PUNTA DE FLECHA Y PUNTO DE ORIGEN
        function drawConnections() {
            // 1. Limpiar canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Si estamos arrastrando, NO dibujamos (Rendimiento máximo)
            if (activeDrag) return;

            ctx.lineWidth = 2;

            tables.forEach(src => {
                src.columns.forEach(col => {
                    if (RELATIONAL_TYPES.includes(col.type) && col.target) {
                        const dst = tableMap[col.target];
                        if (dst) {
                            // Coordenadas
                            const x1 = src.x + 260; // Salida (lado derecho tabla origen)
                            const y1 = src.y + 40;  // Altura aproximada cabecera
                            const x2 = dst.x;       // Llegada (lado izquierdo tabla destino)
                            const y2 = dst.y + 40;

                            // Color de la línea
                            ctx.strokeStyle = "#94a3b8"; // Gris suave
                            ctx.fillStyle = "#94a3b8";   // Relleno para la flecha

                            // A. DIBUJAR LA CURVA (LÍNEA)
                            ctx.beginPath();
                            ctx.moveTo(x1, y1);
                            const dist = Math.abs(x2 - x1) * 0.5;
                            // Curva Bezier suave
                            ctx.bezierCurveTo(x1 + dist, y1, x2 - dist, y2, x2, y2);
                            ctx.stroke();

                            // B. DIBUJAR PUNTO EN EL ORIGEN (●)
                            ctx.beginPath();
                            ctx.fillStyle = "#2563eb"; // Azul (Color de acento)
                            ctx.arc(x1, y1, 3, 0, Math.PI * 2); // Radio 3px
                            ctx.fill();

                            // C. DIBUJAR FLECHA EN EL DESTINO (►)
                            ctx.beginPath();
                            ctx.fillStyle = "#94a3b8"; // Gris (igual que la línea)
                            // Dibujamos un triángulo apuntando a la tabla destino
                            ctx.moveTo(x2, y2);
                            ctx.lineTo(x2 - 8, y2 - 4); // Aleta superior
                            ctx.lineTo(x2 - 8, y2 + 4); // Aleta inferior
                            ctx.fill();
                        }
                    }
                });
            });
        }
        // INTERACCIÓN (MODIFICADA PARA OCULTAR LÍNEAS)
        function togglePanMode() { isPanMode = !isPanMode; document.getElementById('btnMode').classList.toggle('active'); document.getElementById('viewport').style.cursor = isPanMode ? 'grab' : 'default'; }

        function startDrag(e, id) {
            if (e.target.tagName !== 'INPUT' && !e.target.classList.contains('icon-btn') && !e.target.classList.contains('setting-badge')) {
                e.stopPropagation();
                activeDrag = id;
                const t = tables.find(x => x.id === id);
                dragOffset = { x: (e.clientX - pos.x) / scale - t.x, y: (e.clientY - pos.y) / scale - t.y };
                document.getElementById(id).classList.add('dragging');

                // TRUCO DE MAGIA: Borrar líneas inmediatamente al empezar a arrastrar
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
        }

        const vp = document.getElementById('viewport');
        vp.onmousedown = e => { if (isPanMode || e.target === vp || e.target === world) { isDragging = true; startPan = { x: e.clientX - pos.x, y: e.clientY - pos.y }; } };

        window.onmousemove = e => {
            if (isDragging) {
                // PANNING DEL MUNDO
                pos.x = e.clientX - startPan.x;
                pos.y = e.clientY - startPan.y;
                updateTransform();
            }
            if (activeDrag) {
                // ARRASTRE DE TABLA
                const t = tables.find(x => x.id === activeDrag);

                // Actualizar datos
                t.x = (e.clientX - pos.x) / scale - dragOffset.x;
                t.y = (e.clientY - pos.y) / scale - dragOffset.y;

                // Actualizar DOM (GPU)
                const el = document.getElementById(activeDrag);
                el.style.transform = `translate(${t.x}px, ${t.y}px)`;

                // IMPORTANTE: ¡QUITAMOS EL requestDraw() DE AQUÍ!
                // Al mover el mouse, NO redibujamos líneas.
            }
        };

        window.onmouseup = () => {
            if (activeDrag) {
                document.getElementById(activeDrag).classList.remove('dragging');
                activeDrag = null;

                // FINAL DEL ARRASTRE: ¡Ahora sí pintamos las líneas de nuevo!
                requestDraw();
            }
            isDragging = false;
        };

        vp.addEventListener('wheel', e => {
            e.preventDefault();
            const delta = e.deltaY > 0 ? -0.1 : 0.1;
            zoom(delta);
        }, { passive: false });

        function zoom(delta) {
            scale = Math.min(Math.max(0.2, scale + delta), 2.5);
            updateTransform();
        }

        function resetZoom() { scale = 1; centerView(); }

        function updateTransform() {
            world.style.transform = `translate(${pos.x}px, ${pos.y}px) scale(${scale})`;
        }

        function centerView() {
            pos.x = (window.innerWidth / 2) - 800;
            pos.y = (window.innerHeight / 2) - 500;
            updateTransform();
        }

        // --- BACKEND & HELPERS (SIN CAMBIOS) ---

        async function apiCall(url, payload) {
            try {
                const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
                return await res.json();
            } catch (e) { return { success: false, error: e.message }; }
        }

        async function saveSchema() {
            const btn = document.getElementById('btnSave');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;
            try {
                await apiCall('../app/ViewSchemaController.php', { action: 'save_schema', database: DB_NAME, schema: { database: DB_NAME, tables: tables } });
                for (const table of tables) {
                    await apiCall('../app/SchemaController.php', { action: 'create_table', database: DB_NAME, table_name: table.name, columns: [{ name: 'id', type: 'INT AUTO_INCREMENT PRIMARY KEY' }] });
                    for (const col of table.columns) {
                        if (col.type === 'pk') continue;
                        let phyType = 'LONGTEXT';
                        if (['number', 'boolean', 'select_tabla', 'select', 'select2'].includes(col.type)) phyType = 'INT';
                        await apiCall('../app/SchemaController.php', { action: 'add_column', database: DB_NAME, table_name: table.name, column_name: col.name, column_type: phyType });
                        if (RELATIONAL_TYPES.includes(col.type) && col.target) {
                            await apiCall('../app/SchemaController.php', { action: 'add_foreign_key', database: DB_NAME, table_name: table.name, column_name: col.name, referenced_table: col.target, referenced_column: 'id' });
                        }
                    }
                }
                toast('✅ Guardado Exitoso');
            } catch (e) { alert('Error: ' + e.message); }
            finally { btn.innerHTML = '<i class="fas fa-save"></i> Guardar'; btn.disabled = false; }
        }

        async function generateCRUD() {
            await saveSchema();

            const res = await apiCall('../app/CRUDGeneratorController.php', { action: 'generate_all', database: DB_NAME });
            if (res.success) toast(`Generado ${res.tables.length} CRUDS`); else alert(res.error);
            if (res.success) {
                // Esperamos 1 segundo para leer el mensaje y luego redirigimos
                setTimeout(() => {
                    // Asumiendo que la carpeta 'gen' está al mismo nivel que 'views' (por eso el ../)
                    // Si 'gen' está dentro de la misma carpeta, quita los dos puntos: `gen/${DB_NAME}`
                    const ide = `ide.php?bd=${DB_NAME}`;
                    // Abre una ventana nueva de 1200x800 píxeles
                    window.open(ide, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');

                }, 500);
                setTimeout(() => {
                    const url = `../gen/${DB_NAME}`;
                    // Abre una ventana nueva de 1200x800 píxeles
                    window.open(url, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');
                }, 500);


            } else {
                alert(res.error);
            }
        }

        function organizeTables() {
            if (tables.length === 0) return;
            let cx = 1000, cy = 800, radius = 0, angle = 0, step = 1;
            tables.forEach((t, i) => {
                if (i === 0) { t.x = cx; t.y = cy; }
                else {
                    if (i % step === 0) { radius += 350; step = Math.floor(2 * Math.PI * radius / 320); }
                    angle = (2 * Math.PI / step) * (i % step);
                    t.x = cx + radius * Math.cos(angle);
                    t.y = cy + radius * Math.sin(angle);
                }
            });
            renderStructure(); centerView();
        }

       function openFieldModal(tid, btn, colName) {
    currentTableId = tid;
    editingColName = colName;

    const modal = document.getElementById('fieldModal');
    const sel = document.getElementById('fTarget');
    const chk = document.getElementById('fNoNUll');

    // Llenar select de tablas
    sel.innerHTML = '<option value="">-- Seleccionar Tabla --</option>';
    tables.forEach(t => {
        if (t.id !== tid) sel.innerHTML += `<option value="${t.name}">${t.name}</option>`;
    });

    if (colName) {
        const col = tables.find(x => x.id === tid).columns.find(c => c.name === colName);
        document.getElementById('fName').value = col.name;
        document.getElementById('fType').value = col.type;
        chk.checked = (col.required === true || col.required === 'true');
        if (col.target) document.getElementById('fTarget').value = col.target;
        toggleTarget(col.type);
    } else {
        document.getElementById('fName').value = '';
        document.getElementById('fType').value = 'text';
        chk.checked = false;
        toggleTarget('text');
    }

    // Mostrar modal (Ahora ignoramos el rect del botón para usar el centrado CSS)
    modal.style.display = 'block';
}



        function confirmField() {
            const name = document.getElementById('fName').value.trim();
            const type = document.getElementById('fType').value;
            const target = document.getElementById('fTarget').value;
            const isRequired = document.getElementById('fNoNUll').checked;
            if (!name) return alert('Nombre requerido');
            const t = tables.find(x => x.id === currentTableId);
            const colData = { 
        name: name, 
        type: type, 
        target: RELATIONAL_TYPES.includes(type) ? target : null,
        required: isRequired // Guardamos true o false
    };
            if (editingColName) {
                const idx = t.columns.findIndex(c => c.name === editingColName);
                if (idx > -1) t.columns[idx] = colData;
            } else t.columns.push(colData);
            closeModal(); renderStructure();
        }

        function addTableVisual() {
            const name = prompt("Nombre tabla:");
            if (name) {
                tables.push({ id: 't_' + Date.now(), name: name, x: (-pos.x + 300) / scale, y: (-pos.y + 300) / scale, api: 'true', gen_crud: 'true', ws: 'false', local: 'true', web: 'true', columns: [{ name: 'id', type: 'pk' }] });
                renderStructure();
            }
        }


        // Función combinada: Guarda en servidor y descarga local
async function saveAndDownload() {
    // Intentamos guardar en el servidor primero
    await saveXML(); 
    
    // Ejecutamos la descarga inmediata en el navegador
    downloadXML();
}

// Función que genera el XML a partir de la variable 'tables'
function downloadXML() {
    // Cambia esto:

// Por esto (concatenando):
    let xmlContent = '<' + '?xml version="1.0" encoding="UTF-8"?' + '>\n';
    xmlContent += `<esquema>\n`;
    xmlContent += `  <database>${DB_NAME}</database>\n`;
    xmlContent += `  <tablas>\n`;

    tables.forEach(t => {
        // Limpiamos valores de atributos
        const api = t.api || 'true';
        const ws = t.ws || 'false';
        const local = t.local || 'true';
        const web = t.web || 'true';
        const crud = t.gen_crud || 'true';

        xmlContent += `    <tabla nombre="${t.name}" x="${Math.round(t.x)}" y="${Math.round(t.y)}" api="${api}" ws="${ws}" local="${local}" web="${web}" gen_crud="${crud}">\n`;
        xmlContent += `      <columnas>\n`;
        
        t.columns.forEach(c => {
            const isRequired = (c.required === true || c.required === 'true') ? 'true' : 'false';
            xmlContent += `        <columna>\n`;
            xmlContent += `          <nombre>${c.name}</nombre>\n`;
            xmlContent += `          <tipo>${c.type}</tipo>\n`;
            xmlContent += `          <requerido>${isRequired}</requerido>\n`;
            if (c.target) {
                xmlContent += `          <fk><tabla>${c.target}</tabla><campo>id</campo></fk>\n`;
            }
            xmlContent += `        </columna>\n`;
        });

        xmlContent += `      </columnas>\n`;
        xmlContent += `    </tabla>\n`;
    });

    xmlContent += `  </tablas>\n`;
    xmlContent += `</esquema>`;

    // Crear blob y descargar
    const blob = new Blob([xmlContent], { type: 'text/xml' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    
    a.href = url;
    a.download = `${DB_NAME}_esquema.xml`;
    document.body.appendChild(a);
    a.click();
    
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
    
    toast('📂 XML descargado con éxito');
}



        function deleteTable(id) { if (confirm('¿Eliminar?')) { tables = tables.filter(t => t.id !== id); renderStructure(); } }
        function deleteCol(tid, cname) { const t = tables.find(x => x.id === tid); t.columns = t.columns.filter(c => c.name !== cname); renderStructure(); }
        function toggleSetting(id, k) { const t = tables.find(x => x.id === id); t[k] = (t[k] === 'true') ? 'false' : 'true'; renderStructure(); }
        function closeModal() { document.querySelectorAll('.float-modal').forEach(e => e.style.display = 'none'); }
        function toggleTarget(v) { document.getElementById('targetWrapper').style.display = RELATIONAL_TYPES.includes(v) ? 'block' : 'none'; }
        function toast(msg) { const t = document.getElementById('toast'); t.innerText = msg; t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 3000); }
        function openTableEdit(id, btn) { const t = tables.find(x => x.id === id); document.getElementById('editTableId').value = id; document.getElementById('editTableName').value = t.name; const modal = document.getElementById('tableEditModal'); const rect = btn.getBoundingClientRect(); modal.style.display = 'block'; modal.style.left = rect.left + 'px'; modal.style.top = (rect.top + 20) + 'px'; }
        function confirmEditTable() { const id = document.getElementById('editTableId').value; const t = tables.find(x => x.id === id); t.name = document.getElementById('editTableName').value; closeModal(); renderStructure(); }
        function toggleSqlDrawer() { document.getElementById('sqlDrawer').classList.toggle('open'); }
        async function parseSQL() { const sql = document.getElementById('sqlInput').value; const res = await apiCall('../app/SchemaController.php', { action: 'parse_sql', database: DB_NAME, sql: sql }); if (res.success) location.reload(); else alert(res.error); }
        async function saveXML() { const btn = document.getElementById('btnXml'); const txt = btn.innerHTML; btn.innerHTML = '...'; btn.disabled = true; const res = await apiCall('../app/ViewSchemaController.php', { action: 'save_schema', database: DB_NAME, schema: { database: DB_NAME, tables: tables } }); btn.innerHTML = txt; btn.disabled = false; toast(res.success ? '✅ XML Guardado' : '❌ Error XML'); }
        async function generateCRUDOnly() { const btn = document.getElementById('btnCrud'); const txt = btn.innerHTML; btn.innerHTML = '...'; btn.disabled = true; await saveXML(); const res = await apiCall('../app/CRUDGeneratorController.php', { action: 'generate_all', database: DB_NAME }); btn.innerHTML = txt; btn.disabled = false; toast(res.success ? '🚀 CRUD Generado' : '❌ Error CRUD'); }
        async function syncDBOnly() { const btn = document.getElementById('btnDb'); const txt = btn.innerHTML; btn.innerHTML = '...'; btn.disabled = true; try { let count = 0; for (let tbl of tables) { await apiCall('../app/SchemaController.php', { action: 'create_table', database: DB_NAME, table_name: tbl.name, columns: [{ name: 'id', type: 'INT AUTO_INCREMENT PRIMARY KEY' }] }); for (let col of tbl.columns) { if (col.type !== 'pk') { let dbType = 'LONGTEXT'; if (['number', 'boolean', 'select_tabla', 'select', 'select2'].includes(col.type)) dbType = 'INT'; else if (col.type === 'date') dbType = 'DATE'; else if (col.type === 'time') dbType = 'TIME'; await apiCall('../app/SchemaController.php', { action: 'add_column', database: DB_NAME, table_name: tbl.name, column_name: col.name, column_type: dbType }); if (RELATIONAL_TYPES.includes(col.type) && col.target) { await apiCall('../app/SchemaController.php', { action: 'add_foreign_key', database: DB_NAME, table_name: tbl.name, column_name: col.name, referenced_table: col.target, referenced_column: 'id' }); } } } count++; } toast(`💾 BD Actualizada (${count} tablas)`); } catch (e) { alert("Error BD: " + e.message); } finally { btn.innerHTML = txt; btn.disabled = false; } }
        async function saveAll() { const btn = document.getElementById('btnAll'); const txt = btn.innerHTML; btn.innerHTML = '⏳ Procesando...'; btn.disabled = true; try { await saveXML(); await syncDBOnly(); await generateCRUDOnly(); toast('🎉 TODO COMPLETADO'); } catch (e) { alert("Error en proceso masivo: " + e.message); } finally { btn.innerHTML = txt; btn.disabled = false; } }
    </script>
</body>

</html>