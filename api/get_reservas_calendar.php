<?php
// api/get_reservas_calendar.php
session_start();
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

$profesional_id = isset($_GET['profesional_id']) ? intval($_GET['profesional_id']) : 0;

try {
    $query = "SELECT r.*, s.nombre as servicio_nombre, p.nombre as profesional_nombre 
              FROM reservas r 
              JOIN servicios s ON r.servicio_id = s.id 
              LEFT JOIN profesionales p ON r.profesional_id = p.id";
    
    $params = [];
    if ($profesional_id > 0) {
        $query .= " WHERE r.profesional_id = ?";
        $params[] = $profesional_id;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $reservas = $stmt->fetchAll();

    $eventos = [];
    foreach ($reservas as $r) {
        // Asignar colores por estado (por defecto sugerido en el plan)
        $color = '#ffc107'; // Pendiente (Amarillo)
        if ($r['estado'] === 'Confirmado') $color = '#28a745'; // Verde
        if ($r['estado'] === 'Cancelado') $color = '#dc3545'; // Rojo
        if ($r['estado'] === 'Completado') $color = '#17a2b8'; // Azul

        $eventos[] = [
            'id' => $r['id'],
            'title' => $r['cliente_nombre'] . ' - ' . $r['servicio_nombre'],
            'start' => $r['fecha'] . 'T' . $r['hora_inicio'],
            'end' => $r['fecha'] . 'T' . $r['hora_fin'],
            'color' => $color,
            'extendedProps' => [
                'codigo' => $r['codigo_reserva'],
                'cliente' => $r['cliente_nombre'],
                'telefono' => $r['cliente_telefono'],
                'servicio' => $r['servicio_nombre'],
                'profesional' => $r['profesional_nombre'] ?? 'Sin asignar',
                'estado' => $r['estado'],
                'notas' => $r['notas']
            ]
        ];
    }

    echo json_encode($eventos);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
