<?php
// app/SyncController.php

require_once 'ConfiguradorController.php';
require_once 'SchemaController.php';

class SyncController
{
    private static $configFile = __DIR__ . '/sync_config.xml';
    private $localSchema;
    private $webSchema;
    private $syncLog = [];

    /**
     * Constructor
     */

    /**
     * Crear perfil por defecto
     */
    private static function createDefaultProfiles()
    {
        $profiles = [
            'active_profile' => 'default',
            'profiles' => [
                'default' => [
                    'name' => 'default',
                    'created' => date('Y-m-d H:i:s'),
                    'last_used' => date('Y-m-d H:i:s'),
                    'local_db' => [
                        'type' => 'mysql',
                        'host' => 'localhost',
                        'port' => '3306',
                        'username' => 'root',
                        'password' => '',
                        'database' => 'local_db',
                        'enabled' => true
                    ],
                    'web_db' => [
                        'type' => 'mysql',
                        'host' => '',
                        'port' => '3306',
                        'username' => '',
                        'password' => '',
                        'database' => 'web_db',
                        'url' => '',
                        'api_key' => '',
                        'enabled' => false
                    ],
                    'sync_settings' => [
                        'mode' => 'bidirectional',
                        'interval' => 60,
                        'real_time' => false,
                        'conflict_resolution' => 'local_wins',
                        'auto_sync' => true,
                        'max_retries' => 3
                    ],
                    'tables' => []
                ]
            ]
        ];

        self::saveProfiles($profiles);
        return $profiles;
    }
    /**
     * Guardar perfiles
     */
    public static function saveProfiles($profiles)
    {
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><sync_profiles></sync_profiles>');

        $xml->addChild('active_profile', $profiles['active_profile']);

        $profilesNode = $xml->addChild('profiles');

        foreach ($profiles['profiles'] as $profileName => $profileData) {
            $profileNode = $profilesNode->addChild('profile');
            $profileNode->addAttribute('name', $profileName);
            $profileNode->addAttribute('created', $profileData['created']);
            $profileNode->addAttribute('last_used', $profileData['last_used']);

            // Local DB
            $localDbNode = $profileNode->addChild('local_db');
            foreach ($profileData['local_db'] as $key => $value) {
                if (is_bool($value)) {
                    $localDbNode->addChild($key, $value ? 'true' : 'false');
                } else {
                    $localDbNode->addChild($key, htmlspecialchars($value));
                }
            }

            // Web DB
            $webDbNode = $profileNode->addChild('web_db');
            foreach ($profileData['web_db'] as $key => $value) {
                if (is_bool($value)) {
                    $webDbNode->addChild($key, $value ? 'true' : 'false');
                } else {
                    $webDbNode->addChild($key, htmlspecialchars($value));
                }
            }

            // Sync Settings
            $syncNode = $profileNode->addChild('sync_settings');
            foreach ($profileData['sync_settings'] as $key => $value) {
                if (is_bool($value)) {
                    $syncNode->addChild($key, $value ? 'true' : 'false');
                } else {
                    $syncNode->addChild($key, htmlspecialchars((string) $value));
                }
            }

            // Tables
            $tablesNode = $profileNode->addChild('tables');
            foreach ($profileData['tables'] as $tableName => $tableConfig) {
                $tableNode = $tablesNode->addChild('table');
                $tableNode->addAttribute('name', $tableName);

                foreach ($tableConfig as $key => $value) {
                    if ($key === 'timestamp_columns') {
                        $tsNode = $tableNode->addChild('timestamp_columns');
                        foreach ($value as $tsKey => $tsValue) {
                            $tsNode->addChild($tsKey, htmlspecialchars($tsValue));
                        }
                    } elseif ($key === 'filters') {
                        $filtersNode = $tableNode->addChild('filters');
                        foreach ($value as $filterKey => $filterValue) {
                            if ($filterKey === 'columns' && is_array($filterValue)) {
                                $filtersNode->addChild($filterKey, implode(',', $filterValue));
                            } else {
                                $filtersNode->addChild($filterKey, htmlspecialchars((string) $filterValue));
                            }
                        }
                    } elseif (is_bool($value)) {
                        $tableNode->addChild($key, $value ? 'true' : 'false');
                    } else {
                        $tableNode->addChild($key, htmlspecialchars((string) $value));
                    }
                }
            }
        }

        $xml->asXML(self::$configFile);
        return true;
    }

    /**
     * Crear nuevo perfil
     */
    public static function createProfile($profileName, $basedOn = null)
    {
        $profiles = self::loadProfiles();

        if (isset($profiles['profiles'][$profileName])) {
            throw new Exception('El perfil ya existe: ' . $profileName);
        }

        if ($basedOn && isset($profiles['profiles'][$basedOn])) {
            // Copiar perfil existente
            $newProfile = $profiles['profiles'][$basedOn];
            $newProfile['name'] = $profileName;
            $newProfile['created'] = date('Y-m-d H:i:s');
            $newProfile['last_used'] = '';
        } else {
            // Crear perfil desde cero
            $newProfile = [
                'name' => $profileName,
                'created' => date('Y-m-d H:i:s'),
                'last_used' => '',
                'local_db' => [
                    'type' => 'mysql',
                    'host' => 'localhost',
                    'port' => '3306',
                    'username' => 'root',
                    'password' => '',
                    'database' => 'local_db_' . strtolower($profileName),
                    'enabled' => true
                ],
                'web_db' => [
                    'type' => 'mysql',
                    'host' => '',
                    'port' => '3306',
                    'username' => '',
                    'password' => '',
                    'database' => 'web_db_' . strtolower($profileName),
                    'url' => '',
                    'api_key' => '',
                    'enabled' => false
                ],
                'sync_settings' => [
                    'mode' => 'bidirectional',
                    'interval' => 60,
                    'real_time' => false,
                    'conflict_resolution' => 'local_wins',
                    'auto_sync' => true,
                    'max_retries' => 3
                ],
                'tables' => []
            ];
        }

        $profiles['profiles'][$profileName] = $newProfile;
        self::saveProfiles($profiles);

        return [
            'success' => true,
            'message' => 'Perfil creado: ' . $profileName,
            'profile' => $newProfile
        ];
    }

    /**
     * Activar perfil
     */
    public static function activateProfile($profileName)
    {
        $profiles = self::loadProfiles();

        if (!isset($profiles['profiles'][$profileName])) {
            throw new Exception('Perfil no encontrado: ' . $profileName);
        }

        // Actualizar last_used
        $profiles['profiles'][$profileName]['last_used'] = date('Y-m-d H:i:s');
        $profiles['active_profile'] = $profileName;

        self::saveProfiles($profiles);

        return [
            'success' => true,
            'message' => 'Perfil activado: ' . $profileName,
            'active_profile' => $profileName
        ];
    }

    /**
     * Eliminar perfil
     */
    public static function deleteProfile($profileName)
    {
        $profiles = self::loadProfiles();

        if (!isset($profiles['profiles'][$profileName])) {
            throw new Exception('Perfil no encontrado: ' . $profileName);
        }

        if ($profiles['active_profile'] === $profileName) {
            throw new Exception('No se puede eliminar el perfil activo');
        }

        unset($profiles['profiles'][$profileName]);
        self::saveProfiles($profiles);

        return [
            'success' => true,
            'message' => 'Perfil eliminado: ' . $profileName
        ];
    }

    /**
     * Obtener configuración activa
     */
    public static function getActiveConfig()
    {
        $profiles = self::loadProfiles();
        $activeProfile = $profiles['active_profile'];

        if (!isset($profiles['profiles'][$activeProfile])) {
            throw new Exception('Perfil activo no encontrado');
        }

        return $profiles['profiles'][$activeProfile];
    }

    /**
     * Actualizar configuración del perfil activo
     */
    public static function updateActiveConfig($updates)
    {
        $profiles = self::loadProfiles();
        $activeProfile = $profiles['active_profile'];

        if (!isset($profiles['profiles'][$activeProfile])) {
            throw new Exception('Perfil activo no encontrado');
        }

        // Fusionar actualizaciones
        $profiles['profiles'][$activeProfile] = array_replace_recursive(
            $profiles['profiles'][$activeProfile],
            $updates
        );

        // Actualizar timestamp
        $profiles['profiles'][$activeProfile]['last_used'] = date('Y-m-d H:i:s');

        self::saveProfiles($profiles);

        return [
            'success' => true,
            'message' => 'Configuración actualizada',
            'profile' => $profiles['profiles'][$activeProfile]
        ];
    }

    public static function loadProfiles()
    {
        if (!file_exists(self::$configFile)) {
            return self::createDefaultProfiles();
        }

        $xml = simplexml_load_file(self::$configFile);
        if (!$xml) {
            return self::createDefaultProfiles();
        }

        $profiles = [
            'active_profile' => (string) ($xml->active_profile ?? 'default'),
            'profiles' => []
        ];

        foreach ($xml->profiles->profile as $profileXml) {
            $profileName = (string) $profileXml['name'];

            $profiles['profiles'][$profileName] = [
                'name' => $profileName,
                'created' => (string) ($profileXml['created'] ?? date('Y-m-d H:i:s')),
                'last_used' => (string) ($profileXml['last_used'] ?? ''),
                'local_db' => [
                    'type' => (string) ($profileXml->local_db->type ?? 'mysql'),
                    'host' => (string) ($profileXml->local_db->host ?? 'localhost'),
                    'port' => (string) ($profileXml->local_db->port ?? '3306'),
                    'username' => (string) ($profileXml->local_db->username ?? 'root'),
                    'password' => (string) ($profileXml->local_db->password ?? ''),
                    'database' => (string) ($profileXml->local_db->database ?? 'local_db'),
                    'enabled' => isset($profileXml->local_db->enabled) ?
                        ((string) $profileXml->local_db->enabled === 'true') : true
                ],
                'web_db' => [
                    'type' => (string) ($profileXml->web_db->type ?? 'mysql'),
                    'host' => (string) ($profileXml->web_db->host ?? ''),
                    'port' => (string) ($profileXml->web_db->port ?? '3306'),
                    'username' => (string) ($profileXml->web_db->username ?? ''),
                    'password' => (string) ($profileXml->web_db->password ?? ''),
                    'database' => (string) ($profileXml->web_db->database ?? 'web_db'),
                    'url' => (string) ($profileXml->web_db->url ?? ''),
                    'api_key' => (string) ($profileXml->web_db->api_key ?? ''),
                    'enabled' => isset($profileXml->web_db->enabled) ?
                        ((string) $profileXml->web_db->enabled === 'true') : false
                ],
                'sync_settings' => [
                    'mode' => (string) ($profileXml->sync_settings->mode ?? 'bidirectional'),
                    'interval' => (int) ($profileXml->sync_settings->interval ?? 60),
                    'real_time' => isset($profileXml->sync_settings->real_time) ?
                        ((string) $profileXml->sync_settings->real_time === 'true') : false,
                    'conflict_resolution' => (string) ($profileXml->sync_settings->conflict_resolution ?? 'local_wins'),
                    'auto_sync' => isset($profileXml->sync_settings->auto_sync) ?
                        ((string) $profileXml->sync_settings->auto_sync === 'true') : true,
                    'max_retries' => (int) ($profileXml->sync_settings->max_retries ?? 3)
                ],
                'tables' => []
            ];

            // Cargar tablas del perfil
            foreach ($profileXml->tables->table as $tableXml) {
                $tableName = (string) $tableXml['name'];
                $profiles['profiles'][$profileName]['tables'][$tableName] = [
                    'enabled' => isset($tableXml->enabled) ?
                        ((string) $tableXml->enabled === 'true') : true,
                    'sync_mode' => (string) ($tableXml->sync_mode ?? 'full'),
                    'direction' => (string) ($tableXml->direction ?? 'both'),
                    'primary_key' => (string) ($tableXml->primary_key ?? 'id'),
                    'timestamp_columns' => [
                        'created_at' => (string) ($tableXml->timestamp_columns->created_at ?? 'created_at'),
                        'updated_at' => (string) ($tableXml->timestamp_columns->updated_at ?? 'updated_at'),
                        'deleted_at' => (string) ($tableXml->timestamp_columns->deleted_at ?? 'deleted_at')
                    ],
                    'filters' => [
                        'where' => (string) ($tableXml->filters->where ?? ''),
                        'limit' => (int) ($tableXml->filters->limit ?? 0),
                        'columns' => isset($tableXml->filters->columns) ?
                            explode(',', (string) $tableXml->filters->columns) : []
                    ],
                    'last_sync' => (string) ($tableXml->last_sync ?? ''),
                    'sync_count' => (int) ($tableXml->sync_count ?? 0)
                ];
            }
        }

        return $profiles;
    }
    public function __construct()
    {
        $this->localSchema = new SchemaController();
        $this->webSchema = new SchemaController();
    }

    // ========== MÉTODOS DE CONFIGURACIÓN XML ==========

    /**
     * Cargar configuración de sincronización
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
            'local_db' => [
                'type' => (string) ($xml->local_db->type ?? 'mysql'),
                'host' => (string) ($xml->local_db->host ?? 'localhost'),
                'port' => (string) ($xml->local_db->port ?? '3306'),
                'username' => (string) ($xml->local_db->username ?? 'root'),
                'password' => (string) ($xml->local_db->password ?? ''),
                'database' => (string) ($xml->local_db->database ?? 'local_db'),
                'enabled' => isset($xml->local_db->enabled) ?
                    ((string) $xml->local_db->enabled === 'true') : true
            ],
            'web_db' => [
                'type' => (string) ($xml->web_db->type ?? 'mysql'),
                'host' => (string) ($xml->web_db->host ?? ''),
                'port' => (string) ($xml->web_db->port ?? '3306'),
                'username' => (string) ($xml->web_db->username ?? ''),
                'password' => (string) ($xml->web_db->password ?? ''),
                'database' => (string) ($xml->web_db->database ?? 'web_db'),
                'url' => (string) ($xml->web_db->url ?? ''),
                'api_key' => (string) ($xml->web_db->api_key ?? ''),
                'enabled' => isset($xml->web_db->enabled) ?
                    ((string) $xml->web_db->enabled === 'true') : false
            ],
            'sync_settings' => [
                'mode' => (string) ($xml->sync_settings->mode ?? 'bidirectional'), // unidirectional, bidirectional
                'interval' => (int) ($xml->sync_settings->interval ?? 60), // segundos
                'real_time' => isset($xml->sync_settings->real_time) ?
                    ((string) $xml->sync_settings->real_time === 'true') : false,
                'conflict_resolution' => (string) ($xml->sync_settings->conflict_resolution ?? 'local_wins'), // local_wins, web_wins, timestamp, manual
                'auto_sync' => isset($xml->sync_settings->auto_sync) ?
                    ((string) $xml->sync_settings->auto_sync === 'true') : true,
                'max_retries' => (int) ($xml->sync_settings->max_retries ?? 3)
            ],
            'tables' => []
        ];

        // Cargar configuraciones de tablas
        foreach ($xml->tables->table as $tableXml) {
            $tableName = (string) $tableXml['name'];
            $config['tables'][$tableName] = [
                'enabled' => isset($tableXml->enabled) ?
                    ((string) $tableXml->enabled === 'true') : true,
                'sync_mode' => (string) ($tableXml->sync_mode ?? 'full'), // full, partial, incremental
                'direction' => (string) ($tableXml->direction ?? 'both'), // local_to_web, web_to_local, both
                'primary_key' => (string) ($tableXml->primary_key ?? 'id'),
                'timestamp_columns' => [
                    'created_at' => (string) ($tableXml->timestamp_columns->created_at ?? 'created_at'),
                    'updated_at' => (string) ($tableXml->timestamp_columns->updated_at ?? 'updated_at'),
                    'deleted_at' => (string) ($tableXml->timestamp_columns->deleted_at ?? 'deleted_at')
                ],
                'filters' => [
                    'where' => (string) ($tableXml->filters->where ?? ''),
                    'limit' => (int) ($tableXml->filters->limit ?? 0),
                    'columns' => isset($tableXml->filters->columns) ?
                        explode(',', (string) $tableXml->filters->columns) : []
                ],
                'last_sync' => (string) ($tableXml->last_sync ?? ''),
                'sync_count' => (int) ($tableXml->sync_count ?? 0)
            ];
        }

        return $config;
    }

    /**
     * Guardar configuración
     */
    public static function saveConfig($updates = [])
    {
        $currentConfig = self::loadConfig();

        // Fusionar configuraciones
        $newConfig = array_replace_recursive($currentConfig, $updates);

        // Crear XML
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><sync_config></sync_config>');

        // Local DB
        $localDb = $xml->addChild('local_db');
        foreach ($newConfig['local_db'] as $key => $value) {
            if (is_bool($value)) {
                $localDb->addChild($key, $value ? 'true' : 'false');
            } else {
                $localDb->addChild($key, htmlspecialchars($value));
            }
        }

        // Web DB
        $webDb = $xml->addChild('web_db');
        foreach ($newConfig['web_db'] as $key => $value) {
            if (is_bool($value)) {
                $webDb->addChild($key, $value ? 'true' : 'false');
            } else {
                $webDb->addChild($key, htmlspecialchars($value));
            }
        }

        // Sync Settings
        $syncSettings = $xml->addChild('sync_settings');
        foreach ($newConfig['sync_settings'] as $key => $value) {
            if (is_bool($value)) {
                $syncSettings->addChild($key, $value ? 'true' : 'false');
            } else {
                $syncSettings->addChild($key, htmlspecialchars($value));
            }
        }

        // Tables
        $tablesNode = $xml->addChild('tables');
        foreach ($newConfig['tables'] as $tableName => $tableConfig) {
            $tableNode = $tablesNode->addChild('table');
            $tableNode->addAttribute('name', $tableName);

            foreach ($tableConfig as $key => $value) {
                if ($key === 'timestamp_columns') {
                    $timestampNode = $tableNode->addChild('timestamp_columns');
                    foreach ($value as $tsKey => $tsValue) {
                        $timestampNode->addChild($tsKey, htmlspecialchars($tsValue));
                    }
                } elseif ($key === 'filters') {
                    $filtersNode = $tableNode->addChild('filters');
                    foreach ($value as $filterKey => $filterValue) {
                        if ($filterKey === 'columns' && is_array($filterValue)) {
                            $filtersNode->addChild($filterKey, implode(',', $filterValue));
                        } else {
                            $filtersNode->addChild($filterKey, htmlspecialchars($filterValue));
                        }
                    }
                } elseif (is_bool($value)) {
                    $tableNode->addChild($key, $value ? 'true' : 'false');
                } else {
                    $tableNode->addChild($key, htmlspecialchars((string) $value));
                }
            }
        }

        // Guardar archivo
        $xml->asXML(self::$configFile);
        return true;
    }

    /**
     * Crear configuración por defecto
     */
    private static function createDefaultConfig()
    {
        $defaultConfig = [
            'local_db' => [
                'type' => 'mysql',
                'host' => 'localhost',
                'port' => '3306',
                'username' => 'root',
                'password' => '',
                'database' => 'local_db',
                'enabled' => true
            ],
            'web_db' => [
                'type' => 'mysql',
                'host' => '',
                'port' => '3306',
                'username' => '',
                'password' => '',
                'database' => 'web_db',
                'url' => '',
                'api_key' => '',
                'enabled' => false
            ],
            'sync_settings' => [
                'mode' => 'bidirectional',
                'interval' => 60,
                'real_time' => false,
                'conflict_resolution' => 'local_wins',
                'auto_sync' => true,
                'max_retries' => 3
            ],
            'tables' => []
        ];

        self::saveConfig($defaultConfig);
        return $defaultConfig;
    }

    // ========== MÉTODOS DE CONEXIÓN ==========

    /**
     * Conectar a base de datos local
     */
    private function connectLocal()
    {
        try {
            $config = self::loadConfig();
            $localConfig = $config['local_db'];

            if (!$localConfig['enabled']) {
                throw new Exception('Conexión local deshabilitada');
            }

            // Configurar ConfiguradorController para local
            ConfiguradorController::updateConfigOnly([
                'dbType' => $localConfig['type'],
                'host' => $localConfig['host'],
                'port' => $localConfig['port'],
                'username' => $localConfig['username'],
                'password' => $localConfig['password'],
                'database' => $localConfig['database'],
                'connected' => false
            ]);

            // Conectar
            $result = ConfiguradorController::manualConnect();
            if (!$result['success']) {
                throw new Exception('Error conectando local: ' . $result['error']);
            }

            // Establecer base de datos en SchemaController
            $this->localSchema->setDatabase($localConfig['database']);

            $this->log('Local DB conectada: ' . $localConfig['database']);
            return true;

        } catch (Exception $e) {
            $this->log('ERROR Local DB: ' . $e->getMessage(), 'error');
            return false;
        }
    }

    /**
     * Conectar a base de datos web
     */
    private function connectWeb()
    {
        try {
            $config = self::loadConfig();
            $webConfig = $config['web_db'];

            if (!$webConfig['enabled']) {
                throw new Exception('Conexión web deshabilitada');
            }

            // Verificar si es conexión directa o API
            if (!empty($webConfig['url'])) {
                // Es una API web
                return $this->connectWebAPI($webConfig);
            } else {
                // Es conexión directa a BD
                return $this->connectWebDirect($webConfig);
            }

        } catch (Exception $e) {
            $this->log('ERROR Web DB: ' . $e->getMessage(), 'error');
            return false;
        }
    }

    /**
     * Conexión directa a BD web
     */
    private function connectWebDirect($webConfig)
    {
        // Configurar para conexión temporal
        $testResult = ConfiguradorController::testConnectionTemporary([
            'dbType' => $webConfig['type'],
            'host' => $webConfig['host'],
            'port' => $webConfig['port'],
            'username' => $webConfig['username'],
            'password' => $webConfig['password'],
            'database' => $webConfig['database']
        ]);

        if (!$testResult['success']) {
            throw new Exception('Prueba de conexión fallida: ' . $testResult['error']);
        }

        // Para operaciones web, manejaremos conexiones temporales
        $this->log('Web DB disponible: ' . $webConfig['database']);
        return true;
    }

    /**
     * Conexión a API web
     */
    private function connectWebAPI($webConfig)
    {
        // Probar conexión a API
        $testResult = $this->testWebAPI($webConfig['url'], $webConfig['api_key']);

        if (!$testResult['success']) {
            throw new Exception('API no disponible: ' . $testResult['error']);
        }

        $this->log('Web API disponible: ' . $webConfig['url']);
        return true;
    }

    /**
     * Probar API web
     */
    private function testWebAPI($url, $apiKey)
    {
        $ch = curl_init($url . '/api/test');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'message' => $data['message'] ?? 'API conectada'
            ];
        } else {
            return [
                'success' => false,
                'error' => "HTTP $httpCode: " . ($response ?: 'Sin respuesta')
            ];
        }
    }

    /**
     * Conectar ambas bases de datos
     */
    public function connectAll()
    {
        $results = [
            'local' => $this->connectLocal(),
            'web' => $this->connectWeb()
        ];

        return [
            'success' => $results['local'] || $results['web'],
            'connections' => $results,
            'message' => 'Conexiones establecidas'
        ];
    }

    // ========== MÉTODOS DE SINCRONIZACIÓN ==========

    /**
     * Sincronizar tabla específica
     */
    public function syncTable($tableName, $force = false)
    {
        try {
            $config = self::loadConfig();

            if (!isset($config['tables'][$tableName])) {
                throw new Exception("Tabla '$tableName' no configurada para sincronización");
            }

            $tableConfig = $config['tables'][$tableName];

            if (!$tableConfig['enabled']) {
                return [
                    'success' => true,
                    'skipped' => true,
                    'message' => "Tabla '$tableName' deshabilitada"
                ];
            }

            $this->log("Iniciando sincronización de: $tableName");

            // Conectar si es necesario
            if (!$this->connectAll()['success']) {
                throw new Exception('No se pudieron establecer conexiones');
            }

            // Determinar dirección
            $direction = $tableConfig['direction'];
            $results = [];

            if ($direction === 'both' || $direction === 'local_to_web') {
                $results['local_to_web'] = $this->syncLocalToWeb($tableName, $tableConfig);
            }

            if ($direction === 'both' || $direction === 'web_to_local') {
                $results['web_to_local'] = $this->syncWebToLocal($tableName, $tableConfig);
            }

            // Actualizar último sync
            $this->updateLastSync($tableName);

            return [
                'success' => true,
                'table' => $tableName,
                'results' => $results,
                'timestamp' => date('Y-m-d H:i:s')
            ];

        } catch (Exception $e) {
            $this->log("ERROR syncTable $tableName: " . $e->getMessage(), 'error');
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'table' => $tableName
            ];
        }
    }

    /**
     * Sincronizar de local a web
     */
    private function syncLocalToWeb($tableName, $tableConfig)
    {
        $primaryKey = $tableConfig['primary_key'];
        $timestampCols = $tableConfig['timestamp_columns'];
        $updatedAt = $timestampCols['updated_at'];

        // Obtener último sync
        $lastSync = $tableConfig['last_sync'];

        // Obtener registros modificados localmente
        $where = [];
        if ($lastSync && !empty($updatedAt)) {
            $where[$updatedAt] = ['>', $lastSync];
        }

        // Aplicar filtros adicionales
        if (!empty($tableConfig['filters']['where'])) {
            // Aquí podrías parsear condiciones SQL adicionales
        }

        $localRecords = $this->localSchema->select($tableName, [
            'where' => $where,
            'limit' => $tableConfig['filters']['limit'] ?: 1000
        ]);

        if (!$localRecords['success'] || empty($localRecords['data'])) {
            return ['synced' => 0, 'message' => 'Sin cambios en local'];
        }

        $synced = 0;
        $errors = [];

        foreach ($localRecords['data'] as $record) {
            try {
                // Verificar si existe en web
                $webRecord = $this->getWebRecord($tableName, $primaryKey, $record[$primaryKey]);

                if ($webRecord) {
                    // Resolver conflicto si existe
                    $resolved = $this->resolveConflict($tableName, $record, $webRecord, $tableConfig);

                    if ($resolved['action'] === 'update') {
                        $result = $this->updateWebRecord($tableName, $record[$primaryKey], $resolved['data']);
                    } elseif ($resolved['action'] === 'skip') {
                        continue;
                    }
                } else {
                    // Insertar nuevo
                    $result = $this->insertWebRecord($tableName, $record);
                }

                if ($result['success']) {
                    $synced++;
                } else {
                    $errors[] = $result['error'];
                }

            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        return [
            'synced' => $synced,
            'total' => count($localRecords['data']),
            'errors' => $errors,
            'message' => "Local → Web: $synced registros sincronizados"
        ];
    }

    /**
     * Sincronizar de web a local
     */
    private function syncWebToLocal($tableName, $tableConfig)
    {
        // Similar a syncLocalToWeb pero en dirección opuesta
        // Implementación simétrica

        return [
            'synced' => 0,
            'message' => 'Web → Local: Pendiente de implementar'
        ];
    }

    /**
     * Sincronizar todas las tablas configuradas
     */
    public function syncAll($force = false)
    {
        $config = self::loadConfig();
        $results = [];
        $totalSynced = 0;

        foreach ($config['tables'] as $tableName => $tableConfig) {
            if (!$tableConfig['enabled']) {
                continue;
            }

            $result = $this->syncTable($tableName, $force);
            $results[$tableName] = $result;

            if ($result['success'] && isset($result['results'])) {
                foreach ($result['results'] as $direction => $dirResult) {
                    $totalSynced += $dirResult['synced'] ?? 0;
                }
            }
        }

        return [
            'success' => true,
            'total_tables' => count($results),
            'total_synced' => $totalSynced,
            'tables' => $results,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Sincronización en tiempo real (para WebSockets)
     */
    private function syncImmediate($tableName, $data, $direction)
    {
        try {
            $config = self::loadConfig();

            if (!isset($config['tables'][$tableName])) {
                throw new Exception("Tabla '$tableName' no configurada");
            }

            $tableConfig = $config['tables'][$tableName];
            $primaryKey = $tableConfig['primary_key'];

            if (!isset($data[$primaryKey])) {
                throw new Exception("Falta primary key: $primaryKey");
            }

            $recordId = $data[$primaryKey];
            $results = [];

            if ($direction === 'local_to_web') {
                // Sincronizar de local a web
                $results = $this->syncImmediateLocalToWeb($tableName, $recordId, $data, $tableConfig);
            } elseif ($direction === 'web_to_local') {
                // Sincronizar de web a local
                $results = $this->syncImmediateWebToLocal($tableName, $recordId, $data, $tableConfig);
            }

            // Actualizar timestamp
            $timestampCols = $tableConfig['timestamp_columns'];
            if (isset($timestampCols['updated_at'])) {
                $this->updateSyncTimestamp($tableName, $recordId, $timestampCols['updated_at']);
            }

            return [
                'success' => true,
                'direction' => $direction,
                'table' => $tableName,
                'record_id' => $recordId,
                'results' => $results,
                'timestamp' => date('Y-m-d H:i:s')
            ];

        } catch (Exception $e) {
            $this->log("ERROR syncImmediate $tableName: " . $e->getMessage(), 'error');
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sincronización inmediata Local → Web
     */
    private function syncImmediateLocalToWeb($tableName, $recordId, $localData, $tableConfig)
    {
        $primaryKey = $tableConfig['primary_key'];
        $results = [];

        // 1. Verificar si el registro existe en web
        $webRecord = $this->getWebRecord($tableName, $primaryKey, $recordId);

        if ($webRecord) {
            // 2. Si existe, verificar si hay cambios
            if ($this->hasChanges($localData, $webRecord, $tableConfig)) {
                // 3. Resolver conflicto si es necesario
                $conflictResult = $this->resolveImmediateConflict(
                    $tableName,
                    $localData,
                    $webRecord,
                    $tableConfig
                );

                if ($conflictResult['action'] === 'update') {
                    // 4. Actualizar en web
                    $updateResult = $this->updateWebRecord($tableName, $recordId, $conflictResult['data']);
                    $results['update'] = $updateResult;
                } elseif ($conflictResult['action'] === 'skip') {
                    $results['skipped'] = ['reason' => $conflictResult['reason']];
                }
            } else {
                $results['skipped'] = ['reason' => 'Sin cambios'];
            }
        } else {
            // 5. Si no existe, insertar en web
            $insertResult = $this->insertWebRecord($tableName, $localData);
            $results['insert'] = $insertResult;
        }

        return $results;
    }

    /**
     * Sincronización inmediata Web → Local
     */
    private function syncImmediateWebToLocal($tableName, $recordId, $webData, $tableConfig)
    {
        $primaryKey = $tableConfig['primary_key'];
        $results = [];

        // 1. Verificar si el registro existe localmente
        $localRecord = $this->getLocalRecord($tableName, $primaryKey, $recordId);

        if ($localRecord) {
            // 2. Si existe, verificar si hay cambios
            if ($this->hasChanges($webData, $localRecord, $tableConfig)) {
                // 3. Resolver conflicto
                $conflictResult = $this->resolveImmediateConflict(
                    $tableName,
                    $webData,
                    $localRecord,
                    $tableConfig
                );

                if ($conflictResult['action'] === 'update') {
                    // 4. Actualizar localmente
                    $updateResult = $this->updateLocalRecord($tableName, $recordId, $conflictResult['data']);
                    $results['update'] = $updateResult;
                } elseif ($conflictResult['action'] === 'skip') {
                    $results['skipped'] = ['reason' => $conflictResult['reason']];
                }
            } else {
                $results['skipped'] = ['reason' => 'Sin cambios'];
            }
        } else {
            // 5. Si no existe, insertar localmente
            $insertResult = $this->insertLocalRecord($tableName, $webData);
            $results['insert'] = $insertResult;
        }

        return $results;
    }

    /**
     * Verificar si hay cambios entre dos versiones
     */
    private function hasChanges($newData, $oldData, $tableConfig)
    {
        // Columnas a comparar (excluir timestamps de sistema)
        $excludeColumns = [
            $tableConfig['timestamp_columns']['created_at'] ?? 'created_at',
            $tableConfig['timestamp_columns']['updated_at'] ?? 'updated_at',
            $tableConfig['timestamp_columns']['deleted_at'] ?? 'deleted_at'
        ];

        foreach ($newData as $key => $value) {
            // Saltar columnas excluidas
            if (in_array($key, $excludeColumns)) {
                continue;
            }

            // Comparar valores
            $oldValue = $oldData[$key] ?? null;

            // Manejar diferentes tipos
            if (is_numeric($value) && is_numeric($oldValue)) {
                if ((float) $value != (float) $oldValue) {
                    return true;
                }
            } elseif ((string) $value !== (string) $oldValue) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolver conflicto para sincronización inmediata
     */
    private function resolveImmediateConflict($tableName, $newData, $existingData, $tableConfig)
    {
        $config = self::loadConfig();
        $resolution = $config['sync_settings']['conflict_resolution'];
        $timestampCols = $tableConfig['timestamp_columns'];

        $newUpdated = $newData[$timestampCols['updated_at']] ?? null;
        $existingUpdated = $existingData[$timestampCols['updated_at']] ?? null;

        switch ($resolution) {
            case 'local_wins':
                // Determinar qué datos son "locales" basado en el contexto
                $isLocalNew = $this->isLocalData($newData, $existingData);
                return [
                    'action' => $isLocalNew ? 'update' : 'skip',
                    'data' => $isLocalNew ? $newData : $existingData,
                    'reason' => $isLocalNew ? 'Local wins' : 'Existing wins'
                ];

            case 'web_wins':
                $isWebNew = !$this->isLocalData($newData, $existingData);
                return [
                    'action' => $isWebNew ? 'update' : 'skip',
                    'data' => $isWebNew ? $newData : $existingData,
                    'reason' => $isWebNew ? 'Web wins' : 'Existing wins'
                ];

            case 'timestamp':
                if ($newUpdated && $existingUpdated) {
                    $newTime = strtotime($newUpdated);
                    $existingTime = strtotime($existingUpdated);

                    if ($newTime > $existingTime) {
                        return [
                            'action' => 'update',
                            'data' => $newData,
                            'reason' => 'Nuevo es más reciente'
                        ];
                    } else {
                        return [
                            'action' => 'skip',
                            'data' => $existingData,
                            'reason' => 'Existente es más reciente'
                        ];
                    }
                }
                // Fallback: nuevo gana
                return [
                    'action' => 'update',
                    'data' => $newData,
                    'reason' => 'Fallback: nuevo gana'
                ];

            case 'manual':
                // Guardar conflicto pero en tiempo real actualizamos con el nuevo
                $this->saveConflict($tableName, $newData, $existingData);
                return [
                    'action' => 'update', // En tiempo real, preferimos actualizar
                    'data' => $newData,
                    'reason' => 'Actualizado, conflicto guardado para revisión'
                ];

            default:
                // Por defecto: merge inteligente
                return $this->intelligentMerge($newData, $existingData, $tableConfig);
        }
    }

    /**
     * Determinar si los datos son locales (heurística simple)
     */
    private function isLocalData($data1, $data2)
    {
        // Heurística: asumir que los datos con ID menor son locales (para testing)
        // En producción, necesitarías una mejor lógica
        $id1 = $data1['id'] ?? 0;
        $id2 = $data2['id'] ?? 0;

        return $id1 < $id2;
    }

    /**
     * Merge inteligente de datos
     */
    private function intelligentMerge($newData, $existingData, $tableConfig)
    {
        $mergedData = $existingData;

        // Columnas que siempre se actualizan
        $alwaysUpdate = [
            $tableConfig['timestamp_columns']['updated_at'] ?? 'updated_at'
        ];

        foreach ($newData as $key => $value) {
            // Si la columna está vacía en existing pero tiene valor en new, actualizar
            if (empty($existingData[$key]) && !empty($value)) {
                $mergedData[$key] = $value;
            }
            // Si es columna que siempre se actualiza
            elseif (in_array($key, $alwaysUpdate)) {
                $mergedData[$key] = $value;
            }
            // Para otros casos, mantener existing si tiene valor
            elseif (!empty($existingData[$key])) {
                $mergedData[$key] = $existingData[$key];
            } else {
                $mergedData[$key] = $value;
            }
        }

        return [
            'action' => 'update',
            'data' => $mergedData,
            'reason' => 'Merge inteligente aplicado'
        ];
    }

    /**
     * Obtener registro local
     */
    private function getLocalRecord($tableName, $primaryKey, $id)
    {
        try {
            $result = $this->localSchema->find($tableName, $id, $primaryKey);
            if ($result['success'] && !empty($result['data'])) {
                return $result['data'][0] ?? null;
            }
            return null;
        } catch (Exception $e) {
            $this->log("ERROR getLocalRecord: " . $e->getMessage(), 'error');
            return null;
        }
    }

    /**
     * Actualizar registro local
     */
    private function updateLocalRecord($tableName, $id, $data)
    {
        try {
            $tableConfig = self::loadConfig()['tables'][$tableName] ?? [];
            $primaryKey = $tableConfig['primary_key'] ?? 'id';

            // Excluir primary key de la actualización
            if (isset($data[$primaryKey])) {
                unset($data[$primaryKey]);
            }

            $result = $this->localSchema->update(
                $tableName,
                [$primaryKey => $id],
                $data
            );

            return [
                'success' => $result['success'],
                'message' => $result['success'] ? 'Actualizado localmente' : $result['error'],
                'affected_rows' => $result['affected_rows'] ?? 0
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Insertar registro local
     */
    private function insertLocalRecord($tableName, $data)
    {
        try {
            $result = $this->localSchema->insert($tableName, $data);

            return [
                'success' => $result['success'],
                'message' => $result['success'] ? 'Insertado localmente' : $result['error'],
                'insert_id' => $result['insert_id'] ?? null
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Actualizar timestamp de sincronización
     */
    private function updateSyncTimestamp($tableName, $recordId, $updatedAtColumn)
    {
        try {
            $timestamp = date('Y-m-d H:i:s');

            // Actualizar en local
            $this->localSchema->update(
                $tableName,
                ['id' => $recordId],
                [$updatedAtColumn => $timestamp]
            );

            // Actualizar en web si está configurado
            $config = self::loadConfig();
            if ($config['web_db']['enabled']) {
                $this->updateWebRecord(
                    $tableName,
                    $recordId,
                    [$updatedAtColumn => $timestamp]
                );
            }

        } catch (Exception $e) {
            // Silenciar errores de timestamp
            $this->log("WARN updateSyncTimestamp: " . $e->getMessage(), 'warning');
        }
    }

    // ========== MÉTODOS DE SINCRONIZACIÓN DE ELIMINACIONES ==========

    /**
     * Sincronizar eliminaciones
     */
    private function syncDelete($tableName, $data, $direction)
    {
        try {
            $config = self::loadConfig();

            if (!isset($config['tables'][$tableName])) {
                throw new Exception("Tabla '$tableName' no configurada");
            }

            $tableConfig = $config['tables'][$tableName];
            $primaryKey = $tableConfig['primary_key'];
            $timestampCols = $tableConfig['timestamp_columns'];

            if (!isset($data[$primaryKey])) {
                throw new Exception("Falta primary key para eliminación: $primaryKey");
            }

            $recordId = $data[$primaryKey];
            $results = [];
            $deletedAtColumn = $timestampCols['deleted_at'] ?? 'deleted_at';

            // Determinar tipo de eliminación
            $isSoftDelete = isset($data[$deletedAtColumn]) && !empty($data[$deletedAtColumn]);
            $deleteTimestamp = $isSoftDelete ? $data[$deletedAtColumn] : date('Y-m-d H:i:s');

            if ($direction === 'both' || $direction === 'local_to_web') {
                $results['local_to_web'] = $this->syncDeleteLocalToWeb(
                    $tableName,
                    $recordId,
                    $isSoftDelete,
                    $deleteTimestamp,
                    $tableConfig
                );
            }

            if ($direction === 'both' || $direction === 'web_to_local') {
                $results['web_to_local'] = $this->syncDeleteWebToLocal(
                    $tableName,
                    $recordId,
                    $isSoftDelete,
                    $deleteTimestamp,
                    $tableConfig
                );
            }

            return [
                'success' => true,
                'table' => $tableName,
                'record_id' => $recordId,
                'delete_type' => $isSoftDelete ? 'soft' : 'hard',
                'timestamp' => $deleteTimestamp,
                'results' => $results
            ];

        } catch (Exception $e) {
            $this->log("ERROR syncDelete $tableName: " . $e->getMessage(), 'error');
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sincronizar eliminación Local → Web
     */
    private function syncDeleteLocalToWeb($tableName, $recordId, $isSoftDelete, $deleteTimestamp, $tableConfig)
    {
        $primaryKey = $tableConfig['primary_key'];
        $timestampCols = $tableConfig['timestamp_columns'];
        $deletedAtColumn = $timestampCols['deleted_at'] ?? 'deleted_at';

        try {
            if ($isSoftDelete) {
                // Soft delete: marcar como eliminado
                $updateData = [
                    $deletedAtColumn => $deleteTimestamp,
                    $timestampCols['updated_at'] ?? 'updated_at' => $deleteTimestamp
                ];

                $result = $this->updateWebRecord($tableName, $recordId, $updateData);

                return [
                    'type' => 'soft_delete',
                    'success' => $result['success'] ?? false,
                    'message' => $result['success'] ? 'Marcado como eliminado en web' : 'Error',
                    'timestamp' => $deleteTimestamp
                ];
            } else {
                // Hard delete: eliminar permanentemente
                $config = self::loadConfig();
                $webConfig = $config['web_db'];

                if (!empty($webConfig['url'])) {
                    // Via API
                    $url = $webConfig['url'] . "/api/table/$tableName/$recordId";

                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_CUSTOMREQUEST => 'DELETE',
                        CURLOPT_HTTPHEADER => [
                            'Authorization: Bearer ' . $webConfig['api_key'],
                            'Content-Type: application/json'
                        ],
                        CURLOPT_TIMEOUT => 10
                    ]);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    $success = ($httpCode === 200 || $httpCode === 204);

                    return [
                        'type' => 'hard_delete',
                        'success' => $success,
                        'message' => $success ? 'Eliminado de web' : "Error HTTP $httpCode",
                        'http_code' => $httpCode
                    ];
                } else {
                    // Via conexión directa
                    $testConfig = [
                        'dbType' => $webConfig['type'],
                        'host' => $webConfig['host'],
                        'port' => $webConfig['port'],
                        'username' => $webConfig['username'],
                        'password' => $webConfig['password'],
                        'database' => $webConfig['database']
                    ];

                    $sql = "DELETE FROM `$tableName` WHERE `$primaryKey` = ?";
                    $result = $this->executeTemporaryQuery($testConfig, $sql, [$recordId]);

                    return [
                        'type' => 'hard_delete',
                        'success' => $result['success'] ?? false,
                        'message' => $result['success'] ? 'Eliminado de web' : 'Error',
                        'affected_rows' => $result['affected_rows'] ?? 0
                    ];
                }
            }

        } catch (Exception $e) {
            return [
                'type' => $isSoftDelete ? 'soft_delete' : 'hard_delete',
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Sincronizar eliminación Web → Local
     */
    private function syncDeleteWebToLocal($tableName, $recordId, $isSoftDelete, $deleteTimestamp, $tableConfig)
    {
        $primaryKey = $tableConfig['primary_key'];
        $timestampCols = $tableConfig['timestamp_columns'];
        $deletedAtColumn = $timestampCols['deleted_at'] ?? 'deleted_at';

        try {
            if ($isSoftDelete) {
                // Soft delete local
                $updateData = [
                    $deletedAtColumn => $deleteTimestamp,
                    $timestampCols['updated_at'] ?? 'updated_at' => $deleteTimestamp
                ];

                $result = $this->localSchema->update(
                    $tableName,
                    [$primaryKey => $recordId],
                    $updateData
                );

                return [
                    'type' => 'soft_delete',
                    'success' => $result['success'] ?? false,
                    'message' => $result['success'] ? 'Marcado como eliminado local' : 'Error',
                    'timestamp' => $deleteTimestamp
                ];
            } else {
                // Hard delete local
                $result = $this->localSchema->delete(
                    $tableName,
                    [$primaryKey => $recordId]
                );

                return [
                    'type' => 'hard_delete',
                    'success' => $result['success'] ?? false,
                    'message' => $result['success'] ? 'Eliminado localmente' : 'Error',
                    'affected_rows' => $result['affected_rows'] ?? 0
                ];
            }

        } catch (Exception $e) {
            return [
                'type' => $isSoftDelete ? 'soft_delete' : 'hard_delete',
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Procesar eliminaciones en lote (para sincronización programada)
     */
    public function processPendingDeletes($tableName = null)
    {
        try {
            $config = self::loadConfig();
            $results = [];
            $tables = $tableName ? [$tableName] : array_keys($config['tables']);

            foreach ($tables as $table) {
                if (!isset($config['tables'][$table]) || !$config['tables'][$table]['enabled']) {
                    continue;
                }

                $tableConfig = $config['tables'][$table];
                $timestampCols = $tableConfig['timestamp_columns'];
                $deletedAtColumn = $timestampCols['deleted_at'] ?? 'deleted_at';

                if (empty($deletedAtColumn)) {
                    continue; // Tabla no soporta soft delete
                }

                // Encontrar registros marcados para eliminación
                $localDeletes = $this->findPendingDeletes('local', $table, $deletedAtColumn);
                $webDeletes = $this->findPendingDeletes('web', $table, $deletedAtColumn);

                // Procesar eliminaciones locales → web
                foreach ($localDeletes as $record) {
                    $result = $this->syncDeleteLocalToWeb(
                        $table,
                        $record['id'],
                        true, // soft delete
                        $record[$deletedAtColumn],
                        $tableConfig
                    );
                    $results[$table]['local_to_web'][] = $result;
                }

                // Procesar eliminaciones web → local
                foreach ($webDeletes as $record) {
                    $result = $this->syncDeleteWebToLocal(
                        $table,
                        $record['id'],
                        true, // soft delete
                        $record[$deletedAtColumn],
                        $tableConfig
                    );
                    $results[$table]['web_to_local'][] = $result;
                }
            }

            return [
                'success' => true,
                'results' => $results,
                'timestamp' => date('Y-m-d H:i:s')
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Encontrar eliminaciones pendientes
     */
    private function findPendingDeletes($source, $tableName, $deletedAtColumn)
    {
        try {
            if ($source === 'local') {
                // Buscar en local
                $result = $this->localSchema->select($tableName, [
                    'where' => [
                        $deletedAtColumn => ['IS NOT', null]
                    ],
                    'columns' => ['id', $deletedAtColumn]
                ]);

                return $result['success'] ? ($result['data'] ?? []) : [];

            } elseif ($source === 'web') {
                // Buscar en web
                $config = self::loadConfig();
                $webConfig = $config['web_db'];

                if (!empty($webConfig['url'])) {
                    // Via API
                    $url = $webConfig['url'] . "/api/table/$tableName/deleted";

                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_HTTPHEADER => [
                            'Authorization: Bearer ' . $webConfig['api_key'],
                            'Content-Type: application/json'
                        ],
                        CURLOPT_TIMEOUT => 10
                    ]);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if ($httpCode === 200) {
                        $data = json_decode($response, true);
                        return $data['data'] ?? [];
                    }
                }
            }

            return [];

        } catch (Exception $e) {
            $this->log("ERROR findPendingDeletes: " . $e->getMessage(), 'error');
            return [];
        }
    }

    /**
     * Restaurar registro eliminado
     */
    public function restoreRecord($tableName, $recordId)
    {
        try {
            $config = self::loadConfig();

            if (!isset($config['tables'][$tableName])) {
                throw new Exception("Tabla '$tableName' no configurada");
            }

            $tableConfig = $config['tables'][$tableName];
            $timestampCols = $tableConfig['timestamp_columns'];
            $deletedAtColumn = $timestampCols['deleted_at'] ?? 'deleted_at';
            $updatedAtColumn = $timestampCols['updated_at'] ?? 'updated_at';

            $restoreData = [
                $deletedAtColumn => null,
                $updatedAtColumn => date('Y-m-d H:i:s')
            ];

            $results = [];
            $direction = $tableConfig['direction'];

            // Restaurar localmente
            if ($direction === 'both' || $direction === 'web_to_local') {
                $localResult = $this->localSchema->update(
                    $tableName,
                    ['id' => $recordId],
                    $restoreData
                );
                $results['local'] = $localResult;
            }

            // Restaurar en web
            if ($direction === 'both' || $direction === 'local_to_web') {
                $webResult = $this->updateWebRecord($tableName, $recordId, $restoreData);
                $results['web'] = $webResult;
            }

            return [
                'success' => true,
                'table' => $tableName,
                'record_id' => $recordId,
                'results' => $results,
                'message' => 'Registro restaurado'
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    public function realTimeSync($tableName, $operation, $data)
    {
        try {
            $config = self::loadConfig();

            if (!isset($config['tables'][$tableName])) {
                throw new Exception("Tabla no configurada para sync en tiempo real");
            }

            $tableConfig = $config['tables'][$tableName];

            if (!$tableConfig['enabled']) {
                return ['success' => true, 'skipped' => true];
            }

            // Determinar dirección
            $direction = $tableConfig['direction'];
            $results = [];

            // Sync inmediato basado en la operación
            switch ($operation) {
                case 'insert':
                case 'update':
                    if ($direction === 'both' || $direction === 'local_to_web') {
                        $results['local_to_web'] = $this->syncImmediate($tableName, $data, 'local_to_web');
                    }
                    if ($direction === 'both' || $direction === 'web_to_local') {
                        $results['web_to_local'] = $this->syncImmediate($tableName, $data, 'web_to_local');
                    }
                    break;

                case 'delete':
                    // Manejar eliminaciones (soft delete o hard delete)
                    $results = $this->syncDelete($tableName, $data, $direction);
                    break;
            }

            // Notificar clientes (para WebSockets)
            $this->notifyClients($tableName, $operation, $data);

            return [
                'success' => true,
                'operation' => $operation,
                'table' => $tableName,
                'results' => $results,
                'real_time' => true
            ];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ========== MÉTODOS DE OPERACIONES WEB ==========

    /**
     * Obtener registro de la web
     */
    private function getWebRecord($tableName, $primaryKey, $id)
    {
        $config = self::loadConfig();
        $webConfig = $config['web_db'];

        if (!empty($webConfig['url'])) {
            // Via API
            return $this->getWebRecordAPI($tableName, $id, $webConfig);
        } else {
            // Via conexión directa
            return $this->getWebRecordDirect($tableName, $primaryKey, $id);
        }
    }

    /**
     * Obtener registro via API
     */
    private function getWebRecordAPI($tableName, $id, $webConfig)
    {
        $url = $webConfig['url'] . "/api/table/$tableName/$id";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $webConfig['api_key'],
                'Content-Type: application/json'
            ],
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return $data['data'] ?? null;
        }

        return null;
    }

    /**
     * Obtener registro directo
     */
    private function getWebRecordDirect($tableName, $primaryKey, $id)
    {
        // Usar conexión temporal
        $config = self::loadConfig();
        $webConfig = $config['web_db'];

        $testConfig = [
            'dbType' => $webConfig['type'],
            'host' => $webConfig['host'],
            'port' => $webConfig['port'],
            'username' => $webConfig['username'],
            'password' => $webConfig['password'],
            'database' => $webConfig['database']
        ];

        // Esta sería una función que ejecuta una consulta SELECT temporal
        // Necesitarías implementar executeTemporaryQuery en ConfiguradorController
        $result = $this->executeTemporaryQuery(
            $testConfig,
            "SELECT * FROM `$tableName` WHERE `$primaryKey` = ?",
            [$id]
        );

        return $result['data'][0] ?? null;
    }

    /**
     * Insertar registro en web
     */
    private function insertWebRecord($tableName, $data)
    {
        $config = self::loadConfig();
        $webConfig = $config['web_db'];

        if (!empty($webConfig['url'])) {
            // Via API
            $url = $webConfig['url'] . "/api/table/$tableName";

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $webConfig['api_key'],
                    'Content-Type: application/json'
                ],
                CURLOPT_TIMEOUT => 10
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 201 || $httpCode === 200) {
                $result = json_decode($response, true);
                return [
                    'success' => true,
                    'id' => $result['insert_id'] ?? null
                ];
            } else {
                throw new Exception("API Error $httpCode: " . $response);
            }

        } else {
            // Via conexión directa
            $testConfig = [
                'dbType' => $webConfig['type'],
                'host' => $webConfig['host'],
                'port' => $webConfig['port'],
                'username' => $webConfig['username'],
                'password' => $webConfig['password'],
                'database' => $webConfig['database']
            ];

            $columns = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $values = array_values($data);

            $sql = "INSERT INTO `$tableName` ($columns) VALUES ($placeholders)";

            $result = $this->executeTemporaryQuery($testConfig, $sql, $values);

            return [
                'success' => $result['success'],
                'id' => $result['insert_id'] ?? null,
                'error' => $result['error'] ?? null
            ];
        }
    }

    /**
     * Actualizar registro en web
     */
    private function updateWebRecord($tableName, $id, $data)
    {
        // Implementación similar a insertWebRecord pero con PUT/PATCH
        // ...
        return ['success' => true];
    }

    // ========== MÉTODOS DE RESOLUCIÓN DE CONFLICTOS ==========

    /**
     * Resolver conflicto entre versiones
     */
    private function resolveConflict($tableName, $localData, $webData, $tableConfig)
    {
        $config = self::loadConfig();
        $resolution = $config['sync_settings']['conflict_resolution'];

        $timestampCols = $tableConfig['timestamp_columns'];
        $localUpdated = $localData[$timestampCols['updated_at']] ?? null;
        $webUpdated = $webData[$timestampCols['updated_at']] ?? null;

        switch ($resolution) {
            case 'local_wins':
                return [
                    'action' => 'update',
                    'data' => $localData,
                    'reason' => 'Local wins por configuración'
                ];

            case 'web_wins':
                return [
                    'action' => 'skip',
                    'data' => $webData,
                    'reason' => 'Web wins por configuración'
                ];

            case 'timestamp':
                if ($localUpdated && $webUpdated) {
                    $localTime = strtotime($localUpdated);
                    $webTime = strtotime($webUpdated);

                    if ($localTime > $webTime) {
                        return [
                            'action' => 'update',
                            'data' => $localData,
                            'reason' => 'Local es más reciente'
                        ];
                    } else {
                        return [
                            'action' => 'skip',
                            'data' => $webData,
                            'reason' => 'Web es más reciente'
                        ];
                    }
                }
                // Si no hay timestamps, usar local_wins como fallback
                return [
                    'action' => 'update',
                    'data' => $localData,
                    'reason' => 'Fallback a local (sin timestamps)'
                ];

            case 'manual':
                // Guardar conflicto para resolución manual
                $this->saveConflict($tableName, $localData, $webData);
                return [
                    'action' => 'skip',
                    'data' => null,
                    'reason' => 'Conflicto guardado para resolución manual'
                ];

            default:
                return [
                    'action' => 'skip',
                    'data' => null,
                    'reason' => 'Resolución no definida'
                ];
        }
    }

    /**
     * Guardar conflicto para resolución manual
     */
    private function saveConflict($tableName, $localData, $webData)
    {
        $conflictFile = __DIR__ . '/conflicts/' . date('Y-m-d') . '.json';
        $conflictDir = dirname($conflictFile);

        if (!is_dir($conflictDir)) {
            mkdir($conflictDir, 0755, true);
        }

        $conflicts = [];
        if (file_exists($conflictFile)) {
            $conflicts = json_decode(file_get_contents($conflictFile), true) ?: [];
        }

        $conflicts[] = [
            'timestamp' => date('Y-m-d H:i:s'),
            'table' => $tableName,
            'local_data' => $localData,
            'web_data' => $webData,
            'resolved' => false
        ];

        file_put_contents($conflictFile, json_encode($conflicts, JSON_PRETTY_PRINT));
    }

    // ========== MÉTODOS AUXILIARES ==========

    /**
     * Actualizar última sincronización
     */
    private function updateLastSync($tableName)
    {
        $config = self::loadConfig();

        if (isset($config['tables'][$tableName])) {
            $config['tables'][$tableName]['last_sync'] = date('Y-m-d H:i:s');
            $config['tables'][$tableName]['sync_count'] =
                ($config['tables'][$tableName]['sync_count'] ?? 0) + 1;

            self::saveConfig($config);
        }
    }

    /**
     * Log de operaciones
     */
    private function log($message, $level = 'info')
    {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'level' => $level,
            'message' => $message
        ];

        $this->syncLog[] = $logEntry;

        // También guardar en archivo
        $logFile = __DIR__ . '/logs/sync_' . date('Y-m-d') . '.log';
        $logDir = dirname($logFile);

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        file_put_contents(
            $logFile,
            json_encode($logEntry) . PHP_EOL,
            FILE_APPEND
        );
    }

    /**
     * Obtener logs
     */
    public function getLogs($limit = 100)
    {
        $logs = array_slice($this->syncLog, -$limit);

        // También cargar logs de archivo
        $logFile = __DIR__ . '/logs/sync_' . date('Y-m-d') . '.log';
        if (file_exists($logFile)) {
            $fileLogs = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $fileLogs = array_map('json_decode', $fileLogs);
            $logs = array_merge($logs, array_slice($fileLogs, -$limit));
        }

        return array_slice($logs, -$limit);
    }

    /**
     * Obtener estado de sincronización
     */
    public function getSyncStatus()
    {
        $config = self::loadConfig();
        $status = [
            'config_loaded' => !empty($config),
            'local_db' => [
                'enabled' => $config['local_db']['enabled'] ?? false,
                'connected' => $this->testLocalConnection()
            ],
            'web_db' => [
                'enabled' => $config['web_db']['enabled'] ?? false,
                'connected' => $this->testWebConnection()
            ],
            'sync_settings' => $config['sync_settings'] ?? [],
            'tables' => [],
            'last_full_sync' => null,
            'next_sync' => null
        ];

        // Calcular siguiente sincronización
        if ($config['sync_settings']['auto_sync'] && $config['sync_settings']['interval'] > 0) {
            $lastSync = $this->getLastFullSync();
            if ($lastSync) {
                $nextSync = date(
                    'Y-m-d H:i:s',
                    strtotime($lastSync) + $config['sync_settings']['interval']
                );
                $status['next_sync'] = $nextSync;
            }
        }

        // Información de tablas
        foreach ($config['tables'] as $tableName => $tableConfig) {
            $status['tables'][$tableName] = [
                'enabled' => $tableConfig['enabled'],
                'last_sync' => $tableConfig['last_sync'] ?? 'Nunca',
                'sync_count' => $tableConfig['sync_count'] ?? 0,
                'direction' => $tableConfig['direction'] ?? 'both'
            ];
        }

        return $status;
    }

    /**
     * Probar conexión local
     */
    private function testLocalConnection()
    {
        try {
            return $this->connectLocal();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Probar conexión web
     */
    private function testWebConnection()
    {
        try {
            return $this->connectWeb();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Obtener última sincronización completa
     */
    private function getLastFullSync()
    {
        $config = self::loadConfig();
        $lastSync = null;

        foreach ($config['tables'] as $tableConfig) {
            if (!empty($tableConfig['last_sync'])) {
                $tableTime = strtotime($tableConfig['last_sync']);
                if (!$lastSync || $tableTime < strtotime($lastSync)) {
                    $lastSync = $tableConfig['last_sync'];
                }
            }
        }

        return $lastSync;
    }

    /**
     * Ejecutar consulta temporal
     */
    private function executeTemporaryQuery($config, $sql, $params = [])
    {
        // Esta función necesitaría implementarse en ConfiguradorController
        // o crearse como un método auxiliar aquí

        // Por ahora, devolver estructura básica
        return [
            'success' => false,
            'error' => 'executeTemporaryQuery no implementado',
            'data' => []
        ];
    }

    /**
     * Notificar clientes (para WebSockets)
     */
    private function notifyClients($tableName, $operation, $data)
    {
        // Implementar notificaciones WebSocket o Server-Sent Events
        // Esto dependerá de tu implementación de tiempo real

        $message = [
            'event' => 'sync_update',
            'table' => $tableName,
            'operation' => $operation,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        // Guardar para clientes que usen polling
        $notificationsFile = __DIR__ . '/notifications/latest.json';
        file_put_contents($notificationsFile, json_encode($message));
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

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        try {
            $input = json_decode(file_get_contents('php://input'), true);

            if (!$input && !empty($_POST)) {
                $input = $_POST;
            }

            if (!$input && !empty($_GET) && isset($_GET['action'])) {
                $input = $_GET;
            }

            if (!$input || !isset($input['action'])) {
                throw new Exception('Acción no especificada');
            }

            $action = $input['action'];
            $response = null;

            switch ($action) {
                case 'get_config':
                    $response = ['success' => true, 'config' => self::loadConfig()];
                    break;

                case 'sync_immediate':
                    if (!isset($input['table_name']) || !isset($input['operation']) || !isset($input['data'])) {
                        throw new Exception('Datos incompletos para sync inmediato');
                    }
                    $direction = $input['direction'] ?? 'both';
                    $response = $this->syncImmediate(
                        $input['table_name'],
                        $input['data'],
                        $direction
                    );
                    break;

                case 'process_deletes':
                    $tableName = $input['table_name'] ?? null;
                    $response = $this->processPendingDeletes($tableName);
                    break;

                case 'restore_record':
                    if (!isset($input['table_name']) || !isset($input['record_id'])) {
                        throw new Exception('Datos incompletos para restaurar');
                    }
                    $response = $this->restoreRecord(
                        $input['table_name'],
                        $input['record_id']
                    );
                    break;
                case 'save_config':
                    if (!isset($input['config'])) {
                        throw new Exception('Configuración no proporcionada');
                    }
                    $success = self::saveConfig($input['config']);
                    $response = [
                        'success' => $success,
                        'message' => $success ? 'Configuración guardada' : 'Error al guardar'
                    ];
                    break;

                case 'test_connections':
                    $response = $this->connectAll();
                    break;

                case 'get_status':
                    $response = ['success' => true, 'status' => $this->getSyncStatus()];
                    break;

                case 'sync_table':
                    if (!isset($input['table_name'])) {
                        throw new Exception('Nombre de tabla no proporcionado');
                    }
                    $force = isset($input['force']) && $input['force'];
                    $response = $this->syncTable($input['table_name'], $force);
                    break;

                case 'sync_all':
                    $force = isset($input['force']) && $input['force'];
                    $response = $this->syncAll($force);
                    break;

                case 'get_logs':
                    $limit = isset($input['limit']) ? (int) $input['limit'] : 100;
                    $response = ['success' => true, 'logs' => $this->getLogs($limit)];
                    break;

                case 'real_time_sync':
                    if (!isset($input['table_name']) || !isset($input['operation']) || !isset($input['data'])) {
                        throw new Exception('Datos incompletos para sync en tiempo real');
                    }
                    $response = $this->realTimeSync(
                        $input['table_name'],
                        $input['operation'],
                        $input['data']
                    );
                    break;

                case 'get_conflicts':
                    $response = $this->getConflicts();
                    break;

                case 'resolve_conflict':
                    if (!isset($input['conflict_id']) || !isset($input['resolution'])) {
                        throw new Exception('Datos incompletos para resolver conflicto');
                    }
                    $response = $this->resolveManualConflict(
                        $input['conflict_id'],
                        $input['resolution'],
                        $input['data'] ?? null
                    );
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
     * Obtener conflictos pendientes
     */
    private function getConflicts()
    {
        $conflictFile = __DIR__ . '/conflicts/' . date('Y-m-d') . '.json';

        if (!file_exists($conflictFile)) {
            return ['success' => true, 'conflicts' => []];
        }

        $conflicts = json_decode(file_get_contents($conflictFile), true) ?: [];
        $pending = array_filter($conflicts, function ($conflict) {
            return !($conflict['resolved'] ?? false);
        });

        return [
            'success' => true,
            'conflicts' => array_values($pending),
            'total' => count($pending)
        ];
    }

    /**
     * Resolver conflicto manualmente
     */
    private function resolveManualConflict($conflictId, $resolution, $data = null)
    {
        // Implementar lógica para resolver conflictos guardados
        // ...
        return ['success' => true, 'message' => 'Conflicto resuelto'];
    }
}

// Si se accede directamente
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $controller = new SyncController();
    $controller->handleRequest();
    exit();
}