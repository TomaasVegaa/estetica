<?php
// api/get_profesionales.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT id, nombre, especialidad, foto_url FROM profesionales WHERE activo = 1 ORDER BY nombre");
    $profesionales = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $profesionales]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
