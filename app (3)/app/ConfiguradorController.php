<?php
// app/ConfiguradorController.php

class ConfiguradorController
{
    private static $connection = null;
    private static $configFile = __DIR__ . '/db_config.xml';
    private static $currentDbType = '';

    private static $systemDatabases = [
        'mysql' => ['mysql', 'information_schema', 'performance_schema', 'sys'],
        'mariadb' => ['mysql', 'information_schema', 'performance_schema'],
        'postgresql' => ['postgres', 'template0', 'template1'],
        'sqlserver' => ['master', 'model', 'msdb', 'tempdb'],
        'sqlite' => []
    ];

    // ========== MÉTODOS DE CONFIGURACIÓN XML ==========

    /**
     * Cargar configuración desde XML
     */
    public static function loadConfig()
    {
        if (!file_exists(self::$configFile)) {
            return self::createDefaultConfig();
        }

        $xml = simplexml_load_file(self::$configFile);

        if (!$xml) {
            return self::createDefaultConfig();
        }

        $config = [
            'host' => (string) ($xml->host ?? 'localhost'),
            'port' => (string) ($xml->port ?? '3306'),
            'username' => (string) ($xml->username ?? 'root'),
            'password' => (string) ($xml->password ?? ''),
            'dbType' => (string) ($xml->dbType ?? 'mysql'),
            'dbPath' => isset($xml->dbPath) ? (string) $xml->dbPath : '',
            'schema' => isset($xml->schema) ? (string) $xml->schema : 'public',
            'database' => isset($xml->database) ? (string) $xml->database : '',
            'lastConnection' => isset($xml->lastConnection) ? (string) $xml->lastConnection : '',
            'connected' => isset($xml->connected) ? ((string) $xml->connected === 'true') : false,
            'connectionStatus' => isset($xml->connectionStatus) ? (string) $xml->connectionStatus : 'initial',
            'lastModified' => isset($xml->lastModified) ? (string) $xml->lastModified : date('Y-m-d H:i:s'),
            'current_database' => isset($xml->current_database) ? (string) $xml->current_database : ''
        ];

        self::$currentDbType = strtolower($config['dbType']);
        return $config;
    }

    /**
     * Guardar configuración en XML (actualiza solo campos especificados)
     */
    public static function saveConfig($updates = [])
    {
        if (!file_exists(self::$configFile)) {
            self::createDefaultConfig();
        }

        // Cargar XML existente
        $xml = simplexml_load_file(self::$configFile);

        if (!$xml) {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><database_config></database_config>');
        }

        // Actualizar solo los campos proporcionados
        foreach ($updates as $key => $value) {
            if (isset($xml->$key)) {
                $xml->$key = htmlspecialchars((string) $value, ENT_XML1, 'UTF-8');
            } else {
                $xml->addChild($key, htmlspecialchars((string) $value, ENT_XML1, 'UTF-8'));
            }
        }

        // Siempre actualizar lastModified
        if (!isset($xml->lastModified)) {
            $xml->addChild('lastModified', date('Y-m-d H:i:s'));
        } else {
            $xml->lastModified = date('Y-m-d H:i:s');
        }

        // Guardar archivo
        $result = $xml->asXML(self::$configFile);

        if ($result === false) {
            throw new Exception('Error al guardar configuración en XML');
        }

        return true;
    }

    /**
     * Crear configuración por defecto
     */
    private static function createDefaultConfig()
    {
        $defaultConfig = [
            'host' => 'localhost',
            'port' => '3306',
            'username' => 'root',
            'password' => '',
            'dbType' => 'mysql',
            'dbPath' => './database.db',
            'schema' => 'public',
            'lastConnection' => date('Y-m-d H:i:s'),
            'connected' => 'false',
            'connectionStatus' => 'initial',
            'lastModified' => date('Y-m-d H:i:s')
        ];

        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><database_config></database_config>');

        foreach ($defaultConfig as $key => $value) {
            $xml->addChild($key, htmlspecialchars($value, ENT_XML1, 'UTF-8'));
        }

        $xml->asXML(self::$configFile);
        return $defaultConfig;
    }

    // ========== MÉTODOS DE CONEXIÓN TEMPORAL ==========

    /**
     * Conexión temporal para pruebas SIN modificar XML
     */
    private static function createTemporaryConnection($config)
    {
        $dbType = strtolower($config['dbType'] ?? 'mysql');

        switch ($dbType) {
            case 'mysql':
            case 'mariadb':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 3306;
                $username = $config['username'] ?? 'root';
                $password = $config['password'] ?? '';

                $connection = @new mysqli($host, $username, $password, '', $port);

                if ($connection->connect_error) {
                    throw new Exception("MySQL Error [{$connection->connect_errno}]: " . $connection->connect_error);
                }

                if (!$connection->set_charset("utf8mb4")) {
                    throw new Exception("Error configurando charset: " . $connection->error);
                }

                return $connection;

            case 'sqlite':
                $dbPath = $config['dbPath'] ?? './database.db';

                $dir = dirname($dbPath);
                if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
                    throw new Exception("No se pudo crear directorio para SQLite: $dir");
                }

                try {
                    $connection = new PDO("sqlite:$dbPath");
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $connection->exec('PRAGMA foreign_keys = ON');
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("SQLite Error: " . $e->getMessage());
                }

            case 'postgresql':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 5432;
                $username = $config['username'] ?? 'postgres';
                $password = $config['password'] ?? '';
                $dbname = $config['database'] ?? 'postgres';

                try {
                    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
                    $connection = new PDO($dsn, $username, $password);
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("PostgreSQL Error: " . $e->getMessage());
                }

            case 'sqlserver':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 1433;
                $username = $config['username'] ?? 'sa';
                $password = $config['password'] ?? '';
                $database = $config['database'] ?? 'master';

                try {
                    if (!empty($port)) {
                        $dsn = "sqlsrv:Server=$host,$port;Database=$database";
                    } else {
                        $dsn = "sqlsrv:Server=$host;Database=$database";
                    }

                    $connection = new PDO($dsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]);
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("SQL Server Error: " . $e->getMessage());
                }

            default:
                throw new Exception("Tipo de BD no soportado: $dbType");
        }
    }

    /**
     * Cerrar conexión temporal de forma segura
     */
    private static function closeTemporaryConnection($connection)
    {
        if (!$connection)
            return;

        if ($connection instanceof mysqli) {
            if ($connection->ping()) {
                $connection->close();
            }
        } elseif ($connection instanceof PDO) {
            $connection = null;
        }
    }

    /**
     * Probar conexión temporal (NO modifica XML)
     */
    public static function testConnectionTemporary($customConfig = null)
    {
        $tempConnection = null;

        try {
            // Usar configuración personalizada o del XML
            if ($customConfig === null) {
                $config = self::loadConfig();
            } else {
                $config = array_merge(self::loadConfig(), $customConfig);
            }

            if (empty($config['dbType'])) {
                throw new Exception('Tipo de base de datos no especificado');
            }

            // Crear conexión temporal
            $tempConnection = self::createTemporaryConnection($config);

            // Ejecutar prueba
            $testResult = self::executeTemporaryTestQuery($tempConnection, $config['dbType']);

            // Cerrar conexión
            self::closeTemporaryConnection($tempConnection);

            return [
                'success' => true,
                'message' => '✅ Conexión de prueba exitosa',
                'test_data' => $testResult,
                'config_used' => [
                    'host' => $config['host'] ?? 'N/A',
                    'port' => $config['port'] ?? 'default',
                    'dbType' => $config['dbType'],
                    'username' => $config['username'] ?? 'default'
                ],
                'timestamp' => date('Y-m-d H:i:s')
            ];

        } catch (Exception $e) {
            if ($tempConnection) {
                self::closeTemporaryConnection($tempConnection);
            }

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'timestamp' => date('Y-m-d H:i:s')
            ];
        }
    }

    /**
     * Consulta de prueba para conexiones temporales
     */
    /**
     * Consulta de prueba para conexiones temporales (CORREGIDO)
     */
    /**
     * Consulta de prueba mínima y segura
     */
    private static function executeTemporaryTestQuery($connection, $dbType)
    {
        $dbType = strtolower($dbType);

        if ($connection instanceof mysqli) {
            // Solo la consulta esencial que sabemos que funciona
            $result = $connection->query("SELECT VERSION() as version");
            if (!$result) {
                throw new Exception("Error MySQL: " . $connection->error);
            }

            $data = $result->fetch_assoc();
            $result->free();

            // Agregar timestamp manualmente
            $data['server_time'] = date('Y-m-d H:i:s');
            $data['connection_type'] = 'MySQL/MariaDB';

            return $data;

        } elseif ($connection instanceof PDO) {
            // Consulta simple según tipo
            $query = "SELECT 1 as test_connection";

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    $query = "SELECT VERSION() as version";
                    break;
                case 'postgresql':
                    $query = "SELECT version() as version";
                    break;
                case 'sqlserver':
                    $query = "SELECT @@VERSION as version";
                    break;
                case 'sqlite':
                    $query = "SELECT sqlite_version() as version";
                    break;
            }

            try {
                $stmt = $connection->query($query);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                // Agregar info adicional
                $result['server_time'] = date('Y-m-d H:i:s');
                $result['db_type'] = $dbType;

                return $result;

            } catch (PDOException $e) {
                throw new Exception("Error en consulta de prueba: " . $e->getMessage());
            }
        }

        throw new Exception("Tipo de conexión no reconocido");
    }
    // ========== MÉTODOS DE CONEXIÓN OFICIAL ==========

    /**
     * Crear conexión según tipo de BD (para conexiones oficiales)
     */
    private static function createConnection($config)
    {
        $dbType = strtolower($config['dbType']);
        self::$currentDbType = $dbType;

        switch ($dbType) {
            case 'mysql':
            case 'mariadb':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 3306;
                $username = $config['username'] ?? 'root';
                $password = $config['password'] ?? '';

                $connection = @new mysqli($host, $username, $password, '', $port);

                if ($connection->connect_error) {
                    throw new Exception("MySQL Error: " . $connection->connect_error);
                }

                $connection->set_charset("utf8mb4");
                return $connection;

            case 'sqlite':
                $dbPath = $config['dbPath'] ?? './database.db';

                $dir = dirname($dbPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }

                try {
                    $connection = new PDO("sqlite:$dbPath");
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("SQLite Error: " . $e->getMessage());
                }

            case 'postgresql':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 5432;
                $username = $config['username'] ?? 'postgres';
                $password = $config['password'] ?? '';
                $dbname = $config['database'] ?? 'postgres';

                try {
                    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
                    $connection = new PDO($dsn, $username, $password);
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("PostgreSQL Error: " . $e->getMessage());
                }

            case 'sqlserver':
                $host = $config['host'] ?? 'localhost';
                $port = $config['port'] ?? 1433;
                $username = $config['username'] ?? 'sa';
                $password = $config['password'] ?? '';
                $database = $config['database'] ?? 'master';

                try {
                    $dsn = "sqlsrv:Server=$host,$port;Database=$database";
                    $connection = new PDO($dsn, $username, $password);
                    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return $connection;
                } catch (PDOException $e) {
                    throw new Exception("SQL Server Error: " . $e->getMessage());
                }

            default:
                throw new Exception("Tipo de BD no soportado: $dbType");
        }
    }

    /**
     * Obtener conexión (Singleton)
     */
    public static function getConnection()
    {
        if (self::$connection === null) {
            $config = self::loadConfig();

            if (!$config['connected']) {
                throw new Exception('No hay conexión activa. Conéctate manualmente primero.');
            }

            self::$connection = self::createConnection($config);
        }

        return self::$connection;
    }

    /**
     * Cerrar conexión actual
     */
    public static function closeConnection()
    {
        if (self::$connection) {
            if (self::$connection instanceof mysqli) {
                self::$connection->close();
            }
            self::$connection = null;
        }
    }

    // ========== MÉTODOS DE CONTROL MANUAL ==========

    /**
     * Actualizar configuración SIN modificar estado de conexión
     */
    public static function updateConfigOnly($newConfig)
    {
        try {
            $currentConfig = self::loadConfig();

            // Combinar configuraciones
            $mergedConfig = array_merge($currentConfig, $newConfig);

            // Preservar estado de conexión actual si no se especifica
            if (!isset($newConfig['connected'])) {
                $mergedConfig['connected'] = $currentConfig['connected'];
            }

            // Convertir boolean a string para XML
            $updates = [];
            foreach ($mergedConfig as $key => $value) {
                if (is_bool($value)) {
                    $updates[$key] = $value ? 'true' : 'false';
                } else {
                    $updates[$key] = $value;
                }
            }

            // Actualizar XML
            self::saveConfig($updates);

            return [
                'success' => true,
                'message' => '✅ Configuración actualizada',
                'config' => $mergedConfig,
                'note' => 'Estado de conexión: ' . ($mergedConfig['connected'] ? 'Conectado' : 'Desconectado')
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Conectar manualmente desde Dashboard
     */
    public static function manualConnect()
    {
        try {
            $config = self::loadConfig();

            // Probar conexión primero
            $testResult = self::testConnectionTemporary($config);
            if (!$testResult['success']) {
                throw new Exception('No se puede conectar: ' . $testResult['error']);
            }

            // Crear conexión real
            self::$connection = self::createConnection($config);

            // Actualizar XML
            self::saveConfig([
                'connected' => 'true',
                'lastConnection' => date('Y-m-d H:i:s'),
                'connectionStatus' => 'manually_connected'
            ]);

            return [
                'success' => true,
                'message' => '✅ Conectado manualmente',
                'config' => $config
            ];

        } catch (Exception $e) {
            self::saveConfig([
                'connected' => 'false',
                'connectionStatus' => 'connection_failed'
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'config' => self::loadConfig()
            ];
        }
    }

    /**
     * Desconectar manualmente desde Dashboard
     */
    public static function manualDisconnect()
    {
        try {
            // Cerrar conexión si existe
            self::closeConnection();

            // Actualizar XML
            self::saveConfig([
                'connected' => 'false',
                'connectionStatus' => 'manually_disconnected'
            ]);

            return [
                'success' => true,
                'message' => '✅ Desconectado manualmente',
                'config' => self::loadConfig()
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener estado completo
     */
    public static function getFullStatus()
    {
        $config = self::loadConfig();

        $status = [
            'config' => $config,
            'xml_file' => self::$configFile,
            'xml_exists' => file_exists(self::$configFile),
            'xml_modified' => file_exists(self::$configFile) ?
                date('Y-m-d H:i:s', filemtime(self::$configFile)) : null,
            'connection' => [
                'has_active_connection' => self::$connection !== null,
                'connected_in_xml' => $config['connected'] === true,
                'type' => self::$currentDbType,
                'status' => $config['connectionStatus'] ?? 'unknown'
            ]
        ];

        return $status;
    }

    // ========== MÉTODOS DE GESTIÓN DE BASES DE DATOS ==========

    /**
     * Obtener bases de datos según tipo
     */
    public static function getDatabases()
    {
        try {
            $conn = self::getConnection();
            $config = self::loadConfig();
            $dbType = strtolower($config['dbType']);

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return self::getMySQLDatabases($conn);
                case 'sqlite':
                    return self::getSQLiteDatabases($conn);
                case 'postgresql':
                    return self::getPostgreSQLDatabases($conn);
                case 'sqlserver':
                    return self::getSQLServerDatabases($conn);
                default:
                    throw new Exception('Tipo de BD no soportado para listar');
            }
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Obtener bases de datos MySQL
     */
    private static function getMySQLDatabases($conn)
    {
        $result = $conn->query("SHOW DATABASES");

        if (!$result) {
            throw new Exception("Error: " . $conn->error);
        }

        $databases = [];
        $systemDbs = self::$systemDatabases['mysql'] ?? [];

        while ($row = $result->fetch_array()) {
            $dbName = $row[0];
            $isSystem = in_array(strtolower($dbName), $systemDbs);

            $size = 0;
            $tableCount = 0;

            if (!$isSystem && $conn->select_db($dbName)) {
                $tableResult = $conn->query("SHOW TABLES");
                if ($tableResult) {
                    $tableCount = $tableResult->num_rows;
                    $tableResult->free();
                }

                $sizeResult = $conn->query("
                    SELECT SUM(data_length + index_length) as size
                    FROM information_schema.TABLES 
                    WHERE table_schema = '$dbName'
                ");
                if ($sizeResult && $sizeRow = $sizeResult->fetch_assoc()) {
                    $size = $sizeRow['size'] ?? 0;
                }
                if ($sizeResult)
                    $sizeResult->free();
            }

            $databases[] = [
                'name' => $dbName,
                'type' => self::$currentDbType,
                'system' => $isSystem,
                'size' => (int) $size,
                'tables' => $tableCount
            ];
        }

        $result->free();
        return ['success' => true, 'databases' => $databases];
    }

    /**
     * SQLite solo tiene una "base de datos" (el archivo)
     */
    private static function getSQLiteDatabases($conn)
    {
        $config = self::loadConfig();
        $dbPath = $config['dbPath'] ?? './database.db';

        $databases = [];
        $size = 0;
        $tableCount = 0;

        if (file_exists($dbPath)) {
            $size = filesize($dbPath);

            try {
                $result = $conn->query("SELECT name FROM sqlite_master WHERE type='table'");
                $tables = $result->fetchAll(PDO::FETCH_COLUMN);
                $tableCount = count($tables);
            } catch (Exception $e) {
                // Ignorar errores de lectura
            }
        }

        $databases[] = [
            'name' => basename($dbPath),
            'type' => 'sqlite',
            'system' => false,
            'size' => $size,
            'tables' => $tableCount,
            'path' => $dbPath
        ];

        return ['success' => true, 'databases' => $databases];
    }

    /**
     * Obtener bases de datos PostgreSQL
     */
    private static function getPostgreSQLDatabases($conn)
    {
        $sql = "SELECT datname as name, pg_database_size(datname) as size
                FROM pg_database WHERE datistemplate = false";

        $stmt = $conn->query($sql);
        $systemDbs = self::$systemDatabases['postgresql'] ?? [];

        $databases = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $dbName = $row['name'];
            $isSystem = in_array($dbName, $systemDbs);

            $tableCount = 0;
            if (!$isSystem) {
                try {
                    $countStmt = $conn->query("
                        SELECT COUNT(*) as count 
                        FROM information_schema.tables 
                        WHERE table_catalog = '$dbName' 
                        AND table_schema = 'public'
                    ");
                    if ($countStmt) {
                        $tableRow = $countStmt->fetch(PDO::FETCH_ASSOC);
                        $tableCount = $tableRow['count'] ?? 0;
                    }
                } catch (Exception $e) {
                    // Ignorar errores de conteo
                }
            }

            $databases[] = [
                'name' => $dbName,
                'type' => self::$currentDbType,
                'system' => $isSystem,
                'size' => (int) $row['size'],
                'tables' => $tableCount
            ];
        }

        return ['success' => true, 'databases' => $databases];
    }

    /**
     * Obtener bases de datos SQL Server
     */
    private static function getSQLServerDatabases($conn)
    {
        $sql = "SELECT name, SUM(size) * 8 * 1024 as size_bytes
                FROM sys.databases d
                JOIN sys.master_files m ON d.database_id = m.database_id
                GROUP BY name";

        $stmt = $conn->query($sql);
        $systemDbs = self::$systemDatabases['sqlserver'] ?? [];

        $databases = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $dbName = $row['name'];
            $isSystem = in_array(strtolower($dbName), array_map('strtolower', $systemDbs));

            $databases[] = [
                'name' => $dbName,
                'type' => self::$currentDbType,
                'system' => $isSystem,
                'size' => (int) $row['size_bytes'],
                'tables' => 0
            ];
        }

        return ['success' => true, 'databases' => $databases];
    }

    /**
     * Crear base de datos según tipo
     */
    public static function createDatabase($dbName)
    {
        try {
            $conn = self::getConnection();

            if (!preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
                throw new Exception('Nombre inválido. Solo letras, números y guiones bajos');
            }

            switch (self::$currentDbType) {
                case 'mysql':
                case 'mariadb':
                    $sql = "CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
                    break;
                case 'postgresql':
                    $sql = "CREATE DATABASE \"$dbName\"";
                    break;
                case 'sqlite':
                    throw new Exception('SQLite usa archivos, no bases de datos separadas');
                default:
                    throw new Exception('Creación no soportada para este tipo de BD');
            }

            if ($conn instanceof mysqli) {
                if ($conn->query($sql) === TRUE) {
                    return ['success' => true, 'message' => "✅ Base de datos '$dbName' creada"];
                } else {
                    throw new Exception("Error: " . $conn->error);
                }
            } elseif ($conn instanceof PDO) {
                $conn->exec($sql);
                return ['success' => true, 'message' => "✅ Base de datos '$dbName' creada"];
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Eliminar base de datos según tipo
     */
    public static function dropDatabase($dbName)
    {
        try {
            $conn = self::getConnection();
            $config = self::loadConfig();
            $dbType = strtolower($config['dbType']);

            if (empty($dbName) || !preg_match('/^[a-zA-Z0-9_]+$/', $dbName)) {
                throw new Exception('Nombre inválido');
            }

            $systemDbs = self::$systemDatabases[$dbType] ?? [];
            if (in_array(strtolower($dbName), array_map('strtolower', $systemDbs))) {
                throw new Exception("No se pueden eliminar bases de datos del sistema: $dbName");
            }

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    $sql = "DROP DATABASE `$dbName`";
                    break;
                case 'postgresql':
                    $conn->exec("SELECT pg_terminate_backend(pid) FROM pg_stat_activity WHERE datname = '$dbName'");
                    sleep(1);
                    $sql = "DROP DATABASE \"$dbName\"";
                    break;
                case 'sqlite':
                    throw new Exception('SQLite usa archivos. Para eliminar, borra el archivo manualmente');
                default:
                    throw new Exception("Eliminación no soportada para: $dbType");
            }

            if ($conn instanceof mysqli) {
                if ($conn->query($sql) === TRUE) {
                    self::$connection = null;
                    return [
                        'success' => true,
                        'message' => "✅ Base de datos '$dbName' eliminada"
                    ];
                } else {
                    throw new Exception("Error: " . $conn->error);
                }
            } elseif ($conn instanceof PDO) {
                $conn->exec($sql);
                self::$connection = null;
                return [
                    'success' => true,
                    'message' => "✅ Base de datos '$dbName' eliminada"
                ];
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Formatear tamaño en bytes a formato legible
     */
    public static function formatSize($bytes)
    {
        if ($bytes == 0)
            return '0 Bytes';

        $units = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }

    // ========== MÉTODOS DE BASE DE DATOS ACTUAL ==========

    /**
     * Obtener base de datos actual en XML
     */
    public static function getCurrentDatabase()
    {
        $config = self::loadConfig();
        return $config['current_database'] ?? '';
    }

    /**
     * Establecer base de datos actual en XML
     */
    public static function setCurrentDatabase($databaseName)
    {
        try {
            self::saveConfig([
                'current_database' => $databaseName,
                'last_edit' => date('Y-m-d H:i:s')
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Limpiar base de datos actual (al cerrar)
     */
    public static function clearCurrentDatabase()
    {
        try {
            $config = self::loadConfig();
            unset($config['current_database']);
            unset($config['last_edit']);
            self::saveConfig($config);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Verificar si hay una base de datos en edición
     */
    public static function isEditingDatabase()
    {
        $config = self::loadConfig();
        return !empty($config['current_database']) && $config['connected'];
    }

    // ========== MANEJADOR DE SOLICITUDES HTTP ==========

    /**
     * Manejar solicitud HTTP
     */
    public function handleRequest()
    {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        // Manejar preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            if (!$input) {
                $input = $_POST ?: $_GET;
            }

            if (!$input || !isset($input['action'])) {
                throw new Exception('Solicitud inválida: acción no especificada');
            }

            $action = $input['action'];
            $response = null;

            switch ($action) {
                // Acciones de configuración
                case 'test_temporary':
                    $testConfig = $input['test_config'] ?? null;
                    $response = self::testConnectionTemporary($testConfig);
                    break;

                case 'update_config_only':
                    if (!isset($input['config'])) {
                        throw new Exception('Configuración no proporcionada');
                    }
                    $response = self::updateConfigOnly($input['config']);
                    break;

                case 'manual_connect':
                    $response = self::manualConnect();
                    break;

                case 'manual_disconnect':
                    $response = self::manualDisconnect();
                    break;

                case 'get_config':
                    $response = ['success' => true, 'config' => self::loadConfig()];
                    break;

                case 'get_status':
                    $config = self::loadConfig();
                    $response = [
                        'success' => true,
                        'connected' => $config['connected'] === true,
                        'status' => $config['connectionStatus'] ?? 'unknown',
                        'lastModified' => $config['lastModified'] ?? '',
                        'has_active_connection' => self::$connection !== null
                    ];
                    break;

                case 'get_full_status':
                    $response = self::getFullStatus();
                    break;

                // Acciones de bases de datos
                case 'get_databases':
                    $response = self::getDatabases();
                    break;

                case 'create_database':
                    if (!isset($input['name'])) {
                        throw new Exception('Nombre no proporcionado');
                    }
                    $response = self::createDatabase($input['name']);
                    break;

                case 'drop_database':
                    if (!isset($input['name'])) {
                        throw new Exception('Nombre no proporcionado');
                    }
                    $response = self::dropDatabase($input['name']);
                    break;

                case 'set_current_database':
                    if (!isset($input['database'])) {
                        throw new Exception('Base de datos no especificada');
                    }
                    $success = self::setCurrentDatabase($input['database']);
                    $response = [
                        'success' => $success,
                        'message' => $success ? 'Base de datos seleccionada' : 'Error al seleccionar',
                        'database' => $input['database']
                    ];
                    break;

                case 'get_current_database':
                    $db = self::getCurrentDatabase();
                    $response = [
                        'success' => !empty($db),
                        'database' => $db,
                        'is_editing' => self::isEditingDatabase()
                    ];
                    break;

                case 'clear_current_database':
                    $success = self::clearCurrentDatabase();
                    $response = [
                        'success' => $success,
                        'message' => $success ? 'Edición finalizada' : 'Error al limpiar'
                    ];
                    break;

                case 'change_type':
                    if (!isset($input['dbType'])) {
                        throw new Exception('Tipo no proporcionado');
                    }
                    $response = self::changeDbType($input['dbType'], $input['newConfig'] ?? []);
                    break;

                default:
                    throw new Exception('Acción no válida: ' . $action);
            }

            echo json_encode($response);

        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Cambiar tipo de base de datos
     */
    public static function changeDbType($newType, $newConfig = [])
    {
        try {
            self::closeConnection();

            $config = self::loadConfig();
            $config['dbType'] = $newType;
            $config['connected'] = false;

            foreach ($newConfig as $key => $value) {
                $config[$key] = $value;
            }

            self::saveConfig($config);

            return [
                'success' => true,
                'message' => '✅ Tipo cambiado a ' . strtoupper($newType),
                'config' => $config
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

// Si se accede directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new ConfiguradorController();
    $controller->handleRequest();
    exit();
}