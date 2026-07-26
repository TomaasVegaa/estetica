<?php
// admin/profesionales.php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Procesar acciones (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    try {
        if ($accion === 'add' || $accion === 'edit') {
            $id = intval($_POST['id'] ?? 0);
            $nombre = $_POST['nombre'] ?? '';
            $especialidad = $_POST['especialidad'] ?? '';
            $foto_url = $_POST['foto_url'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';

            if ($accion === 'add') {
                $stmt = $pdo->prepare("INSERT INTO profesionales (nombre, especialidad, foto_url, email, telefono) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $especialidad, $foto_url, $email, $telefono]);
                $message = "Profesional agregado correctamente.";
            } else {
                $stmt = $pdo->prepare("UPDATE profesionales SET nombre=?, especialidad=?, foto_url=?, email=?, telefono=? WHERE id=?");
                $stmt->execute([$nombre, $especialidad, $foto_url, $email, $telefono, $id]);
                $message = "Profesional actualizado correctamente.";
            }
        } elseif ($accion === 'toggle') {
            $id = intval($_POST['id'] ?? 0);
            $activo = intval($_POST['activo'] ?? 1);
            $nuevo_estado = $activo ? 0 : 1;
            
            $stmt = $pdo->prepare("UPDATE profesionales SET activo = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $id]);
            $message = "Estado del profesional actualizado.";
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Obtener profesionales
$stmtProfesionales = $pdo->query("SELECT * FROM profesionales ORDER BY activo DESC, nombre ASC");
$profesionales = $stmtProfesionales->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profesionales | Tamy Estética</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #495057; }
        .form-control { width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .btn-secondary { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .btn-small { padding: 5px 10px; font-size: 0.85rem; }
        .alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 20px; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 25px; border-radius: 12px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { margin: 0; color: var(--primary); }
        .close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6c757d; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>TAMY Admin</h2>
        <ul class="sidebar-nav">
            <li><a href="index.php"><i class="fa-solid fa-calendar-days"></i> Turnos & Señas</a></li>
            <li><a href="servicios.php"><i class="fa-solid fa-spa"></i> Servicios</a></li>
            <li><a href="profesionales.php" class="active"><i class="fa-solid fa-user-group"></i> Profesionales</a></li>
            <li><a href="configuracion.php"><i class="fa-solid fa-gear"></i> Configuración</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Ver Web Pública</a></li>
            <li><a href="logout.php" style="color:#ff6b6b; margin-top:30px;"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header-bar">
            <h1>Gestión de Equipo (Profesionales)</h1>
            <button class="btn-primary" onclick="openModal('add')"><i class="fa-solid fa-user-plus"></i> Nuevo Profesional</button>
        </div>

        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Contacto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($profesionales)): ?>
                        <tr><td colspan="5" style="text-align:center;">No hay profesionales registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($profesionales as $p): ?>
                            <tr style="<?= !$p['activo'] ? 'opacity: 0.6;' : '' ?>">
                                <td>
                                    <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($p['especialidad']) ?></td>
                                <td>
                                    <small>Email: <?= htmlspecialchars($p['email']) ?></small><br>
                                    <small>Tel: <?= htmlspecialchars($p['telefono']) ?></small>
                                </td>
                                <td>
                                    <?php if ($p['activo']): ?>
                                        <span class="badge badge-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn-action btn-approve btn-small" style="background:#17a2b8;" onclick='openModal("edit", <?= json_encode($p) ?>)' title="Editar">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="accion" value="toggle">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <input type="hidden" name="activo" value="<?= $p['activo'] ?>">
                                        <button type="submit" class="btn-action <?= $p['activo'] ? 'btn-cancel' : 'btn-approve' ?> btn-small" title="<?= $p['activo'] ? 'Desactivar' : 'Reactivar' ?>">
                                            <i class="fa-solid <?= $p['activo'] ? 'fa-ban' : 'fa-check' ?>"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal ABM -->
    <div id="profModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Nuevo Profesional</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="accion" id="formAccion" value="add">
                <input type="hidden" name="id" id="formId" value="">
                
                <div class="form-group">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" id="formNombre" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Especialidad / Rol</label>
                    <input type="text" name="especialidad" id="formEspecialidad" class="form-control" placeholder="Ej: Especialista en Uñas" required>
                </div>
                
                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Teléfono (opcional)</label>
                        <input type="text" name="telefono" id="formTelefono" class="form-control">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Email (opcional)</label>
                        <input type="email" name="email" id="formEmail" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>URL de Foto de Perfil (Unsplash u otro)</label>
                    <input type="url" name="foto_url" id="formFoto" class="form-control" placeholder="https://...">
                </div>

                <div style="text-align: right; margin-top:20px;">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('profModal');
        
        function openModal(mode, data = null) {
            if (mode === 'add') {
                document.getElementById('modalTitle').textContent = 'Nuevo Profesional';
                document.getElementById('formAccion').value = 'add';
                document.getElementById('formId').value = '';
                document.getElementById('formNombre').value = '';
                document.getElementById('formEspecialidad').value = '';
                document.getElementById('formTelefono').value = '';
                document.getElementById('formEmail').value = '';
                document.getElementById('formFoto').value = '';
            } else {
                document.getElementById('modalTitle').textContent = 'Editar Profesional';
                document.getElementById('formAccion').value = 'edit';
                document.getElementById('formId').value = data.id;
                document.getElementById('formNombre').value = data.nombre;
                document.getElementById('formEspecialidad').value = data.especialidad;
                document.getElementById('formTelefono').value = data.telefono;
                document.getElementById('formEmail').value = data.email;
                document.getElementById('formFoto').value = data.foto_url;
            }
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
        }
    </script>
</body>
</html>
