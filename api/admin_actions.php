<?php
// api/admin_actions.php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$action = $_POST['action'] ?? '';
$reserva_id = intval($_POST['id'] ?? 0);

try {
    if ($action === 'approve_sena') {
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'Confirmado' WHERE id = ?");
        $stmt->execute([$reserva_id]);
        echo json_encode(['status' => 'success']);
    } elseif ($action === 'cancel') {
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'Cancelado' WHERE id = ?");
        $stmt->execute([$reserva_id]);
        echo json_encode(['status' => 'success']);
    } elseif ($action === 'complete') {
        $stmt = $pdo->prepare("UPDATE reservas SET estado = 'Completado' WHERE id = ?");
        $stmt->execute([$reserva_id]);
        echo json_encode(['status' => 'success']);
    } else {
        throw new Exception("Acción inválida");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
