<?php
// app/SchemaController.php

require_once 'ConfiguradorController.php';

class SchemaController
{

    private $currentDatabase = '';

    /**
     * Establecer base de datos actual
     */
    public function setDatabase($dbName)
    {
        $this->currentDatabase = $dbName;
        return $this;
    }

    /**
     * Obtener tablas de la BD actual
     */
    public function getTables()
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $config = ConfiguradorController::loadConfig();

            // Verificar si hay conexión activa
            if (!$config['connected']) {
                throw new Exception('No hay conexión activa. Configura la conexión primero.');
            }

            // Verificar que la BD existe
            $databases = ConfiguradorController::getDatabases();
            if ($databases['success']) {
                $found = false;
                foreach ($databases['databases'] as $db) {
                    if (strtolower($db['name']) === strtolower($this->currentDatabase)) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    throw new Exception("La base de datos '{$this->currentDatabase}' no existe");
                }
            }




            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Verificar si hay conexión activa
            if (!$config['connected']) {
                throw new Exception('No hay conexión activa. Configura la conexión primero.');
            }

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    if (!($conn instanceof mysqli)) {
                        throw new Exception('Conexión MySQL no válida');
                    }
                    return $this->getMySQLTables($conn);

                case 'sqlite':
                    if (!($conn instanceof PDO)) {
                        throw new Exception('Conexión SQLite no válida');
                    }
                    return $this->getSQLiteTables($conn);

                case 'postgresql':
                    if (!($conn instanceof PDO)) {
                        throw new Exception('Conexión PostgreSQL no válida');
                    }
                    return $this->getPostgreSQLTables($conn);

                default:
                    throw new Exception('Tipo de BD no soportado: ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    /**
     * Obtener tablas MySQL
     */
    private function getMySQLTables($conn)
    {
        // Intentar seleccionar la base de datos
        if (!$conn->select_db($this->currentDatabase)) {
            // Listar las bases de datos disponibles para debug
            $availableDbs = [];
            $result = $conn->query("SHOW DATABASES");
            if ($result) {
                while ($row = $result->fetch_array()) {
                    $availableDbs[] = $row[0];
                }
                $result->free();
            }

            $errorMsg = "No se pudo seleccionar la BD: '{$this->currentDatabase}'<br>";
            $errorMsg .= "Error MySQL: " . $conn->error . "<br>";
            $errorMsg .= "Bases de datos disponibles: " . implode(', ', $availableDbs);

            throw new Exception($errorMsg);
        }

        // ========== CÓDIGO FALTANTE - OBTENER TABLAS ==========
        $result = $conn->query("SHOW TABLES");

        if (!$result) {
            throw new Exception("Error en SHOW TABLES: " . $conn->error);
        }

        $tables = [];

        while ($row = $result->fetch_array()) {
            $tableName = $row[0];

            // Obtener estructura de la tabla
            $structure = $conn->query("DESCRIBE `$tableName`");
            $columns = [];

            if ($structure) {
                while ($col = $structure->fetch_assoc()) {
                    $columns[] = [
                        'name' => $col['Field'],    // ← Aquí es 'name'
                        'type' => $col['Type'],     // ← Aquí es 'type'
                        'nullable' => $col['Null'] === 'YES',
                        'key' => $col['Key'],
                        'default' => $col['Default'],
                        'extra' => $col['Extra']
                    ];
                }
                $structure->free();
            }

            // Obtener información adicional de la tabla
            $info = $conn->query("SHOW TABLE STATUS LIKE '$tableName'");
            $tableInfo = $info ? $info->fetch_assoc() : [];
            if ($info)
                $info->free();

            $tables[] = [
                'name' => $tableName,
                'engine' => $tableInfo['Engine'] ?? '',
                'rows' => $tableInfo['Rows'] ?? 0,
                'size' => ($tableInfo['Data_length'] ?? 0) + ($tableInfo['Index_length'] ?? 0),
                'columns' => $columns,  // ¡Ahora tiene la estructura correcta!
                'create_time' => $tableInfo['Create_time'] ?? ''
            ];
        }

        $result->free();

        return ['success' => true, 'tables' => $tables];
        // ========== FIN DEL CÓDIGO FALTANTE ==========
    }
    /**
     * Obtener tablas SQLite
     */
    private function getSQLiteTables($conn)
    {
        // SQLite solo tiene una "base de datos", así que ignoramos el nombre
        $tables = [];

        $result = $conn->query("SELECT name FROM sqlite_master WHERE type='table'");

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $tableName = $row['name'];

            // Obtener estructura
            $structure = $conn->query("PRAGMA table_info('$tableName')");
            $columns = $structure->fetchAll(PDO::FETCH_ASSOC);

            // Contar filas
            $countResult = $conn->query("SELECT COUNT(*) as count FROM `$tableName`");
            $rowCount = $countResult->fetch(PDO::FETCH_ASSOC)['count'];

            $tables[] = [
                'name' => $tableName,
                'engine' => 'SQLite',
                'rows' => $rowCount,
                'size' => 0, // SQLite no tiene esta info fácilmente
                'columns' => $columns,
                'create_time' => ''
            ];
        }

        return ['success' => true, 'tables' => $tables];
    }

    /**
     * Obtener tablas PostgreSQL
     */
    /**
     * Seleccionar registros de una tabla (MULTIPLATAFORMA)
     * Soporta where, order, limit, columns
     */
    public function select($tableName, $options = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No hay base de datos seleccionada');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validar nombre de tabla
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception('Nombre de tabla inválido');
            }

            // 1. Columnas
            $cols = '*';
            if (isset($options['columns']) && is_array($options['columns'])) {
                $safeCols = [];
                foreach ($options['columns'] as $c) {
                    if (preg_match('/^[a-zA-Z0-9_(). *]+$/', $c)) {
                        $safeCols[] = $c;
                    }
                }
                if (!empty($safeCols)) $cols = implode(', ', $safeCols);
            }

            $quotedTable = $this->quoteIdentifier($tableName, $dbType);
            $sql = "SELECT $cols FROM $quotedTable";
            $values = [];

            // 2. WHERE
            if (isset($options['where']) && is_array($options['where']) && !empty($options['where'])) {
                $whereParts = [];
                foreach ($options['where'] as $col => $val) {
                    // Validar columna
                    if (!preg_match('/^[a-zA-Z0-9_]+$/', $col)) continue;
                    
                    $quotedCol = $this->quoteIdentifier($col, $dbType);
                    
                    if (is_array($val)) {
                         // ['>', 10]
                        $op = $val[0];
                        $v = $val[1];
                        $whereParts[] = "$quotedCol $op ?";
                        $values[] = $v;
                    } else {
                        // Igualdad simple
                        $whereParts[] = "$quotedCol = ?";
                        $values[] = $val;
                    }
                }
                if (!empty($whereParts)) {
                    $sql .= " WHERE " . implode(' AND ', $whereParts);
                }
            }

            // 3. ORDER BY
            if (isset($options['order']) && is_array($options['order'])) {
                $orders = [];
                foreach ($options['order'] as $col => $dir) {
                    if (preg_match('/^[a-zA-Z0-9_]+$/', $col) && in_array(strtoupper($dir), ['ASC', 'DESC'])) {
                        $orders[] = "$col $dir";
                    }
                }
                if (!empty($orders)) {
                    $sql .= " ORDER BY " . implode(', ', $orders);
                }
            }

            // 4. LIMIT
            if (isset($options['limit'])) {
                $limit = (int)$options['limit'];
                if ($dbType === 'sqlserver') {
                    // SQL Server usa TOP o OFFSET FETCH, simplificamos con TOP en SELECT
                    $sql = preg_replace('/SELECT/', "SELECT TOP $limit", $sql, 1);
                } else {
                    $sql .= " LIMIT $limit";
                }
            }

            // Ejecutar
            return $this->executeSQLs($sql, $values);

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    private function getPostgreSQLTables($conn)
    {
        $tables = [];

        $sql = "SELECT table_name FROM information_schema.tables 
                WHERE table_schema = 'public' AND table_catalog = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$this->currentDatabase]);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tableName = $row['table_name'];

            // Obtener columnas
            $colSql = "SELECT column_name, data_type, is_nullable 
                      FROM information_schema.columns 
                      WHERE table_name = ?";

            $colStmt = $conn->prepare($colSql);
            $colStmt->execute([$tableName]);
            $columns = $colStmt->fetchAll(PDO::FETCH_ASSOC);

            // Contar filas
            $countStmt = $conn->query("SELECT COUNT(*) as count FROM \"$tableName\"");
            $rowCount = $countStmt->fetch(PDO::FETCH_ASSOC)['count'];

            $tables[] = [
                'name' => $tableName,
                'engine' => 'PostgreSQL',
                'rows' => $rowCount,
                'size' => 0,
                'columns' => $columns,
                'create_time' => ''
            ];
        }

        return ['success' => true, 'tables' => $tables];
    }
    /**
     * Agregar columna a tabla (MULTIPLATAFORMA)
     */
    public function addColumn($tableName, $columnName, $columnType, $options = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validaciones comunes
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $columnName)) {
                throw new Exception('Nombre de columna inválido. Solo letras, números y guiones bajos');
            }

            $columnType = $this->sanitizeColumnType($columnType, $dbType);

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->addColumnMySQL($conn, $tableName, $columnName, $columnType, $options);

                case 'sqlite':
                    return $this->addColumnSQLite($conn, $tableName, $columnName, $columnType, $options);

                case 'postgresql':
                    return $this->addColumnPostgreSQL($conn, $tableName, $columnName, $columnType, $options);

                case 'sqlserver':
                    return $this->addColumnSQLServer($conn, $tableName, $columnName, $columnType, $options);

                default:
                    throw new Exception("Agregar columna no soportado para: $dbType");
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Agregar columna en MySQL/MariaDB
     */
    private function addColumnMySQL($conn, $tableName, $columnName, $columnType, $options)
    {
        if (!($conn instanceof mysqli)) {
            throw new Exception('Conexión MySQL no válida');
        }

        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        // Construir SQL
        $sql = "ALTER TABLE `$tableName` ADD COLUMN `$columnName` $columnType";

        // Agregar opciones adicionales
        if (isset($options['after'])) {
            $sql .= " AFTER `{$options['after']}`";
        }

        if (isset($options['default'])) {
            $default = $this->escapeValue($options['default'], $conn);
            $sql .= " DEFAULT $default";
        }

        if (isset($options['nullable']) && !$options['nullable']) {
            $sql .= " NOT NULL";
        }

        if ($conn->query($sql) === TRUE) {
            return [
                'success' => true,
                'message' => "✅ Columna '$columnName' agregada a '$tableName'",
                'sql' => $sql
            ];
        } else {
            throw new Exception("Error MySQL: " . $conn->error);
        }
    }

    /**
     * Agregar columna en SQLite
     */
    private function addColumnSQLite($conn, $tableName, $columnName, $columnType, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQLite no válida');
        }

        // SQLite tiene limitaciones con ALTER TABLE
        // Solo permite ADD COLUMN en versiones recientes
        $sql = "ALTER TABLE `$tableName` ADD COLUMN `$columnName` $columnType";

        try {
            $conn->exec($sql);
            return [
                'success' => true,
                'message' => "✅ Columna '$columnName' agregada a '$tableName'",
                'note' => 'SQLite tiene limitaciones con ALTER TABLE',
                'sql' => $sql
            ];
        } catch (Exception $e) {
            // Fallback: recrear tabla
            return $this->addColumnSQLiteFallback($conn, $tableName, $columnName, $columnType, $options);
        }
    }

    /**
     * Insertar datos en tabla (MULTIPLATAFORMA)
     */
    /**
     * Ejecutar consulta MySQL con parámetros
     */
    private function executeMySQL($conn, $sql, $values)
    {
        if (!$conn instanceof mysqli) {
            throw new Exception('Conexión MySQL no válida');
        }

        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparando consulta: " . $conn->error);
        }

        // Bind parameters si hay valores
        if (!empty($values)) {
            $types = '';
            foreach ($values as $value) {
                if (is_int($value)) {
                    $types .= 'i';
                } elseif (is_float($value)) {
                    $types .= 'd';
                } elseif (is_bool($value)) {
                    $types .= 'i';
                } else {
                    $types .= 's';
                }
            }

            $stmt->bind_param($types, ...$values);
        }

        if ($stmt->execute()) {
            $affectedRows = $stmt->affected_rows;
            $stmt->close();

            return [
                'success' => true,
                'message' => 'Operación ejecutada correctamente',
                'affected_rows' => $affectedRows
            ];
        } else {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception("Error ejecutando consulta: " . $error);
        }
    }

    /**
     * Ejecutar consulta PDO con parámetros
     */
    private function executePDO($conn, $sql, $values, $dbType)
    {
        if (!$conn instanceof PDO) {
            throw new Exception('Conexión PDO no válida');
        }

        try {
            $stmt = $conn->prepare($sql);

            // Vincular parámetros
            foreach ($values as $index => $value) {
                $paramType = PDO::PARAM_STR;

                if (is_int($value)) {
                    $paramType = PDO::PARAM_INT;
                } elseif (is_bool($value)) {
                    $paramType = PDO::PARAM_BOOL;
                } elseif (is_null($value)) {
                    $paramType = PDO::PARAM_NULL;
                }

                $stmt->bindValue($index + 1, $value, $paramType);
            }

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Operación ejecutada correctamente',
                    'affected_rows' => $stmt->rowCount()
                ];
            } else {
                $errorInfo = $stmt->errorInfo();
                throw new Exception("Error PDO ({$dbType}): " . ($errorInfo[2] ?? 'Error desconocido'));
            }

        } catch (PDOException $e) {
            throw new Exception("Error PDO: " . $e->getMessage());
        }
    }

    /**
     * Ejecutar consulta SQL con parámetros (general)
     */
    public function executeSQLs($sql, $params = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No hay base de datos seleccionada');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // -----------------------------------------------------------------
            // INTEGRACIÓN: TRADUCCIÓN AUTOMÁTICA
            // Aquí es donde ocurre la magia antes de procesar nada.
            // -----------------------------------------------------------------
            $sql = $this->translateSQL($sql, $dbType);
            // -----------------------------------------------------------------

            // Determinar tipo de consulta (sobre el SQL ya traducido)
            $firstWord = strtoupper(strtok(trim($sql), " \t\n\r\0\x0B"));
            
            // Agregamos 'WITH' porque es común en consultas complejas traducidas
            $isSelect = in_array($firstWord, ['SELECT', 'SHOW', 'DESC', 'DESCRIBE', 'WITH']);

            // Seleccionar BD para MySQL
            if (($dbType === 'mysql' || $dbType === 'mariadb') && $conn instanceof mysqli) {
                if (!$conn->select_db($this->currentDatabase)) {
                    throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
                }
            }

            // Ejecutar según tipo de conexión
            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $isSelect ?
                        $this->selectMySQL($conn, $sql, $params) :
                        $this->executeMySQL($conn, $sql, $params);

                case 'sqlite':
                case 'postgresql':
                case 'sqlserver':
                    return $isSelect ?
                        $this->selectPDO($conn, $sql, $params, $dbType) :
                        $this->executePDO($conn, $sql, $params, $dbType);

                default:
                    throw new Exception('Tipo de base de datos no soportado: ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * TRADUCTOR UNIVERSAL SQL
     * Convierte sintaxis MySQL a PostgreSQL, SQL Server o SQLite automáticamente.
     */
    private function translateSQL($sql, $targetDbType)
    {
        $sql = trim($sql);

        // Si es MySQL/MariaDB, se devuelve tal cual (asumimos que escribes en este formato)
        if ($targetDbType === 'mysql' || $targetDbType === 'mariadb') {
            return $sql;
        }

        // 1. Normalizar comillas de tablas y columnas (`campo` -> "campo" o [campo])
        if ($targetDbType === 'sqlserver') {
            $sql = preg_replace('/`([^`]+)`/', '[$1]', $sql);
        } else {
            $sql = str_replace('`', '"', $sql);
        }

        // 2. Normalizar funciones universales
        $sql = preg_replace('/IFNULL\s*\(/i', 'COALESCE(', $sql);

        // 3. Adaptación para PostgreSQL
        if ($targetDbType === 'postgresql') {
            // LIKE insensible a mayúsculas
            $sql = preg_replace('/\sLIKE\s/i', ' ILIKE ', $sql);
            // Fechas
            $sql = preg_replace('/YEAR\(([^)]+)\)/i', 'EXTRACT(YEAR FROM $1)', $sql);
            $sql = preg_replace('/MONTH\(([^)]+)\)/i', 'EXTRACT(MONTH FROM $1)', $sql);
        }

        // 4. Adaptación para SQL Server (La más compleja por el LIMIT)
        if ($targetDbType === 'sqlserver') {
            $sql = str_ireplace('NOW()', 'GETDATE()', $sql);
            $sql = str_ireplace('CURDATE()', 'CAST(GETDATE() AS DATE)', $sql);

            // LIMIT x, y (con coma)
            if (preg_match('/\s+LIMIT\s+(\d+)\s*,\s*(\d+)/i', $sql, $matches)) {
                $offset = $matches[1];
                $count  = $matches[2];
                $sql = preg_replace('/\s+LIMIT\s+(\d+)\s*,\s*(\d+)/i', '', $sql);
                if (stripos($sql, 'ORDER BY') === false) $sql .= " ORDER BY (SELECT NULL) ";
                $sql .= " OFFSET {$offset} ROWS FETCH NEXT {$count} ROWS ONLY";
            }
            // LIMIT x OFFSET y
            elseif (preg_match('/\s+LIMIT\s+(\d+)\s+OFFSET\s+(\d+)/i', $sql, $matches)) {
                $count  = $matches[1];
                $offset = $matches[2];
                $sql = preg_replace('/\s+LIMIT\s+(\d+)\s+OFFSET\s+(\d+)/i', '', $sql);
                if (stripos($sql, 'ORDER BY') === false) $sql .= " ORDER BY (SELECT NULL) ";
                $sql .= " OFFSET {$offset} ROWS FETCH NEXT {$count} ROWS ONLY";
            }
            // LIMIT x (sin offset) -> TOP x
            elseif (preg_match('/\s+LIMIT\s+(\d+)/i', $sql, $matches)) {
                $count = $matches[1];
                $sql = preg_replace('/\s+LIMIT\s+(\d+)/i', '', $sql);
                if (stripos($sql, 'SELECT DISTINCT') !== false) {
                    $sql = str_ireplace('SELECT DISTINCT', "SELECT DISTINCT TOP {$count}", $sql);
                } else {
                    $sql = preg_replace('/^SELECT\s/i', "SELECT TOP {$count} ", $sql);
                }
            }
        }

        // 5. Adaptación para SQLite
        if ($targetDbType === 'sqlite') {
            // Convertir LIMIT coma a LIMIT offset
            if (preg_match('/\s+LIMIT\s+(\d+)\s*,\s*(\d+)/i', $sql, $matches)) {
                $offset = $matches[1];
                $count  = $matches[2];
                $sql = preg_replace('/\s+LIMIT\s+(\d+)\s*,\s*(\d+)/i', " LIMIT $count OFFSET $offset", $sql);
            }
            $sql = str_ireplace('NOW()', "datetime('now')", $sql);
        }

        return $sql;
    }

    /**
     * Obtener un registro por ID
     */
    public function find($tableName, $id, $idColumn = 'id')
    {
        return $this->select($tableName, [
            'where' => [$idColumn => $id],
            'limit' => 1
        ]);
    }

    /**
     * Contar registros
     */
    public function count($tableName, $conditions = [])
    {
        $result = $this->select($tableName, [
            'columns' => ['COUNT(*) as total'],
            'where' => $conditions
        ]);

        if ($result['success'] && !empty($result['data'])) {
            $result['count'] = (int) $result['data'][0]['total'];
        } else {
            $result['count'] = 0;
        }

        return $result;
    }
    public function insert($tableName, $data)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No hay base de datos seleccionada');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validar nombre de tabla
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception('Nombre de tabla inválido');
            }

            // Validar que la tabla existe
            $tablesResult = $this->getTables();
            if (!$tablesResult['success']) {
                throw new Exception('No se pudieron obtener las tablas: ' . ($tablesResult['error'] ?? ''));
            }

            $tableExists = false;
            foreach ($tablesResult['tables'] as $table) {
                if (strcasecmp($table['name'], $tableName) === 0) {
                    $tableExists = true;
                    break;
                }
            }

            if (!$tableExists) {
                throw new Exception("La tabla '$tableName' no existe en la base de datos '{$this->currentDatabase}'");
            }

            // Construir consulta INSERT según el tipo de BD
            $columns = [];
            $values = [];
            $placeholders = [];

            foreach ($data as $column => $value) {
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
                    throw new Exception('Nombre de columna inválido: ' . $column);
                }

                // Escapar nombres según BD
                $quotedColumn = $this->quoteIdentifier($column, $dbType);
                $columns[] = $quotedColumn;
                $placeholders[] = '?';
                $values[] = $value;
            }

            $quotedTableName = $this->quoteIdentifier($tableName, $dbType);
            $sql = "INSERT INTO $quotedTableName (" . implode(', ', $columns) . ") 
                    VALUES (" . implode(', ', $placeholders) . ")";

            // Ejecutar según tipo de conexión
            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->insertMySQL($conn, $sql, $values);

                case 'sqlite':
                case 'postgresql':
                case 'sqlserver':
                    return $this->insertPDO($conn, $sql, $values, $dbType);

                default:
                    throw new Exception('Tipo de base de datos no soportado: ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Insertar en MySQL/MariaDB
     */
    private function insertMySQL($conn, $sql, $values)
    {
        if (!$conn instanceof mysqli) {
            throw new Exception('Conexión MySQL no válida');
        }

        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Error preparando consulta: " . $conn->error);
        }

        // Bind parameters dinámicamente
        if (!empty($values)) {
            $types = '';
            foreach ($values as $value) {
                if (is_int($value)) {
                    $types .= 'i';
                } elseif (is_float($value)) {
                    $types .= 'd';
                } elseif (is_null($value)) {
                    $types .= 's'; // MySQL trata NULL como string
                } elseif (is_bool($value)) {
                    $types .= 'i'; // Booleanos como enteros
                    $values[array_search($value, $values, true)] = (int) $value;
                } else {
                    $types .= 's';
                }
            }

            $stmt->bind_param($types, ...$values);
        }

        if ($stmt->execute()) {
            $insertId = $stmt->insert_id;
            $affectedRows = $stmt->affected_rows;
            $stmt->close();

            return [
                'success' => true,
                'message' => 'Registro insertado correctamente',
                'insert_id' => $insertId,
                'affected_rows' => $affectedRows
            ];
        } else {
            $error = $stmt->error;
            $stmt->close();
            throw new Exception("Error ejecutando INSERT: " . $error);
        }
    }

    /**
     * Insertar usando PDO (SQLite, PostgreSQL, SQL Server)
     */
    private function insertPDO($conn, $sql, $values, $dbType)
    {
        if (!$conn instanceof PDO) {
            throw new Exception('Conexión PDO no válida');
        }

        try {
            $stmt = $conn->prepare($sql);

            // Vincular parámetros
            foreach ($values as $index => $value) {
                $paramType = PDO::PARAM_STR;

                if (is_int($value)) {
                    $paramType = PDO::PARAM_INT;
                } elseif (is_bool($value)) {
                    $paramType = PDO::PARAM_BOOL;
                } elseif (is_null($value)) {
                    $paramType = PDO::PARAM_NULL;
                }

                $stmt->bindValue($index + 1, $value, $paramType);
            }

            if ($stmt->execute()) {
                $insertId = $conn->lastInsertId();

                return [
                    'success' => true,
                    'message' => 'Registro insertado correctamente',
                    'insert_id' => $insertId,
                    'affected_rows' => $stmt->rowCount()
                ];
            } else {
                $errorInfo = $stmt->errorInfo();
                throw new Exception("Error PDO ({$dbType}): " . ($errorInfo[2] ?? 'Error desconocido'));
            }

        } catch (PDOException $e) {
            throw new Exception("Error PDO: " . $e->getMessage());
        }
    }

    /**
     * Actualizar datos en tabla (MULTIPLATAFORMA)
     */
    public function update($tableName, $conditions, $data, $options = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No hay base de datos seleccionada');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validar nombre de tabla
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception('Nombre de tabla inválido');
            }

            // Validar datos
            if (empty($data) || !is_array($data)) {
                throw new Exception('Datos para actualizar no proporcionados o inválidos');
            }

            if (empty($conditions) || !is_array($conditions)) {
                throw new Exception('Condiciones para UPDATE no proporcionadas o inválidas');
            }

            // Construir SET clause
            $setParts = [];
            $values = [];

            foreach ($data as $column => $value) {
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
                    throw new Exception('Nombre de columna inválido: ' . $column);
                }

                $quotedColumn = $this->quoteIdentifier($column, $dbType);
                $setParts[] = "$quotedColumn = ?";
                $values[] = $value;
            }

            // Construir WHERE clause
            $whereParts = [];
            foreach ($conditions as $column => $value) {
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
                    throw new Exception('Nombre de columna en condición inválido: ' . $column);
                }

                $quotedColumn = $this->quoteIdentifier($column, $dbType);

                if (is_array($value)) {
                    // Para operadores especiales: ['>', 10] o ['IN', [1,2,3]]
                    $operator = strtoupper($value[0]);
                    $operand = $value[1];

                    if ($operator === 'IN' && is_array($operand)) {
                        $placeholders = implode(', ', array_fill(0, count($operand), '?'));
                        $whereParts[] = "$quotedColumn IN ($placeholders)";
                        $values = array_merge($values, $operand);
                    } elseif ($operator === 'BETWEEN' && is_array($operand) && count($operand) === 2) {
                        $whereParts[] = "$quotedColumn BETWEEN ? AND ?";
                        $values = array_merge($values, $operand);
                    } else {
                        $whereParts[] = "$quotedColumn $operator ?";
                        $values[] = $operand;
                    }
                } elseif ($value === null) {
                    $whereParts[] = "$quotedColumn IS NULL";
                } else {
                    $whereParts[] = "$quotedColumn = ?";
                    $values[] = $value;
                }
            }

            $quotedTableName = $this->quoteIdentifier($tableName, $dbType);
            $sql = "UPDATE $quotedTableName 
                    SET " . implode(', ', $setParts);

            if (!empty($whereParts)) {
                $sql .= " WHERE " . implode(' AND ', $whereParts);
            }

            // Agregar LIMIT para MySQL si se especifica
            if (isset($options['limit']) && ($dbType === 'mysql' || $dbType === 'mariadb')) {
                $sql .= " LIMIT " . (int) $options['limit'];
            }

            // Ejecutar
            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->executeMySQL($conn, $sql, $values);

                case 'sqlite':
                case 'postgresql':
                case 'sqlserver':
                    return $this->executePDO($conn, $sql, $values, $dbType);

                default:
                    throw new Exception('Tipo de base de datos no soportado: ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Eliminar registros de tabla (MULTIPLATAFORMA)
     */
    private function quoteIdentifier($identifier, $dbType)
    {
        switch ($dbType) {
            case 'mysql':
            case 'mariadb':
            case 'sqlite':
                return "`$identifier`";

            case 'postgresql':
                return "\"$identifier\"";

            case 'sqlserver':
                return "[$identifier]";

            default:
                return $identifier;
        }
    }

    public function delete($tableName, $conditions, $options = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No hay base de datos seleccionada');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validar nombre de tabla
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception('Nombre de tabla inválido');
            }

            // Validar condiciones
            if (empty($conditions) || !is_array($conditions)) {
                // Permitir DELETE sin condiciones? Mejor no por seguridad
                if (!isset($options['allow_empty_where']) || !$options['allow_empty_where']) {
                    throw new Exception('Condiciones para DELETE no proporcionadas. Use allow_empty_where para eliminar todos.');
                }
            }

            $quotedTableName = $this->quoteIdentifier($tableName, $dbType);
            $sql = "DELETE FROM $quotedTableName";
            $values = [];

            // Construir WHERE clause si hay condiciones
            if (!empty($conditions)) {
                $whereParts = [];
                foreach ($conditions as $column => $value) {
                    if (!preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
                        throw new Exception('Nombre de columna en condición inválido: ' . $column);
                    }

                    $quotedColumn = $this->quoteIdentifier($column, $dbType);

                    if (is_array($value)) {
                        $operator = strtoupper($value[0]);
                        $operand = $value[1];

                        if ($operator === 'IN' && is_array($operand)) {
                            $placeholders = implode(', ', array_fill(0, count($operand), '?'));
                            $whereParts[] = "$quotedColumn IN ($placeholders)";
                            $values = array_merge($values, $operand);
                        } else {
                            $whereParts[] = "$quotedColumn $operator ?";
                            $values[] = $operand;
                        }
                    } elseif ($value === null) {
                        $whereParts[] = "$quotedColumn IS NULL";
                    } else {
                        $whereParts[] = "$quotedColumn = ?";
                        $values[] = $value;
                    }
                }

                $sql .= " WHERE " . implode(' AND ', $whereParts);
            }

            // Agregar LIMIT para MySQL si se especifica
            if (isset($options['limit']) && ($dbType === 'mysql' || $dbType === 'mariadb')) {
                $sql .= " LIMIT " . (int) $options['limit'];
            }

            // Ejecutar
            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->executeMySQL($conn, $sql, $values);

                case 'sqlite':
                case 'postgresql':
                case 'sqlserver':
                    return $this->executePDO($conn, $sql, $values, $dbType);

                default:
                    throw new Exception('Tipo de base de datos no soportado: ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Fallback para SQLite (recrear tabla)
     */
    private function addColumnSQLiteFallback($conn, $tableName, $columnName, $columnType, $options)
    {
        // 1. Obtener estructura actual
        $stmt = $conn->query("SELECT sql FROM sqlite_master WHERE type='table' AND name='$tableName'");
        $createSql = $stmt->fetch(PDO::FETCH_ASSOC)['sql'];

        // 2. Modificar CREATE TABLE
        $newCreateSql = preg_replace(
            '/\)$/',
            ", `$columnName` $columnType)",
            $createSql
        );

        // 3. Crear tabla temporal
        $tempTable = "temp_{$tableName}_" . time();
        $conn->exec(str_replace("CREATE TABLE `$tableName`", "CREATE TABLE `$tempTable`", $newCreateSql));

        // 4. Copiar datos
        $columns = $this->getSQLiteTableColumns($conn, $tableName);
        $columnList = implode(', ', array_map(function ($col) {
            return "`{$col['name']}`";
        }, $columns));

        $conn->exec("INSERT INTO `$tempTable` ($columnList) SELECT $columnList FROM `$tableName`");

        // 5. Reemplazar tabla
        $conn->exec("DROP TABLE `$tableName`");
        $conn->exec("ALTER TABLE `$tempTable` RENAME TO `$tableName`");

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' agregada (tabla recreada)",
            'note' => 'SQLite requiere recrear la tabla para agregar columnas'
        ];
    }

    /**
     * Agregar columna en PostgreSQL
     */
    private function addColumnPostgreSQL($conn, $tableName, $columnName, $columnType, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión PostgreSQL no válida');
        }

        $sql = "ALTER TABLE \"$tableName\" ADD COLUMN \"$columnName\" $columnType";

        if (isset($options['default'])) {
            $default = $this->escapeValue($options['default'], $conn);
            $sql .= " DEFAULT $default";
        }

        if (isset($options['nullable']) && !$options['nullable']) {
            $sql .= " NOT NULL";
        }

        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' agregada a '$tableName'",
            'sql' => $sql
        ];
    }

    /**
     * Agregar columna en SQL Server
     */
    private function addColumnSQLServer($conn, $tableName, $columnName, $columnType, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQL Server no válida');
        }

        $sql = "ALTER TABLE [$tableName] ADD [$columnName] $columnType";

        if (isset($options['default'])) {
            $default = $this->escapeValue($options['default'], $conn);
            $sql .= " CONSTRAINT DF_{$tableName}_{$columnName} DEFAULT $default";
        }

        if (isset($options['nullable']) && !$options['nullable']) {
            $sql .= " NOT NULL";
        }

        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' agregada a '$tableName'",
            'sql' => $sql
        ];
    }

    /**
     * Eliminar columna de tabla (MULTIPLATAFORMA)
     */
    public function dropColumn($tableName, $columnName)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->dropColumnMySQL($conn, $tableName, $columnName);

                case 'sqlite':
                    return $this->dropColumnSQLite($conn, $tableName, $columnName);

                case 'postgresql':
                    return $this->dropColumnPostgreSQL($conn, $tableName, $columnName);

                case 'sqlserver':
                    return $this->dropColumnSQLServer($conn, $tableName, $columnName);

                default:
                    throw new Exception("Eliminar columna no soportado para: $dbType");
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Eliminar columna en MySQL
     */
    private function dropColumnMySQL($conn, $tableName, $columnName)
    {
        if (!($conn instanceof mysqli)) {
            throw new Exception('Conexión MySQL no válida');
        }

        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        $sql = "ALTER TABLE `$tableName` DROP COLUMN `$columnName`";

        if ($conn->query($sql) === TRUE) {
            return [
                'success' => true,
                'message' => "✅ Columna '$columnName' eliminada de '$tableName'"
            ];
        } else {
            throw new Exception("Error MySQL: " . $conn->error);
        }
    }

    /**
     * Eliminar columna en SQLite (requiere recrear tabla)
     */
    private function dropColumnSQLite($conn, $tableName, $columnName)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQLite no válida');
        }

        // SQLite no soporta DROP COLUMN directamente
        // Necesitamos recrear la tabla sin esa columna

        // 1. Obtener todas las columnas excepto la que queremos eliminar
        $columns = $this->getSQLiteTableColumns($conn, $tableName);
        $filteredColumns = array_filter($columns, function ($col) use ($columnName) {
            return $col['name'] !== $columnName;
        });

        if (count($filteredColumns) === 0) {
            throw new Exception('No se puede eliminar todas las columnas');
        }

        // 2. Crear nueva tabla
        $tempTable = "temp_{$tableName}_" . time();

        $columnDefs = [];
        foreach ($filteredColumns as $col) {
            $def = "`{$col['name']}` {$col['type']}";
            if (!$col['notnull'])
                $def .= " NOT NULL";
            if ($col['dflt_value'] !== null)
                $def .= " DEFAULT {$col['dflt_value']}";
            $columnDefs[] = $def;
        }

        $createSql = "CREATE TABLE `$tempTable` (\n  " . implode(",\n  ", $columnDefs) . "\n)";
        $conn->exec($createSql);

        // 3. Copiar datos
        $columnList = implode(', ', array_map(function ($col) {
            return "`{$col['name']}`";
        }, $filteredColumns));

        $conn->exec("INSERT INTO `$tempTable` ($columnList) SELECT $columnList FROM `$tableName`");

        // 4. Reemplazar tabla
        $conn->exec("DROP TABLE `$tableName`");
        $conn->exec("ALTER TABLE `$tempTable` RENAME TO `$tableName`");

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' eliminada (tabla recreada)",
            'note' => 'SQLite requiere recrear la tabla para eliminar columnas'
        ];
    }

    /**
     * Eliminar columna en PostgreSQL
     */
    private function dropColumnPostgreSQL($conn, $tableName, $columnName)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión PostgreSQL no válida');
        }

        // Primero eliminar constraints si existen
        try {
            $stmt = $conn->query("
                SELECT conname 
                FROM pg_constraint 
                WHERE conrelid = '$tableName'::regclass 
                AND conname LIKE '%{$columnName}%'
            ");

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $conn->exec("ALTER TABLE \"$tableName\" DROP CONSTRAINT \"{$row['conname']}\"");
            }
        } catch (Exception $e) {
            // Ignorar errores de constraints
        }

        $sql = "ALTER TABLE \"$tableName\" DROP COLUMN \"$columnName\" CASCADE";
        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' eliminada de '$tableName'"
        ];
    }

    /**
     * Eliminar columna en SQL Server
     */
    private function dropColumnSQLServer($conn, $tableName, $columnName)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQL Server no válida');
        }

        // Primero eliminar constraints si existen
        try {
            $stmt = $conn->query("
                SELECT name 
                FROM sys.default_constraints
                WHERE parent_object_id = OBJECT_ID('[$tableName]')
                AND parent_column_id = COLUMN_ID('[$tableName]', '[$columnName]')
            ");

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $conn->exec("ALTER TABLE [$tableName] DROP CONSTRAINT [{$row['name']}]");
            }
        } catch (Exception $e) {
            // Ignorar errores de constraints
        }

        $sql = "ALTER TABLE [$tableName] DROP COLUMN [$columnName]";
        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Columna '$columnName' eliminada de '$tableName'"
        ];
    }

    /**
     * Agregar llave foránea (MULTIPLATAFORMA)
     */
    public function addForeignKey($tableName, $columnName, $referencedTable, $referencedColumn, $options = [])
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            switch ($dbType) {
                case 'mysql':
                case 'mariadb':
                    return $this->addForeignKeyMySQL($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options);

                case 'postgresql':
                    return $this->addForeignKeyPostgreSQL($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options);

                case 'sqlserver':
                    return $this->addForeignKeySQLServer($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options);

                case 'sqlite':
                    return $this->addForeignKeySQLite($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options);

                default:
                    throw new Exception("Llave foránea no soportada para: $dbType");
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Agregar llave foránea en MySQL
     */
    private function addForeignKeyMySQL($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options)
    {
        if (!($conn instanceof mysqli)) {
            throw new Exception('Conexión MySQL no válida');
        }

        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        $fkName = isset($options['name']) ? $options['name'] : "fk_{$tableName}_{$columnName}";
        $fkName = substr($fkName, 0, 64); // MySQL limita a 64 caracteres

        $sql = "ALTER TABLE `$tableName` 
                ADD CONSTRAINT `$fkName` 
                FOREIGN KEY (`$columnName`) 
                REFERENCES `$referencedTable` (`$referencedColumn`)";

        // Opciones adicionales
        if (isset($options['onDelete'])) {
            $sql .= " ON DELETE {$options['onDelete']}";
        }

        if (isset($options['onUpdate'])) {
            $sql .= " ON UPDATE {$options['onUpdate']}";
        }

        if ($conn->query($sql) === TRUE) {
            return [
                'success' => true,
                'message' => "✅ Llave foránea agregada a '$tableName.$columnName'",
                'constraint' => $fkName
            ];
        } else {
            throw new Exception("Error MySQL: " . $conn->error);
        }
    }

    /**
     * Agregar llave foránea en PostgreSQL
     */
    private function addForeignKeyPostgreSQL($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión PostgreSQL no válida');
        }

        $fkName = isset($options['name']) ? $options['name'] : "fk_{$tableName}_{$columnName}";

        $sql = "ALTER TABLE \"$tableName\" 
                ADD CONSTRAINT \"$fkName\" 
                FOREIGN KEY (\"$columnName\") 
                REFERENCES \"$referencedTable\" (\"$referencedColumn\")";

        if (isset($options['onDelete'])) {
            $sql .= " ON DELETE {$options['onDelete']}";
        }

        if (isset($options['onUpdate'])) {
            $sql .= " ON UPDATE {$options['onUpdate']}";
        }

        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Llave foránea agregada a '$tableName.$columnName'",
            'constraint' => $fkName
        ];
    }

    /**
     * Agregar llave foránea en SQL Server
     */
    private function addForeignKeySQLServer($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQL Server no válida');
        }

        $fkName = isset($options['name']) ? $options['name'] : "FK_{$tableName}_{$columnName}";

        $sql = "ALTER TABLE [$tableName] 
                ADD CONSTRAINT [$fkName] 
                FOREIGN KEY ([$columnName]) 
                REFERENCES [$referencedTable] ([$referencedColumn])";

        if (isset($options['onDelete'])) {
            $sql .= " ON DELETE {$options['onDelete']}";
        }

        if (isset($options['onUpdate'])) {
            $sql .= " ON UPDATE {$options['onUpdate']}";
        }

        $conn->exec($sql);

        return [
            'success' => true,
            'message' => "✅ Llave foránea agregada a '$tableName.$columnName'",
            'constraint' => $fkName
        ];
    }

    /**
     * Agregar llave foránea en SQLite
     */
    private function addForeignKeySQLite($conn, $tableName, $columnName, $referencedTable, $referencedColumn, $options)
    {
        if (!($conn instanceof PDO)) {
            throw new Exception('Conexión SQLite no válida');
        }

        // SQLite solo soporta FOREIGN KEY en la creación de la tabla
        // Necesitamos recrear la tabla con la constraint

        return [
            'success' => false,
            'error' => 'SQLite requiere recrear la tabla para agregar llaves foráneas',
            'note' => 'Crea la tabla con la llave foránea desde el principio o usa un script de migración'
        ];
    }

    /**
     * Parsear SQL para crear esquema (MULTIPLATAFORMA)
     */
    public function parseSQL($sql)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Normalizar SQL según el tipo de BD
            $sql = $this->normalizeSQL($sql, $dbType);

            // Seleccionar BD para MySQL
            if (($dbType === 'mysql' || $dbType === 'mariadb') && $conn instanceof mysqli) {
                if (!$conn->select_db($this->currentDatabase)) {
                    throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
                }
            }

            // Dividir consultas inteligentemente
            $queries = $this->splitSQLQueries($sql, $dbType);
            $executed = 0;
            $errors = [];

            foreach ($queries as $query) {
                $query = trim($query);
                if (empty($query))
                    continue;

                try {
                    if ($conn instanceof mysqli) {
                        if ($conn->query($query) === TRUE) {
                            $executed++;
                        } else {
                            $errors[] = "MySQL: " . $conn->error;
                        }
                    } elseif ($conn instanceof PDO) {
                        $result = $conn->exec($query);
                        if ($result !== false) {
                            $executed++;
                        } else {
                            $errorInfo = $conn->errorInfo();
                            $errors[] = "PDO ({$dbType}): " . ($errorInfo[2] ?? 'Error desconocido');
                        }
                    }
                } catch (Exception $e) {
                    $errors[] = "Excepción: " . $e->getMessage();
                }
            }

            if (count($errors) > 0) {
                return [
                    'success' => false,
                    'error' => implode('; ', $errors),
                    'executed' => $executed,
                    'total' => count($queries)
                ];
            }

            return [
                'success' => true,
                'message' => "✅ $executed consultas ejecutadas correctamente",
                'executed' => $executed,
                'total' => count($queries)
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Normalizar SQL según tipo de BD
     */
    private function normalizeSQL($sql, $dbType)
    {
        // Convertir a minúsculas para procesamiento
        $lowerSql = strtolower($sql);

        // MySQL/MariaDB
        if ($dbType === 'mysql' || $dbType === 'mariadb') {
            // Asegurar engine InnoDB y charset utf8mb4
            if (strpos($lowerSql, 'create table') !== false && strpos($lowerSql, 'engine=') === false) {
                $sql = preg_replace('/\);$/im', ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;", $sql);
            }
        }

        // SQLite: simplificar tipos
        if ($dbType === 'sqlite') {
            $sql = preg_replace('/\bint\(\d+\)\b/i', 'INTEGER', $sql);
            $sql = preg_replace('/\bvarchar\(\d+\)\b/i', 'TEXT', $sql);
            $sql = preg_replace('/\btext\(\d+\)\b/i', 'TEXT', $sql);
        }

        return $sql;
    }

    /**
     * Dividir consultas SQL según tipo de BD
     */
    private function splitSQLQueries($sql, $dbType)
    {
        // Eliminar comentarios
        $sql = preg_replace('/--.*$/m', '', $sql);
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

        if ($dbType === 'sqlserver') {
            // SQL Server usa GO como separador
            return preg_split('/\bGO\b/i', $sql);
        } else {
            // Otros usan punto y coma
            return explode(';', $sql);
        }
    }

    /**
     * Sanitizar tipo de columna según BD
     */
    private function sanitizeColumnType($type, $dbType)
    {
        $type = strtoupper(trim($type));

        // Mapear tipos comunes
        $typeMap = [
            'mysql' => [
                'TINYTEXT' => 'VARCHAR(255)',
                'STRING' => 'VARCHAR(255)',
                'BOOL' => 'TINYINT(1)',
                'BOOLEAN' => 'TINYINT(1)',
                'DATETIME' => 'TIMESTAMP',
                'TEXT' => 'TEXT',
                'LONGTEXT' => 'LONGTEXT',
                'BLOB' => 'LONGBLOB'
            ],
            'sqlite' => [
                'VARCHAR' => 'TEXT',
                'CHAR' => 'TEXT',
                'TINYTEXT' => 'TEXT',
                'TEXT' => 'TEXT',
                'LONGTEXT' => 'TEXT',
                'INT' => 'INTEGER',
                'TINYINT' => 'INTEGER',
                'SMALLINT' => 'INTEGER',
                'MEDIUMINT' => 'INTEGER',
                'BIGINT' => 'INTEGER',
                'BOOL' => 'INTEGER',
                'BOOLEAN' => 'INTEGER',
                'DATETIME' => 'TEXT',
                'TIMESTAMP' => 'TEXT',
                'BLOB' => 'BLOB'
            ],
            'postgresql' => [
                'TINYTEXT' => 'VARCHAR',
                'TEXT' => 'TEXT',
                'LONGTEXT' => 'TEXT',
                'TINYINT' => 'SMALLINT',
                'DATETIME' => 'TIMESTAMP',
                'BOOL' => 'BOOLEAN'
            ],
            'sqlserver' => [
                'TINYTEXT' => 'VARCHAR(255)',
                'TEXT' => 'VARCHAR(MAX)',
                'LONGTEXT' => 'VARCHAR(MAX)',
                'DATETIME' => 'DATETIME2',
                'BOOL' => 'BIT'
            ]
        ];

        if (isset($typeMap[$dbType][$type])) {
            return $typeMap[$dbType][$type];
        }

        return $type;
    }

    /**
     * Escapar valores según conexión
     */
    private function escapeValue($value, $connection)
    {
        if ($connection instanceof mysqli) {
            return "'" . $connection->real_escape_string($value) . "'";
        } elseif ($connection instanceof PDO) {
            return $connection->quote($value);
        }

        return "'" . addslashes($value) . "'";
    }

    /**
     * Obtener columnas de tabla SQLite
     */
    private function getSQLiteTableColumns($conn, $tableName)
    {
        $stmt = $conn->query("PRAGMA table_info('$tableName')");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    /**
     * Crear nueva tabla
     */
    public function createTable($tableName, $columns)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Validar nombre
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $tableName)) {
                throw new Exception('Nombre de tabla inválido');
            }

            switch ($dbType) {
                case 'mysql':
                    return $this->createMySQLTable($conn, $tableName, $columns);

                default:
                    throw new Exception('Creación de tablas no implementada para ' . $dbType);
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Crear tabla MySQL
     */
    private function createMySQLTable($conn, $tableName, $columns)
    {
        // Seleccionar BD
        if (!$conn->select_db($this->currentDatabase)) {
            throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
        }

        // Construir SQL
        $columnDefs = [];
        foreach ($columns as $column) {
            $name = $conn->real_escape_string($column['name']);
            $type = $conn->real_escape_string($column['type']);
            $nullable = isset($column['nullable']) && $column['nullable'] ? '' : 'NOT NULL';

            $columnDefs[] = "`$name` $type $nullable";
        }

        $sql = "CREATE TABLE `$tableName` (\n  " .
            implode(",\n  ", $columnDefs) .
            "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        if ($conn->query($sql) === TRUE) {
            return ['success' => true, 'message' => "✅ Tabla '$tableName' creada"];
        } else {
            throw new Exception("Error: " . $conn->error);
        }
    }

    /**
     * Ejecutar consulta SQL
     */
    public function executeSQL($sql)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();
            $config = ConfiguradorController::loadConfig();
            $dbType = strtolower($config['dbType']);

            // Seleccionar BD para MySQL
            if ($dbType === 'mysql' && $conn instanceof mysqli) {
                if (!$conn->select_db($this->currentDatabase)) {
                    throw new Exception("No se pudo seleccionar la BD: {$this->currentDatabase}");
                }
            }

            // Ejecutar
            if ($conn instanceof mysqli) {
                $result = $conn->query($sql);

                if ($result === TRUE) {
                    return [
                        'success' => true,
                        'message' => '✅ Consulta ejecutada',
                        'affected_rows' => $conn->affected_rows
                    ];
                } elseif ($result) {
                    // Es un SELECT
                    $rows = [];
                    while ($row = $result->fetch_assoc()) {
                        $rows[] = $row;
                    }
                    $result->free();

                    return [
                        'success' => true,
                        'message' => '✅ Consulta ejecutada',
                        'data' => $rows,
                        'row_count' => count($rows)
                    ];
                } else {
                    throw new Exception("Error: " . $conn->error);
                }
            } elseif ($conn instanceof PDO) {
                $stmt = $conn->query($sql);

                if (strtoupper(substr(trim($sql), 0, 6)) === 'SELECT') {
                    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    return [
                        'success' => true,
                        'data' => $rows,
                        'row_count' => count($rows)
                    ];
                } else {
                    return [
                        'success' => true,
                        'affected_rows' => $stmt->rowCount()
                    ];
                }
            }

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Eliminar tabla
     */
    public function dropTable($tableName)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();

            if ($conn instanceof mysqli) {
                if (!$conn->select_db($this->currentDatabase)) {
                    throw new Exception("No se pudo seleccionar la BD");
                }

                $sql = "DROP TABLE `$tableName`";

                if ($conn->query($sql) === TRUE) {
                    return ['success' => true, 'message' => "✅ Tabla '$tableName' eliminada"];
                } else {
                    throw new Exception("Error: " . $conn->error);
                }
            }

            throw new Exception('Operación no soportada para este tipo de BD');

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Renombrar tabla
     */
    public function renameTable($oldName, $newName)
    {
        try {
            if (empty($this->currentDatabase)) {
                throw new Exception('No se ha seleccionado una base de datos');
            }

            $conn = ConfiguradorController::getConnection();

            if ($conn instanceof mysqli) {
                if (!$conn->select_db($this->currentDatabase)) {
                    throw new Exception("No se pudo seleccionar la BD");
                }

                $sql = "RENAME TABLE `$oldName` TO `$newName`";

                if ($conn->query($sql) === TRUE) {
                    return ['success' => true, 'message' => "✅ Tabla renombrada a '$newName'"];
                } else {
                    throw new Exception("Error: " . $conn->error);
                }
            }

            throw new Exception('Operación no soportada para este tipo de BD');

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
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

            // Establecer base de datos si viene en la solicitud
            if (isset($input['database'])) {
                $this->setDatabase($input['database']);
            }

            $action = $input['action'];
            $response = null;

            switch ($action) {
                case 'get_tables':
                    $response = $this->getTables();
                    break;

                case 'create_table':
                    if (!isset($input['table_name'])) {
                        throw new Exception('Nombre de tabla no proporcionado');
                    }
                    if (!isset($input['columns'])) {
                        throw new Exception('Columnas no proporcionadas');
                    }
                    $response = $this->createTable($input['table_name'], $input['columns']);
                    break;

                case 'execute_sql':
                    if (!isset($input['sql'])) {
                        throw new Exception('SQL no proporcionado');
                    }
                    $response = $this->executeSQLs($input['sql']);
                    break;

                case 'drop_table':
                    if (!isset($input['table_name'])) {
                        throw new Exception('Nombre de tabla no proporcionado');
                    }
                    $response = $this->dropTable($input['table_name']);
                    break;

                case 'rename_table':
                    if (!isset($input['old_name']) || !isset($input['new_name'])) {
                        throw new Exception('Nombres no proporcionados');
                    }
                    $response = $this->renameTable($input['old_name'], $input['new_name']);
                    break;

                case 'add_column':
                    if (!isset($input['table_name']) || !isset($input['column_name']) || !isset($input['column_type'])) {
                        throw new Exception('Datos incompletos para agregar columna');
                    }
                    $response = $this->addColumn(
                        $input['table_name'],
                        $input['column_name'],
                        $input['column_type'],
                        $input['options'] ?? []
                    );
                    break;

                case 'drop_column':
                    if (!isset($input['table_name']) || !isset($input['column_name'])) {
                        throw new Exception('Datos incompletos para eliminar columna');
                    }
                    $response = $this->dropColumn($input['table_name'], $input['column_name']);
                    break;

                case 'add_foreign_key':
                    if (
                        !isset($input['table_name']) || !isset($input['column_name']) ||
                        !isset($input['referenced_table']) || !isset($input['referenced_column'])
                    ) {
                        throw new Exception('Datos incompletos para agregar llave foránea');
                    }
                    $response = $this->addForeignKey(
                        $input['table_name'],
                        $input['column_name'],
                        $input['referenced_table'],
                        $input['referenced_column'],
                        $input['options'] ?? []
                    );
                    break;

                case 'insert':
                    if (!isset($input['table_name']) || !isset($input['data'])) {
                        throw new Exception('Datos incompletos para INSERT');
                    }
                    $response = $this->insert($input['table_name'], $input['data']);
                    break;

                case 'update':
                    if (!isset($input['table_name']) || !isset($input['conditions']) || !isset($input['data'])) {
                        throw new Exception('Datos incompletos para UPDATE');
                    }
                    $response = $this->update(
                        $input['table_name'],
                        $input['conditions'],
                        $input['data'],
                        $input['options'] ?? []
                    );
                    break;

                case 'delete':
                    if (!isset($input['table_name']) || !isset($input['conditions'])) {
                        throw new Exception('Datos incompletos para DELETE');
                    }
                    $response = $this->delete(
                        $input['table_name'],
                        $input['conditions'],
                        $input['options'] ?? []
                    );
                    break;

                case 'select':
                    if (!isset($input['table_name'])) {
                        throw new Exception('Nombre de tabla no proporcionado');
                    }
                    $response = $this->select(
                        $input['table_name'],
                        $input['options'] ?? []
                    );
                    break;

                case 'find':
                    if (!isset($input['table_name']) || !isset($input['id'])) {
                        throw new Exception('Datos incompletos para FIND');
                    }
                    $response = $this->find(
                        $input['table_name'],
                        $input['id'],
                        $input['id_column'] ?? 'id'
                    );
                    break;

                case 'count':
                    if (!isset($input['table_name'])) {
                        throw new Exception('Nombre de tabla no proporcionado');
                    }
                    $response = $this->count(
                        $input['table_name'],
                        $input['conditions'] ?? []
                    );
                    break;

                case 'execute_sqls':
                    if (!isset($input['sql'])) {
                        throw new Exception('SQL no proporcionado');
                    }
                    $response = $this->executeSQLs(
                        $input['sql'],
                        $input['params'] ?? []
                    );
                    break;
                case 'parse_sql':
                    if (!isset($input['sql'])) {
                        throw new Exception('SQL no proporcionado');
                    }
                    $response = $this->parseSQL($input['sql']);
                    break;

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
}

// Si se accede directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new SchemaController();
    $controller->handleRequest();
}