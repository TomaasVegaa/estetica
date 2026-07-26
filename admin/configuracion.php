<?php
// admin/configuracion.php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar actualización
    $banco_nombre = $_POST['banco_nombre'] ?? '';
    $banco_alias = $_POST['banco_alias'] ?? '';
    $banco_cbu = $_POST['banco_cbu'] ?? '';
    $banco_titular = $_POST['banco_titular'] ?? '';
    $email_notificaciones = $_POST['email_notificaciones'] ?? '';
    $telefono_whatsapp = $_POST['telefono_whatsapp'] ?? '';

    $stmtUpdate = $pdo->prepare("UPDATE configuracion SET valor = ? WHERE clave = ?");
    
    $pdo->beginTransaction();
    try {
        $stmtUpdate->execute([$banco_nombre, 'banco_nombre']);
        $stmtUpdate->execute([$banco_alias, 'banco_alias']);
        $stmtUpdate->execute([$banco_cbu, 'banco_cbu']);
        $stmtUpdate->execute([$banco_titular, 'banco_titular']);
        $stmtUpdate->execute([$email_notificaciones, 'email_notificaciones']);
        $stmtUpdate->execute([$telefono_whatsapp, 'telefono_whatsapp']);
        $pdo->commit();
        $message = "Configuración actualizada con éxito.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error al actualizar: " . $e->getMessage();
    }
}

// Obtener datos actuales
$stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion");
$configRaw = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración | Tamy Estética</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #495057; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .btn-primary:hover { opacity: 0.9; }
        .alert { padding: 15px; background: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>TAMY Admin</h2>
        <ul class="sidebar-nav">
            <li><a href="index.php"><i class="fa-solid fa-calendar-days"></i> Turnos & Señas</a></li>
            <li><a href="servicios.php"><i class="fa-solid fa-spa"></i> Servicios</a></li>
            <li><a href="profesionales.php"><i class="fa-solid fa-user-group"></i> Profesionales</a></li>
            <li><a href="configuracion.php" class="active"><i class="fa-solid fa-gear"></i> Configuración</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> Ver Web Pública</a></li>
            <li><a href="logout.php" style="color:#ff6b6b; margin-top:30px;"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header-bar">
            <h1>Configuración General</h1>
        </div>

        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card" style="max-width: 600px;">
            <h3>Datos Bancarios y Contacto</h3>
            <form method="POST" action="">
                
                <h4 style="margin-top: 20px; margin-bottom:10px; color: var(--primary);">Datos para Transferencias (Señas)</h4>
                <div class="form-group">
                    <label>Nombre del Banco / Billetera</label>
                    <input type="text" name="banco_nombre" class="form-control" value="<?= htmlspecialchars($configRaw['banco_nombre'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Alias</label>
                    <input type="text" name="banco_alias" class="form-control" value="<?= htmlspecialchars($configRaw['banco_alias'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>CBU / CVU</label>
                    <input type="text" name="banco_cbu" class="form-control" value="<?= htmlspecialchars($configRaw['banco_cbu'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Titular de la Cuenta</label>
                    <input type="text" name="banco_titular" class="form-control" value="<?= htmlspecialchars($configRaw['banco_titular'] ?? '') ?>" required>
                </div>

                <h4 style="margin-top: 30px; margin-bottom:10px; color: var(--primary);">Contacto</h4>
                <div class="form-group">
                    <label>WhatsApp (solo números, ej: 5493813427462)</label>
                    <input type="text" name="telefono_whatsapp" class="form-control" value="<?= htmlspecialchars($configRaw['telefono_whatsapp'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Email de Notificaciones</label>
                    <input type="email" name="email_notificaciones" class="form-control" value="<?= htmlspecialchars($configRaw['email_notificaciones'] ?? '') ?>" required>
                </div>

                <div style="margin-top: 25px;">
                    <button type="submit" class="btn-primary"><i class="fa-solid fa-save"></i> Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
