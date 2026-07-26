<?php
// admin/servicios.php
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
            $categoria = $_POST['categoria'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            $duracion_min = intval($_POST['duracion_min'] ?? 60);
            $precio = floatval($_POST['precio'] ?? 0);
            $monto_sena = floatval($_POST['monto_sena'] ?? 0);
            $imagen_url = $_POST['imagen_url'] ?? '';

            // Manejar subida de archivo
            if (isset($_FILES['imagen_archivo']) && $_FILES['imagen_archivo']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../assets/uploads/servicios/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $ext = pathinfo($_FILES['imagen_archivo']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('srv_') . '.' . $ext;
                
                if (move_uploaded_file($_FILES['imagen_archivo']['tmp_name'], $uploadDir . $filename)) {
                    $imagen_url = 'assets/uploads/servicios/' . $filename;
                }
            }

            if ($accion === 'add') {
                $stmt = $pdo->prepare("INSERT INTO servicios (nombre, categoria, descripcion, duracion_min, precio, monto_sena, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $categoria, $descripcion, $duracion_min, $precio, $monto_sena, $imagen_url]);
                $message = "Servicio agregado correctamente.";
            } else {
                $stmt = $pdo->prepare("UPDATE servicios SET nombre=?, categoria=?, descripcion=?, duracion_min=?, precio=?, monto_sena=?, imagen_url=? WHERE id=?");
                $stmt->execute([$nombre, $categoria, $descripcion, $duracion_min, $precio, $monto_sena, $imagen_url, $id]);
                $message = "Servicio actualizado correctamente.";
            }
        } elseif ($accion === 'toggle') {
            $id = intval($_POST['id'] ?? 0);
            $activo = intval($_POST['activo'] ?? 1);
            $nuevo_estado = $activo ? 0 : 1;
            
            $stmt = $pdo->prepare("UPDATE servicios SET activo = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $id]);
            $message = "Estado del servicio actualizado.";
        }
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Obtener servicios
$stmtServicios = $pdo->query("SELECT * FROM servicios ORDER BY categoria, nombre");
$servicios = $stmtServicios->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios | Tamy Estética</title>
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
            <li><a href="servicios.php" class="active"><i class="fa-solid fa-spa"></i> Servicios</a></li>
            <li><a href="profesionales.php"><i class="fa-solid fa-user-group"></i> Profesionales</a></li>
            <li><a href="configuracion.php"><i class="fa-solid fa-gear"></i> Configuración</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Ver Web Pública</a></li>
            <li><a href="logout.php" style="color:#ff6b6b; margin-top:30px;"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header-bar">
            <h1>Gestión de Servicios</h1>
            <button class="btn-primary" onclick="openModal('add')"><i class="fa-solid fa-plus"></i> Nuevo Servicio</button>
        </div>

        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Categoría</th>
                        <th>Duración</th>
                        <th>Precio</th>
                        <th>Seña</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($servicios as $s): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($s['nombre']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($s['categoria']) ?></td>
                            <td><?= $s['duracion_min'] ?> min</td>
                            <td>$<?= number_format($s['precio'], 0, ',', '.') ?></td>
                            <td>$<?= number_format($s['monto_sena'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($s['activo']): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pausado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn-action btn-approve btn-small" style="background:#17a2b8;" onclick='openModal("edit", <?= json_encode($s) ?>)' title="Editar">
                                    <i class="fa-solid fa-pencil"></i>
                                </button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="accion" value="toggle">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <input type="hidden" name="activo" value="<?= $s['activo'] ?>">
                                    <button type="submit" class="btn-action <?= $s['activo'] ? 'btn-cancel' : 'btn-approve' ?> btn-small" title="<?= $s['activo'] ? 'Pausar' : 'Activar' ?>">
                                        <i class="fa-solid <?= $s['activo'] ? 'fa-pause' : 'fa-play' ?>"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal ABM -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Nuevo Servicio</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="accion" id="formAccion" value="add">
                <input type="hidden" name="id" id="formId" value="">
                
                <div class="form-group">
                    <label>Nombre del Servicio</label>
                    <input type="text" name="nombre" id="formNombre" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Categoría</label>
                    <input type="text" name="categoria" id="formCategoria" class="form-control" placeholder="Ej: Uñas, Faciales, Depilación" required>
                </div>
                
                <div style="display:flex; gap:15px;">
                    <div class="form-group" style="flex:1;">
                        <label>Precio Total ($)</label>
                        <input type="number" step="0.01" name="precio" id="formPrecio" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Monto de Seña ($)</label>
                        <input type="number" step="0.01" name="monto_sena" id="formSena" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Duración (minutos)</label>
                    <input type="number" name="duracion_min" id="formDuracion" class="form-control" value="60" required>
                </div>

                <div class="form-group">
                    <label>Descripción corta</label>
                    <textarea name="descripcion" id="formDescripcion" class="form-control" rows="3" required></textarea>
                </div>

                <div class="form-group" style="background: #f8f9fa; padding: 10px; border-radius: 6px; border: 1px dashed #ced4da;">
                    <label style="color: var(--primary);">📷 Subir Imagen desde la computadora</label>
                    <input type="file" name="imagen_archivo" id="formArchivo" class="form-control" accept="image/*">
                    
                    <label style="margin-top: 10px;">O ingresar URL de Imagen de Internet (si no subes archivo)</label>
                    <input type="url" name="imagen_url" id="formImagen" class="form-control" placeholder="https://...">
                </div>

                <div style="text-align: right; margin-top:20px;">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('serviceModal');
        
        function openModal(mode, data = null) {
            if (mode === 'add') {
                document.getElementById('modalTitle').textContent = 'Nuevo Servicio';
                document.getElementById('formAccion').value = 'add';
                document.getElementById('formId').value = '';
                document.getElementById('formNombre').value = '';
                document.getElementById('formCategoria').value = '';
                document.getElementById('formPrecio').value = '';
                document.getElementById('formSena').value = '';
                document.getElementById('formDuracion').value = '60';
                document.getElementById('formDescripcion').value = '';
                document.getElementById('formImagen').value = '';
                document.getElementById('formArchivo').value = '';
            } else {
                document.getElementById('modalTitle').textContent = 'Editar Servicio';
                document.getElementById('formAccion').value = 'edit';
                document.getElementById('formId').value = data.id;
                document.getElementById('formNombre').value = data.nombre;
                document.getElementById('formCategoria').value = data.categoria;
                document.getElementById('formPrecio').value = data.precio;
                document.getElementById('formSena').value = data.monto_sena;
                document.getElementById('formDuracion').value = data.duracion_min;
                document.getElementById('formDescripcion').value = data.descripcion;
                document.getElementById('formImagen').value = data.imagen_url;
                document.getElementById('formArchivo').value = '';
            }
            modal.classList.add('active');
        }

        function closeModal() {
            modal.classList.remove('active');
        }
    </script>
</body>
</html>
