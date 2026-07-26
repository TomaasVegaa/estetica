<?php
// admin/index.php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

// Obtener todas las reservas para la tabla de vista rápida
$stmt = $pdo->query("SELECT r.*, s.nombre as servicio_nombre, p.nombre as profesional_nombre 
                     FROM reservas r 
                     JOIN servicios s ON r.servicio_id = s.id 
                     LEFT JOIN profesionales p ON r.profesional_id = p.id 
                     ORDER BY r.fecha DESC, r.hora_inicio DESC");
$reservas = $stmt->fetchAll();

// Obtener profesionales para el filtro
$stmtProf = $pdo->query("SELECT id, nombre FROM profesionales WHERE activo = 1 ORDER BY nombre");
$profesionales = $stmtProf->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | Tamy Estética</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.11/locales/es.global.min.js"></script>
    
    <style>
        #calendar { margin-bottom: 40px; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        .fc-event { cursor: pointer; }
        .filter-bar { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; background: #fff; padding: 15px 20px; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); }
        
        /* Modal Styles para FullCalendar */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 25px; border-radius: 12px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; position: relative; }
        .close-btn { position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6c757d; }
        .detail-row { margin-bottom: 10px; font-size: 0.95rem; }
        .detail-row strong { color: var(--primary-dark); }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn-group button { flex: 1; padding: 10px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; color: #fff; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>TAMY Admin</h2>
        <ul class="sidebar-nav">
            <li><a href="index.php" class="active"><i class="fa-solid fa-calendar-days"></i> Turnos & Señas</a></li>
            <li><a href="servicios.php"><i class="fa-solid fa-spa"></i> Servicios</a></li>
            <li><a href="profesionales.php"><i class="fa-solid fa-user-group"></i> Profesionales</a></li>
            <li><a href="configuracion.php"><i class="fa-solid fa-gear"></i> Configuración</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Ver Web Pública</a></li>
            <li><a href="logout.php" style="color:#ff6b6b; margin-top:30px;"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-bar">
            <h1>Agenda y Turnos</h1>
        </div>

        <!-- Filtros del Calendario -->
        <div class="filter-bar">
            <label style="font-weight: 600; color: var(--primary-dark);"><i class="fa-solid fa-filter"></i> Filtrar por Profesional:</label>
            <select id="profesionalFilter" class="form-control" style="width: auto; min-width: 200px; padding: 8px;" onchange="calendar.refetchEvents()">
                <option value="0">Todos los profesionales</option>
                <?php foreach ($profesionales as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <div style="margin-left: auto; display: flex; gap: 10px; font-size: 0.85rem;">
                <span style="display: flex; align-items: center; gap: 5px;"><div style="width: 12px; height: 12px; background: #ffc107; border-radius: 3px;"></div> Pendiente</span>
                <span style="display: flex; align-items: center; gap: 5px;"><div style="width: 12px; height: 12px; background: #28a745; border-radius: 3px;"></div> Confirmado</span>
                <span style="display: flex; align-items: center; gap: 5px;"><div style="width: 12px; height: 12px; background: #17a2b8; border-radius: 3px;"></div> Completado</span>
            </div>
        </div>

        <!-- Calendario -->
        <div id="calendar"></div>

        <div class="header-bar" style="margin-top: 40px;">
            <h2>Bandeja de Reservas (Vista de Lista)</h2>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Fecha y Hora</th>
                        <th>Cliente</th>
                        <th>Servicio</th>
                        <th>Profesional</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $r): ?>
                        <tr id="reserva-<?= $r['id'] ?>">
                            <td><strong><?= htmlspecialchars($r['codigo_reserva']) ?></strong></td>
                            <td>
                                <?= date('d/m/Y', strtotime($r['fecha'])) ?><br>
                                <small><?= date('H:i', strtotime($r['hora_inicio'])) ?> - <?= date('H:i', strtotime($r['hora_fin'])) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($r['cliente_nombre']) ?><br>
                                <small><?= htmlspecialchars($r['cliente_telefono']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($r['servicio_nombre']) ?></td>
                            <td><?= htmlspecialchars($r['profesional_nombre'] ?? 'Sin asignar') ?></td>
                            <td class="status-cell">
                                <?php
                                $badgeClass = 'badge-warning';
                                if ($r['estado'] === 'Confirmado') $badgeClass = 'badge-success';
                                if ($r['estado'] === 'Cancelado') $badgeClass = 'badge-danger';
                                if ($r['estado'] === 'Completado') $badgeClass = 'badge-info';
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $r['estado'] ?></span>
                            </td>
                            <td>
                                <?php if ($r['estado'] === 'Pendiente_Sena'): ?>
                                    <button class="btn-action btn-approve" onclick="updateStatus(<?= $r['id'] ?>, 'approve_sena')" title="Aprobar Seña"><i class="fa-solid fa-check"></i></button>
                                <?php endif; ?>
                                <?php if ($r['estado'] !== 'Cancelado' && $r['estado'] !== 'Completado'): ?>
                                    <button class="btn-action btn-cancel" onclick="updateStatus(<?= $r['id'] ?>, 'cancel')" title="Cancelar Turno"><i class="fa-solid fa-xmark"></i></button>
                                <?php endif; ?>
                                <?php if ($r['estado'] === 'Confirmado'): ?>
                                    <button class="btn-action btn-complete" style="background-color:#17a2b8; color:white;" onclick="updateStatus(<?= $r['id'] ?>, 'complete')" title="Marcar Completado"><i class="fa-solid fa-flag-checkered"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Detalles de Turno -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeEventModal()">&times;</button>
            <h3 style="color: var(--primary); margin-top: 0; margin-bottom: 20px; font-family: 'Playfair Display', serif;"><i class="fa-solid fa-ticket"></i> Detalle del Turno</h3>
            
            <div class="detail-row"><strong>Código:</strong> <span id="m_codigo"></span></div>
            <div class="detail-row"><strong>Estado:</strong> <span id="m_estado" class="badge" style="display:inline-block; margin-left:5px;"></span></div>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
            <div class="detail-row"><strong>Cliente:</strong> <span id="m_cliente"></span></div>
            <div class="detail-row"><strong>Teléfono:</strong> <span id="m_telefono"></span></div>
            <div class="detail-row"><strong>Servicio:</strong> <span id="m_servicio"></span></div>
            <div class="detail-row"><strong>Profesional:</strong> <span id="m_profesional"></span></div>
            <div class="detail-row"><strong>Fecha y Hora:</strong> <span id="m_fecha_hora"></span></div>
            <div class="detail-row"><strong>Notas:</strong> <span id="m_notas"></span></div>
            
            <div class="btn-group" id="m_actions">
                <!-- Botones inyectados vía JS según estado -->
            </div>
        </div>
    </div>

    <script>
    let calendar;

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            initialView: 'timeGridWeek',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            slotMinTime: '08:00:00',
            slotMaxTime: '21:00:00',
            allDaySlot: false,
            events: function(info, successCallback, failureCallback) {
                let profId = document.getElementById('profesionalFilter').value;
                fetch('../api/get_reservas_calendar.php?profesional_id=' + profId)
                    .then(response => response.json())
                    .then(data => {
                        if(data.error) {
                            alert("Error al cargar turnos: " + data.error);
                            failureCallback();
                        } else {
                            successCallback(data);
                        }
                    });
            },
            eventClick: function(info) {
                openEventModal(info.event);
            }
        });
        
        calendar.render();
    });

    function openEventModal(event) {
        const p = event.extendedProps;
        document.getElementById('m_codigo').textContent = p.codigo;
        
        const badge = document.getElementById('m_estado');
        badge.textContent = p.estado;
        badge.className = 'badge'; // reset
        if (p.estado === 'Confirmado') badge.classList.add('badge-success');
        else if (p.estado === 'Cancelado') badge.classList.add('badge-danger');
        else if (p.estado === 'Completado') badge.classList.add('badge-info');
        else badge.classList.add('badge-warning');

        document.getElementById('m_cliente').textContent = p.cliente;
        document.getElementById('m_telefono').textContent = p.telefono || '-';
        document.getElementById('m_servicio').textContent = p.servicio;
        document.getElementById('m_profesional').textContent = p.profesional;
        
        // Formateo simple de fecha para mostrar
        let d = event.start;
        document.getElementById('m_fecha_hora').textContent = d.toLocaleDateString() + ' ' + d.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        document.getElementById('m_notas').textContent = p.notas || 'Sin notas.';

        // Lógica de botones de acción
        const actionsDiv = document.getElementById('m_actions');
        actionsDiv.innerHTML = ''; // Clear
        
        if (p.estado === 'Pendiente_Sena') {
            actionsDiv.innerHTML += `<button style="background-color: #28a745;" onclick="updateStatus(${event.id}, 'approve_sena')"><i class="fa-solid fa-check"></i> Aprobar Seña</button>`;
        }
        if (p.estado !== 'Cancelado' && p.estado !== 'Completado') {
            actionsDiv.innerHTML += `<button style="background-color: #dc3545;" onclick="updateStatus(${event.id}, 'cancel')"><i class="fa-solid fa-xmark"></i> Cancelar</button>`;
        }
        if (p.estado === 'Confirmado') {
            actionsDiv.innerHTML += `<button style="background-color: #17a2b8;" onclick="updateStatus(${event.id}, 'complete')"><i class="fa-solid fa-flag-checkered"></i> Completado</button>`;
        }

        document.getElementById('eventModal').classList.add('active');
    }

    function closeEventModal() {
        document.getElementById('eventModal').classList.remove('active');
    }

    function updateStatus(id, action) {
        if (!confirm('¿Estás segura de realizar esta acción?')) return;
        
        fetch('../api/admin_actions.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `id=${id}&action=${action}`
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                location.reload(); // Recarga toda la página para actualizar calendario y tabla
            } else {
                alert('Error: ' + data.message);
            }
        });
    }
    </script>
</body>
</html>
