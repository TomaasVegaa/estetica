<?php
// api/crear_reserva.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    exit;
}

try {
    $cliente_nombre = $_POST['nombre'] ?? '';
    $cliente_email = $_POST['email'] ?? '';
    $cliente_telefono = $_POST['telefono'] ?? '';
    $servicio_id = $_POST['servicio_id'] ?? null;
    $profesional_id = !empty($_POST['profesional_id']) ? $_POST['profesional_id'] : null;
    $fecha = $_POST['fecha'] ?? null;
    $hora_inicio = $_POST['hora'] ?? null;
    $notas = $_POST['notas'] ?? '';

    if (!$cliente_nombre || !$cliente_email || !$servicio_id || !$fecha || !$hora_inicio) {
        throw new Exception("Faltan datos obligatorios.");
    }

    $stmtS = $pdo->prepare("SELECT duracion_min FROM servicios WHERE id = ?");
    $stmtS->execute([$servicio_id]);
    $duracion = $stmtS->fetchColumn() ?: 60;
    
    $hora_fin = date('H:i:s', strtotime("$fecha $hora_inicio") + ($duracion * 60));
    $codigo = strtoupper(substr(uniqid(), -6));
    
    // Si no se asigna profesional, buscar uno aleatorio (simplificado)
    if (!$profesional_id) {
        $stmtP = $pdo->query("SELECT id FROM profesionales WHERE activo = 1 LIMIT 1");
        $profesional_id = $stmtP->fetchColumn();
    }

    $stmt = $pdo->prepare("INSERT INTO reservas (codigo_reserva, cliente_nombre, cliente_email, cliente_telefono, servicio_id, profesional_id, fecha, hora_inicio, hora_fin, notas, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendiente_Sena')");
    $stmt->execute([$codigo, $cliente_nombre, $cliente_email, $cliente_telefono, $servicio_id, $profesional_id, $fecha, $hora_inicio, $hora_fin, $notas]);

    echo json_encode(['status' => 'success', 'codigo' => $codigo]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
