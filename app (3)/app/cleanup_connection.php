<?php
// app/cleanup_connection.php
session_start();

// Limpiar sesión
unset($_SESSION['selected_database']);

// Opcional: Limpiar cookies
if (isset($_COOKIE['selected_db'])) {
    setcookie('selected_db', '', time() - 3600, '/');
}

echo json_encode(['success' => true, 'message' => 'Conexión limpiada']);
?>