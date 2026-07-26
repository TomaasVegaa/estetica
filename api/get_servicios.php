<?php
// api/get_servicios.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM servicios WHERE activo = 1 ORDER BY categoria, nombre");
    $servicios = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $servicios]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
