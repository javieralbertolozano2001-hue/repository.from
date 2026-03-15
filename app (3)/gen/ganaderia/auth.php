<?php
session_start();
ob_start();
error_reporting(0);
require_once '../../app/SchemaController.php'; // Ajusta la ruta a tu proyecto
$db = new SchemaController();
$db->setDatabase('ganaderia');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) $input = $_REQUEST;
$action = $input['action'] ?? '';

if ($action) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $res = ['success' => false, 'error' => 'Acción no válida'];
        
        switch ($action) {
            case 'login':
                $documento = $input['documento'] ?? '';
                $password = $input['password'] ?? '';

                if (empty($documento) || empty($password)) {
                    $res = ['success' => false, 'error' => 'Por favor, ingresa tu documento y contraseña.'];
                    break;
                }

                // Buscar al usuario por su número de documento
                $sql = "SELECT id, nombre, numero_documento, rol, passwords FROM usuarios WHERE numero_documento = '$documento' LIMIT 1";
                $usuario = $db->executeSQL($sql);

                if (isset($usuario['data']) && count($usuario['data']) > 0) {
                    $user_data = $usuario['data'][0];
                    
                    // IMPORTANTE: Aquí asumo que guardas las contraseñas en texto plano por ahora.
                    // En un sistema real, DEBES usar password_hash() y password_verify().
                    if ($password === $user_data['passwords']) {
                        // ¡Login exitoso! Guardamos en sesión
                        $_SESSION['usuario_id'] = $user_data['id'];
                        $_SESSION['usuario_nombre'] = $user_data['nombre'];
                        $_SESSION['usuario_rol'] = $user_data['rol'];
                        
                        $res = [
                            'success' => true, 
                            'mensaje' => 'Bienvenido ' . $user_data['nombre'],
                            // Redirigir según el rol
                            'redirect' => ($user_data['rol'] === 'admin') ? 'dashboard.php' : 'FormularioPublico.php'
                        ];
                    } else {
                        $res = ['success' => false, 'error' => 'Contraseña incorrecta.'];
                    }
                } else {
                    $res = ['success' => false, 'error' => 'El número de documento no existe.'];
                }
                break;
                
            case 'logout':
                session_unset();
                session_destroy();
                $res = ['success' => true, 'redirect' => 'login.php'];
                break;
        }
        ob_clean();
        echo json_encode($res);
    } catch (Exception $e) {
        ob_clean();
        echo json_encode(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
    }
    exit;
}
ob_end_clean();
?>