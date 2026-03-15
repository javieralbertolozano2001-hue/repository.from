<?php
// app/BackupController.php

require_once 'ConfiguradorController.php';

class BackupController
{
    /**
     * Realizar backup de una base de datos
     */
    public static function backupDatabase($dbName, $outputPath = null)
    {
        try {
            if (empty($dbName)) {
                throw new Exception('Nombre de base de datos no especificado');
            }

            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Generar nombre de archivo si no se proporciona
            if ($outputPath === null) {
                $backupDir = __DIR__ . '/../backups';
                if (!is_dir($backupDir)) {
                    mkdir($backupDir, 0755, true);
                }

                $timestamp = date('Y-m-d_H-i-s');
                $outputPath = $backupDir . "/{$dbName}_{$timestamp}.backup";
            }

            // Verificar permisos de escritura
            $outputDir = dirname($outputPath);
            if (!is_writable($outputDir)) {
                throw new Exception("Directorio no escribible: $outputDir");
            }

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return self::backupMySQL($dbName, $outputPath, $config);

                case 'sqlite':
                    return self::backupSQLite($dbName, $outputPath, $config);

                case 'postgresql':
                    return self::backupPostgreSQL($dbName, $outputPath, $config);

                case 'sqlserver':
                    return self::backupSQLServer($dbName, $outputPath, $config);

                default:
                    throw new Exception("Backup no soportado para: $dbType");
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Backup MySQL/MariaDB usando mysqldump (recomendado) o consultas PHP
     */
    private static function backupMySQL($dbName, $outputPath, $config)
    {
        // Opción 1: Usar mysqldump (más eficiente)
        if (self::hasCommand('mysqldump')) {
            return self::backupMySQLWithDump($dbName, $outputPath, $config);
        }

        // Opción 2: Backup manual con PHP (si no hay mysqldump)
        return self::backupMySQLManual($dbName, $outputPath, $config);
    }

    /**
     * Backup usando mysqldump (recomendado)
     */
    private static function backupMySQLWithDump($dbName, $outputPath, $config)
    {
        $host = $config['host'];
        $port = $config['port'];
        $username = $config['username'];
        $password = $config['password'];

        // Construir comando mysqldump
        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --password=%s --routines --triggers --events --add-drop-table --complete-insert --extended-insert --single-transaction --quick %s 2>&1',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($dbName)
        );

        // Ejecutar comando
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);

        // Verificar si hubo error
        if ($returnCode !== 0) {
            $error = implode("\n", $output);
            throw new Exception("mysqldump error ($returnCode): $error");
        }

        // Guardar output en archivo
        $sqlContent = implode("\n", $output);
        if (file_put_contents($outputPath, $sqlContent) === false) {
            throw new Exception("No se pudo escribir el archivo: $outputPath");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup completado: $dbName",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'method' => 'mysqldump'
        ];
    }

    /**
     * Backup manual de MySQL (sin mysqldump)
     */
    private static function backupMySQLManual($dbName, $outputPath, $config)
    {
        $conn = ConfiguradorController::getConnection();

        if (!($conn instanceof mysqli)) {
            throw new Exception('Conexión MySQL no disponible');
        }

        // Seleccionar la base de datos
        if (!$conn->select_db($dbName)) {
            throw new Exception("No se puede acceder a la BD: $dbName");
        }

        $backupContent = "-- MySQL Backup Manual\n";
        $backupContent .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $backupContent .= "-- Database: $dbName\n";
        $backupContent .= "-- Host: {$config['host']}:{$config['port']}\n\n";
        $backupContent .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        // Obtener todas las tablas
        $tables = [];
        $result = $conn->query("SHOW TABLES");
        while ($row = $result->fetch_array()) {
            $tables[] = $row[0];
        }
        $result->free();

        // Backup de estructura y datos de cada tabla
        foreach ($tables as $table) {
            $backupContent .= "\n-- --------------------------------------------------------\n";
            $backupContent .= "-- Table structure for `$table`\n";
            $backupContent .= "-- --------------------------------------------------------\n\n";

            // Obtener estructura de la tabla
            $createTable = $conn->query("SHOW CREATE TABLE `$table`");
            if ($createRow = $createTable->fetch_assoc()) {
                $backupContent .= "DROP TABLE IF EXISTS `$table`;\n";
                $backupContent .= $createRow['Create Table'] . ";\n\n";
            }
            $createTable->free();

            // Obtener datos de la tabla
            $backupContent .= "--\n-- Dumping data for table `$table`\n--\n\n";

            $dataResult = $conn->query("SELECT * FROM `$table`");
            $rowCount = 0;

            while ($row = $dataResult->fetch_assoc()) {
                if ($rowCount === 0) {
                    $columns = array_map(function ($col) {
                        return "`$col`";
                    }, array_keys($row));

                    $backupContent .= "INSERT INTO `$table` (" . implode(', ', $columns) . ") VALUES\n";
                }

                // Escapar valores
                $values = array_map(function ($value) use ($conn) {
                    if ($value === null)
                        return 'NULL';
                    return "'" . $conn->real_escape_string($value) . "'";
                }, array_values($row));

                $backupContent .= "  (" . implode(', ', $values) . ")" . ($dataResult->num_rows == $rowCount + 1 ? ";" : ",") . "\n";
                $rowCount++;
            }

            if ($rowCount > 0) {
                $backupContent .= "\n";
            }

            $dataResult->free();
            $backupContent .= "-- $rowCount rows exported from `$table`\n\n";
        }

        // Backup de procedimientos almacenados, funciones y triggers
        $backupContent .= "\n-- --------------------------------------------------------\n";
        $backupContent .= "-- Routines, triggers and events\n";
        $backupContent .= "-- --------------------------------------------------------\n\n";

        // Procedimientos almacenados
        $procedures = $conn->query("SHOW PROCEDURE STATUS WHERE Db = '$dbName'");
        while ($proc = $procedures->fetch_assoc()) {
            $procName = $proc['Name'];
            $createProc = $conn->query("SHOW CREATE PROCEDURE `$procName`");
            if ($procRow = $createProc->fetch_assoc()) {
                $backupContent .= "--\n-- Procedure: `$procName`\n--\n";
                $backupContent .= "DELIMITER ;;\n";
                $backupContent .= $procRow['Create Procedure'] . ";;\n";
                $backupContent .= "DELIMITER ;\n\n";
            }
            $createProc->free();
        }
        $procedures->free();

        $backupContent .= "SET FOREIGN_KEY_CHECKS=1;\n";
        $backupContent .= "\n-- Backup completed successfully\n";

        // Guardar archivo
        if (file_put_contents($outputPath, $backupContent) === false) {
            throw new Exception("No se pudo escribir el archivo: $outputPath");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup manual completado: $dbName",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'tables' => count($tables),
            'method' => 'php_manual'
        ];
    }

    /**
     * Backup SQLite (simplemente copiar el archivo)
     */
    private static function backupSQLite($dbName, $outputPath, $config)
    {
        $dbPath = $config['dbPath'] ?? './database.db';

        if (!file_exists($dbPath)) {
            throw new Exception("Archivo SQLite no encontrado: $dbPath");
        }

        // Copiar archivo
        if (!copy($dbPath, $outputPath)) {
            throw new Exception("No se pudo copiar el archivo SQLite");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup SQLite completado",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'original_path' => $dbPath
        ];
    }

    /**
     * Backup PostgreSQL usando pg_dump o manual
     */
    private static function backupPostgreSQL($dbName, $outputPath, $config)
    {
        // Opción 1: pg_dump
        if (self::hasCommand('pg_dump')) {
            return self::backupPostgreSQLWithDump($dbName, $outputPath, $config);
        }

        // Opción 2: Manual
        return self::backupPostgreSQLManual($dbName, $outputPath, $config);
    }

    private static function backupPostgreSQLWithDump($dbName, $outputPath, $config)
    {
        $host = $config['host'];
        $port = $config['port'];
        $username = $config['username'];
        $password = $config['password'];

        // Establecer variable de entorno para la contraseña
        putenv("PGPASSWORD=$password");

        $command = sprintf(
            'pg_dump --host=%s --port=%s --username=%s --format=plain --no-owner --no-privileges --inserts %s 2>&1',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($dbName)
        );

        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);

        // Limpiar variable de entorno
        putenv('PGPASSWORD');

        if ($returnCode !== 0) {
            $error = implode("\n", $output);
            throw new Exception("pg_dump error ($returnCode): $error");
        }

        $sqlContent = implode("\n", $output);
        if (file_put_contents($outputPath, $sqlContent) === false) {
            throw new Exception("No se pudo escribir el archivo: $outputPath");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup PostgreSQL completado",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'method' => 'pg_dump'
        ];
    }

    private static function backupPostgreSQLManual($dbName, $outputPath, $config)
    {
        $conn = ConfiguradorController::getConnection();

        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión PostgreSQL no disponible');
        }

        $backupContent = "-- PostgreSQL Backup Manual\n";
        $backupContent .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $backupContent .= "-- Database: $dbName\n\n";

        // Obtener tablas
        $tables = [];
        $stmt = $conn->query("SELECT tablename FROM pg_tables WHERE schemaname = 'public'");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tables[] = $row['tablename'];
        }

        foreach ($tables as $table) {
            $backupContent .= "\n-- Table: $table\n";

            // Obtener estructura
            $createStmt = $conn->query("SELECT pg_get_tabledef('$table')");
            if ($createRow = $createStmt->fetch(PDO::FETCH_ASSOC)) {
                $backupContent .= $createRow['pg_get_tabledef'] . ";\n\n";
            }

            // Obtener datos
            $dataStmt = $conn->query("SELECT * FROM \"$table\"");
            $rowCount = 0;

            while ($row = $dataStmt->fetch(PDO::FETCH_ASSOC)) {
                if ($rowCount === 0) {
                    $columns = array_map(function ($col) {
                        return "\"$col\"";
                    }, array_keys($row));

                    $backupContent .= "INSERT INTO \"$table\" (" . implode(', ', $columns) . ") VALUES\n";
                }

                $values = array_map(function ($value) use ($conn) {
                    if ($value === null)
                        return 'NULL';
                    return $conn->quote($value);
                }, array_values($row));

                $backupContent .= "  (" . implode(', ', $values) . ")" . ($rowCount === $dataStmt->rowCount() - 1 ? ";" : ",") . "\n";
                $rowCount++;
            }

            if ($rowCount > 0) {
                $backupContent .= "\n";
            }
        }

        if (file_put_contents($outputPath, $backupContent) === false) {
            throw new Exception("No se pudo escribir el archivo: $outputPath");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup PostgreSQL manual completado",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'tables' => count($tables),
            'method' => 'php_manual'
        ];
    }

    /**
     * Backup SQL Server
     */
    private static function backupSQLServer($dbName, $outputPath, $config)
    {
        $conn = ConfiguradorController::getConnection();

        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQL Server no disponible');
        }

        $backupContent = "-- SQL Server Backup Manual\n";
        $backupContent .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $backupContent .= "-- Database: $dbName\n\n";

        // Obtener tablas
        $tables = [];
        $stmt = $conn->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tables[] = $row['TABLE_NAME'];
        }

        foreach ($tables as $table) {
            $backupContent .= "\n-- Table: [$table]\n";

            // Intentar obtener estructura (más complejo en SQL Server)
            try {
                $createStmt = $conn->query("EXEC sp_help '$table'");
                // Nota: sp_help no devuelve CREATE TABLE, esto es simplificado
                $backupContent .= "-- Note: Table structure extraction for SQL Server is limited\n";
                $backupContent .= "-- Consider using SQL Server Management Studio for full backups\n\n";
            } catch (Exception $e) {
                $backupContent .= "-- Could not get table structure: " . $e->getMessage() . "\n\n";
            }

            // Obtener datos
            try {
                $dataStmt = $conn->query("SELECT * FROM [$table]");
                $rowCount = 0;

                while ($row = $dataStmt->fetch(PDO::FETCH_ASSOC)) {
                    if ($rowCount === 0) {
                        $columns = array_map(function ($col) {
                            return "[$col]";
                        }, array_keys($row));

                        $backupContent .= "INSERT INTO [$table] (" . implode(', ', $columns) . ") VALUES\n";
                    }

                    $values = array_map(function ($value) use ($conn) {
                        if ($value === null)
                            return 'NULL';
                        if (is_numeric($value))
                            return $value;
                        return "'" . str_replace("'", "''", $value) . "'";
                    }, array_values($row));

                    $backupContent .= "  (" . implode(', ', $values) . ")" . ($dataStmt->rowCount() == $rowCount + 1 ? ";" : ",") . "\n";
                    $rowCount++;
                }

                if ($rowCount > 0) {
                    $backupContent .= "\n";
                }
            } catch (Exception $e) {
                $backupContent .= "-- Could not export data: " . $e->getMessage() . "\n\n";
            }
        }

        if (file_put_contents($outputPath, $backupContent) === false) {
            throw new Exception("No se pudo escribir el archivo: $outputPath");
        }

        $size = filesize($outputPath);

        return [
            'success' => true,
            'message' => "✅ Backup SQL Server completado (limitado)",
            'file' => $outputPath,
            'size' => $size,
            'size_formatted' => ConfiguradorController::formatSize($size),
            'tables' => count($tables),
            'method' => 'php_manual',
            'note' => 'Para backups completos use SQL Server Management Studio'
        ];
    }

    /**
     * Restaurar backup PostgreSQL
     */
    private static function restorePostgreSQL($dbName, $backupFile, $config)
    {
        // Opción 1: Usar psql (recomendado)
        if (self::hasCommand('psql')) {
            return self::restorePostgreSQLWithPsql($dbName, $backupFile, $config);
        }

        // Opción 2: Restauración manual con PHP
        return self::restorePostgreSQLManual($dbName, $backupFile, $config);
    }

    /**
     * Restaurar PostgreSQL usando psql
     */
    private static function restorePostgreSQLWithPsql($dbName, $backupFile, $config)
    {
        $host = $config['host'];
        $port = $config['port'];
        $username = $config['username'];
        $password = $config['password'];

        // Establecer variable de entorno para la contraseña
        putenv("PGPASSWORD=$password");

        // Primero, crear la base de datos si no existe
        $createDbCommand = sprintf(
            'psql --host=%s --port=%s --username=%s --command="CREATE DATABASE %s;" 2>&1',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($dbName)
        );

        $output = [];
        $returnCode = 0;
        exec($createDbCommand, $output, $returnCode);

        // Ignorar error si la BD ya existe (código 1)
        if ($returnCode !== 0 && $returnCode !== 1) {
            putenv('PGPASSWORD');
            $error = implode("\n", $output);
            throw new Exception("Error creando BD ($returnCode): $error");
        }

        // Restaurar el backup
        $restoreCommand = sprintf(
            'psql --host=%s --port=%s --username=%s --dbname=%s --file=%s 2>&1',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($dbName),
            escapeshellarg($backupFile)
        );

        $output = [];
        $returnCode = 0;
        exec($restoreCommand, $output, $returnCode);

        // Limpiar variable de entorno
        putenv('PGPASSWORD');

        if ($returnCode !== 0) {
            $error = implode("\n", $output);
            throw new Exception("Error restaurando backup ($returnCode): $error");
        }

        return [
            'success' => true,
            'message' => "✅ PostgreSQL restaurado desde backup",
            'database' => $dbName,
            'backup_file' => $backupFile,
            'method' => 'psql'
        ];
    }

    /**
     * Restaurar PostgreSQL manualmente (sin psql)
     */
    private static function restorePostgreSQLManual($dbName, $backupFile, $config)
    {
        $conn = ConfiguradorController::getConnection();

        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión PostgreSQL no disponible');
        }

        // Leer archivo SQL
        $sqlContent = file_get_contents($backupFile);
        if ($sqlContent === false) {
            throw new Exception("No se pudo leer el archivo de backup");
        }

        // Crear base de datos si no existe
        try {
            $conn->exec("CREATE DATABASE \"$dbName\"");
        } catch (Exception $e) {
            // Ignorar error si la BD ya existe
            if (strpos($e->getMessage(), 'already exists') === false) {
                throw new Exception("Error creando BD: " . $e->getMessage());
            }
        }

        // Ahora conectarse a la nueva base de datos
        $host = $config['host'];
        $port = $config['port'];
        $username = $config['username'];
        $password = $config['password'];

        try {
            // Crear nueva conexión a la BD específica
            $dsn = "pgsql:host=$host;port=$port;dbname=$dbName;user=$username;password=$password";
            $targetConn = new PDO($dsn);
            $targetConn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Dividir en consultas individuales
            $queries = self::splitSQLQueries($sqlContent);

            // Ejecutar en transacción
            $targetConn->beginTransaction();

            $executedQueries = 0;
            $errors = [];

            foreach ($queries as $index => $query) {
                if (trim($query) === '')
                    continue;

                try {
                    $targetConn->exec($query);
                    $executedQueries++;
                } catch (Exception $e) {
                    // Para CREATE DATABASE, ignorar si ya existe
                    if (
                        stripos($query, 'CREATE DATABASE') !== false &&
                        stripos($e->getMessage(), 'already exists') !== false
                    ) {
                        continue;
                    }

                    // Para DROP TABLE, ignorar si no existe
                    if (
                        stripos($query, 'DROP TABLE') !== false &&
                        stripos($e->getMessage(), 'does not exist') !== false
                    ) {
                        continue;
                    }

                    $errors[] = [
                        'query_index' => $index,
                        'query_preview' => substr($query, 0, 100) . '...',
                        'error' => $e->getMessage()
                    ];
                }
            }

            if (count($errors) > 0) {
                $targetConn->rollBack();

                $errorMsg = "Errores durante la restauración:\n";
                foreach ($errors as $error) {
                    $errorMsg .= "- Consulta #{$error['query_index']}: {$error['error']}\n";
                }

                throw new Exception($errorMsg);
            }

            $targetConn->commit();

            return [
                'success' => true,
                'message' => "✅ PostgreSQL restaurado manualmente",
                'database' => $dbName,
                'backup_file' => $backupFile,
                'queries_executed' => $executedQueries,
                'method' => 'php_manual',
                'warnings' => count($errors) > 0 ? 'Algunas consultas tuvieron problemas' : null
            ];

        } catch (Exception $e) {
            throw new Exception("Error restaurando PostgreSQL: " . $e->getMessage());
        }
    }

    /**
     * Restaurar base de datos desde backup
     */
    public static function restoreDatabase($dbName, $backupFile)
    {
        try {
            if (!file_exists($backupFile)) {
                throw new Exception("Archivo de backup no encontrado: $backupFile");
            }

            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return self::restoreMySQL($dbName, $backupFile, $config);

                case 'sqlite':
                    return self::restoreSQLite($dbName, $backupFile, $config);

                case 'postgresql':
                    return self::restorePostgreSQL($dbName, $backupFile, $config);

                default:
                    throw new Exception("Restauración no soportada para: $dbType");
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    private static function restoreMySQL($dbName, $backupFile, $config)
    {
        $conn = ConfiguradorController::getConnection();

        if (!($conn instanceof mysqli)) {
            throw new Exception('Conexión MySQL no disponible');
        }

        // Leer archivo SQL
        $sqlContent = file_get_contents($backupFile);
        if ($sqlContent === false) {
            throw new Exception("No se pudo leer el archivo de backup");
        }

        // Seleccionar BD (crear si no existe)
        $conn->query("CREATE DATABASE IF NOT EXISTS `$dbName`");
        $conn->select_db($dbName);

        // Desactivar verificación de claves foráneas
        $conn->query("SET FOREIGN_KEY_CHECKS = 0");

        // Ejecutar SQL en transacción
        $conn->begin_transaction();

        try {
            // Dividir en consultas individuales
            $queries = self::splitSQLQueries($sqlContent);

            foreach ($queries as $query) {
                if (trim($query) === '')
                    continue;

                if ($conn->query($query) === false) {
                    throw new Exception("Error en consulta: " . $conn->error . "\nQuery: " . substr($query, 0, 200));
                }
            }

            $conn->commit();
            $conn->query("SET FOREIGN_KEY_CHECKS = 1");

            return [
                'success' => true,
                'message' => "✅ Restauración completada: $dbName",
                'queries_executed' => count($queries)
            ];

        } catch (Exception $e) {
            $conn->rollback();
            $conn->query("SET FOREIGN_KEY_CHECKS = 1");
            throw $e;
        }
    }

    private static function restoreSQLite($dbName, $backupFile, $config)
    {
        $dbPath = $config['dbPath'] ?? './database.db';

        // Simplemente copiar el archivo de backup sobre el original
        if (!copy($backupFile, $dbPath)) {
            throw new Exception("No se pudo restaurar el archivo SQLite");
        }

        return [
            'success' => true,
            'message' => "✅ SQLite restaurado desde backup",
            'backup_file' => $backupFile,
            'database_file' => $dbPath
        ];
    }

    /**
     * Listar backups disponibles
     */
    public static function listBackups($dbName = null)
    {
        $backupDir = __DIR__ . '/../backups';

        if (!is_dir($backupDir)) {
            return ['success' => true, 'backups' => []];
        }

        $backups = [];
        $files = glob($backupDir . "/*.backup");

        foreach ($files as $file) {
            $filename = basename($file);
            $fileInfo = pathinfo($filename);

            // Extraer información del nombre (formato: dbname_timestamp.backup)
            $parts = explode('_', $fileInfo['filename']);
            $backupDbName = $parts[0];
            $timestamp = isset($parts[1]) ? str_replace('_', ' ', $parts[1]) : '';

            if ($dbName !== null && $backupDbName !== $dbName) {
                continue;
            }

            $backups[] = [
                'filename' => $filename,
                'path' => $file,
                'database' => $backupDbName,
                'timestamp' => $timestamp,
                'size' => filesize($file),
                'size_formatted' => ConfiguradorController::formatSize(filesize($file)),
                'created' => date('Y-m-d H:i:s', filemtime($file))
            ];
        }

        // Ordenar por fecha (más reciente primero)
        usort($backups, function ($a, $b) {
            return strtotime($b['created']) - strtotime($a['created']);
        });

        return ['success' => true, 'backups' => $backups];
    }

    /**
     * Eliminar backup
     */
    public static function deleteBackup($backupFile)
    {
        $backupDir = __DIR__ . '/../backups';
        $fullPath = $backupDir . '/' . basename($backupFile);

        if (!file_exists($fullPath)) {
            return ['success' => false, 'error' => 'Backup no encontrado'];
        }

        if (!unlink($fullPath)) {
            return ['success' => false, 'error' => 'No se pudo eliminar el backup'];
        }

        return [
            'success' => true,
            'message' => '✅ Backup eliminado',
            'file' => $backupFile
        ];
    }

    /**
     * Helper: Verificar si un comando existe
     */
    private static function hasCommand($command)
    {
        $which = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? 'where' : 'which';
        exec("$which $command 2>&1", $output, $returnCode);
        return $returnCode === 0;
    }

    /**
     * Helper: Dividir SQL en consultas individuales
     */
    private static function splitSQLQueries($sql)
    {
        // Eliminar comentarios
        $sql = preg_replace('/--.*$/m', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

        // Dividir por punto y coma, respetando delimitadores
        $queries = [];
        $current = '';
        $delimiter = ';';
        $inString = false;
        $stringChar = '';

        for ($i = 0; $i < strlen($sql); $i++) {
            $char = $sql[$i];

            if ($char === "'" || $char === '"' || $char === '`') {
                if (!$inString) {
                    $inString = true;
                    $stringChar = $char;
                } elseif ($stringChar === $char) {
                    // Verificar si no está escapado
                    if ($i > 0 && $sql[$i - 1] !== '\\') {
                        $inString = false;
                    }
                }
            }

            if (!$inString && substr($sql, $i, 9) === 'DELIMITER') {
                // Cambiar delimitador
                $end = strpos($sql, "\n", $i);
                $delimiter = trim(substr($sql, $i + 9, $end - $i - 9));
                $i = $end;
                continue;
            }

            if (!$inString && substr($sql, $i, strlen($delimiter)) === $delimiter) {
                $queries[] = trim($current);
                $current = '';
                $i += strlen($delimiter) - 1;
            } else {
                $current .= $char;
            }
        }

        // Agregar última consulta si existe
        if (trim($current) !== '') {
            $queries[] = trim($current);
        }

        return array_filter($queries);
    }

    /**
     * Manejar solicitud HTTP
     */
    public function handleRequest()
    {
        header('Content-Type: application/json');

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            if (!$input) {
                throw new Exception('No se recibieron datos');
            }

            if (!isset($input['action'])) {
                throw new Exception('Acción no especificada');
            }

            $action = $input['action'];
            $response = null;

            switch ($action) {
                case 'backup':
                    if (!isset($input['database'])) {
                        throw new Exception('Base de datos no especificada');
                    }
                    $outputPath = $input['output_path'] ?? null;
                    $response = self::backupDatabase($input['database'], $outputPath);
                    break;

                case 'restore':
                    if (!isset($input['database']) || !isset($input['backup_file'])) {
                        throw new Exception('Datos incompletos para restauración');
                    }
                    $response = self::restoreDatabase($input['database'], $input['backup_file']);
                    break;

                case 'list_backups':
                    $dbName = $input['database'] ?? null;
                    $response = self::listBackups($dbName);
                    break;

                case 'delete_backup':
                    if (!isset($input['backup_file'])) {
                        throw new Exception('Archivo de backup no especificado');
                    }
                    $response = self::deleteBackup($input['backup_file']);
                    break;

                case 'download_backup':
                    if (!isset($input['backup_file'])) {
                        throw new Exception('Archivo no especificado');
                    }
                    $this->downloadBackup($input['backup_file']);
                    exit;

                default:
                    throw new Exception('Acción no válida: ' . $action);
            }

            echo json_encode($response);

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Descargar archivo de backup
     */
    private function downloadBackup($filename)
    {
        $backupDir = __DIR__ . '/../backups';
        $filePath = $backupDir . '/' . basename($filename);

        if (!file_exists($filePath)) {
            header('HTTP/1.0 404 Not Found');
            echo 'Backup no encontrado';
            exit;
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        readfile($filePath);
        exit;
    }
}

// Si se accede directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new BackupController();
    $controller->handleRequest();
}