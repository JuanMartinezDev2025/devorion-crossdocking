<?php
// filepath: c:\xampp\htdocs\devorion\back-end\gestor_usuarios\get_user_session.php
session_start();

// Headers anti-cache mejorados
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');

// Limpiar cualquier output buffer
if (ob_get_level()) {
    ob_end_clean();
}

try {
    if (isset($_SESSION['id_user'])) {
        $userData = array(
            'id_user' => $_SESSION['id_user'],
            'username' => isset($_SESSION['username']) ? $_SESSION['username'] : 'Sin nombre',
            'bodega' => isset($_SESSION['bodega']) ? $_SESSION['bodega'] : 'Sin bodega',
            'permisos_acceso' => isset($_SESSION['permisos_acceso']) ? $_SESSION['permisos_acceso'] : 'Usuario',
            'division' => isset($_SESSION['division']) ? $_SESSION['division'] : '',
            'status' => 'active',
            'timestamp' => time() // Agregar timestamp único
        );
        
        echo json_encode($userData, JSON_UNESCAPED_UNICODE);
        
    } else {
        http_response_code(401);
        echo json_encode(array(
            'error' => 'Usuario no autenticado',
            'timestamp' => time()
        ), JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        'error' => 'Error interno del servidor',
        'message' => $e->getMessage(),
        'timestamp' => time()
    ), JSON_UNESCAPED_UNICODE);
}

exit;
?>