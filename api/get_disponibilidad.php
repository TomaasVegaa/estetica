<?php
// api/get_disponibilidad.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$fecha = $_GET['fecha'] ?? date('Y-m-d');
$profesional_id = isset($_GET['profesional_id']) ? intval($_GET['profesional_id']) : null;
$servicio_id = isset($_GET['servicio_id']) ? intval($_GET['servicio_id']) : null;

if (!$servicio_id) {
    echo json_encode(['status' => 'error', 'message' => 'Servicio ID es requerido']);
    exit;
}

try {
    // Obtener duración del servicio
    $stmtS = $pdo->prepare("SELECT duracion_min FROM servicios WHERE id = ?");
    $stmtS->execute([$servicio_id]);
    $duracion = $stmtS->fetchColumn() ?: 60;

    // Horarios de apertura
    $hora_apertura = '09:00';
    $hora_cierre = '19:00';
    $bloques_posibles = [];

    $current_time = strtotime("$fecha $hora_apertura");
    $end_time = strtotime("$fecha $hora_cierre");

    while ($current_time + ($duracion * 60) <= $end_time) {
        $bloques_posibles[] = date('H:i', $current_time);
        $current_time += 30 * 60; // Intervalos de 30 mins
    }

    // Obtener reservas existentes para esa fecha y profesional
    $queryR = "SELECT hora_inicio, hora_fin FROM reservas WHERE fecha = ? AND estado != 'Cancelado'";
    $paramsR = [$fecha];
    if ($profesional_id) {
        $queryR .= " AND profesional_id = ?";
        $paramsR[] = $profesional_id;
    }
    $stmtR = $pdo->prepare($queryR);
    $stmtR->execute($paramsR);
    $reservas = $stmtR->fetchAll();

    $bloques_disponibles = [];
    foreach ($bloques_posibles as $bloque) {
        $bloque_inicio = strtotime("$fecha $bloque");
        $bloque_fin = $bloque_inicio + ($duracion * 60);
        $ocupado = false;

        foreach ($reservas as $res) {
            $res_inicio = strtotime("$fecha {$res['hora_inicio']}");
            $res_fin = strtotime("$fecha {$res['hora_fin']}");
            
            // Si hay superposición
            if ($bloque_inicio < $res_fin && $bloque_fin > $res_inicio) {
                $ocupado = true;
                break;
            }
        }

        if (!$ocupado) {
            $bloques_disponibles[] = $bloque;
        }
    }

    echo json_encode(['status' => 'success', 'data' => $bloques_disponibles]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
