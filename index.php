<?php
// index.php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM servicios WHERE activo = 1 ORDER BY categoria, nombre");
$servicios = $stmt->fetchAll();

$stmtConfig = $pdo->query("SELECT clave, valor FROM configuracion");
$configRaw = $stmtConfig->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamy Estética & Estudio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Tamy <span>Estética & Estudio</span></div>
        <button class="mobile-menu-btn" onclick="toggleMenu()"><i class="fa-solid fa-bars"></i></button>
        <div class="nav-links" id="navLinks">
            <a href="#inicio">Inicio</a>
            <a href="#servicios">Servicios</a>
            <a href="#redes">Redes & Galería</a>
            <a href="#ubicacion">Ubicación</a>
            <a href="admin/login.php">Admin Access</a>
            <a href="#servicios" class="btn-primary">Agendar Turno</a>
        </div>
    </nav>

    <section id="inicio" class="hero">
        <div class="container">
            <h1>Realzá tu belleza natural en Tamy Estética</h1>
            <p>Especialistas en manicura kapping, lifting de pestañas, diseño de cejas y tratamientos faciales. Elegí tu servicio y reservá tu lugar en segundos.</p>
            <div class="hero-actions">
                <a href="#servicios" class="btn-primary">Ver Servicios y Reservar</a>
            </div>
        </div>
    </section>

    <section id="servicios" class="services-section">
        <h2>Nuestros Tratamientos</h2>
        <p class="section-subtitle">Selecciona una categoría y reservá el día que mejor se adapte a tus tiempos.</p>
        
        <div class="services-grid" id="servicesGrid">
            <?php foreach($servicios as $s): ?>
                <div class="service-card">
                    <!-- Si tiene "http", es externa. Si no, asume que es local y le agrega el / -->
                    <img src="<?= strpos($s['imagen_url'], 'http') === 0 ? htmlspecialchars($s['imagen_url']) : htmlspecialchars($s['imagen_url']) ?>" alt="<?= htmlspecialchars($s['nombre']) ?>">
                    <div class="service-info">
                        <div class="service-meta">
                            <span><?= htmlspecialchars($s['categoria']) ?></span>
                            <span>⏱ <?= $s['duracion_min'] ?> min</span>
                        </div>
                        <h3><?= htmlspecialchars($s['nombre']) ?></h3>
                        <p><?= htmlspecialchars($s['descripcion']) ?></p>
                        <div class="service-footer">
                            <div class="service-price">
                                $<?= number_format($s['precio'], 0, ',', '.') ?>
                                <span>Seña de $<?= number_format($s['monto_sena'], 0, ',', '.') ?></span>
                            </div>
                            <button class="btn-primary" onclick="openReservaModal(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['nombre'])) ?>')">Reservar</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Redes Sociales Section -->
    <section id="redes" class="services-section" style="background-color: var(--bg-color); padding-bottom: 20px;">
        <h2>Seguinos en nuestras Redes</h2>
        <p class="section-subtitle">Inspirate con fotos, videos y los últimos trabajos de nuestro estudio.</p>
        
        <div class="container" style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <!-- Instagram -->
            <div class="card" style="padding: 40px 20px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <i class="fa-brands fa-instagram" style="font-size: 3rem; color: #E1306C; margin-bottom: 15px;"></i>
                <h3 style="font-family: var(--font-heading); font-size: 1.5rem; margin-bottom: 5px;">Instagram</h3>
                <p style="font-weight: 600; color: var(--primary); margin-bottom: 15px;">@tamy_estetica_estudio</p>
                <p style="color: var(--text-muted); margin-bottom: 25px; flex-grow: 1;">Reels de uñas, trabajos faciales y promociones exclusivas.</p>
                <a href="https://www.instagram.com/tamy_estetica_estudio/" target="_blank" style="padding: 10px 20px; border: 2px solid var(--primary); color: var(--primary); border-radius: 30px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='var(--primary)';">Seguir en Instagram</a>
            </div>

            <!-- TikTok -->
            <div class="card" style="padding: 40px 20px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <i class="fa-brands fa-tiktok" style="font-size: 3rem; color: #000; margin-bottom: 15px;"></i>
                <h3 style="font-family: var(--font-heading); font-size: 1.5rem; margin-bottom: 5px;">TikTok</h3>
                <p style="font-weight: 600; color: var(--primary); margin-bottom: 15px;">@tamy_estetica</p>
                <p style="color: var(--text-muted); margin-bottom: 25px; flex-grow: 1;">Videos del proceso, transformaciones de pestañas y tips de belleza.</p>
                <a href="https://www.tiktok.com/" target="_blank" style="padding: 10px 20px; border: 2px solid var(--primary); color: var(--primary); border-radius: 30px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='var(--primary)';">Seguir en TikTok</a>
            </div>

            <!-- WhatsApp -->
            <div class="card" style="padding: 40px 20px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #fff; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <i class="fa-brands fa-whatsapp" style="font-size: 3rem; color: #25D366; margin-bottom: 15px;"></i>
                <h3 style="font-family: var(--font-heading); font-size: 1.5rem; margin-bottom: 5px;">WhatsApp</h3>
                <p style="font-weight: 600; color: var(--primary); margin-bottom: 15px;">Atención al Cliente</p>
                <p style="color: var(--text-muted); margin-bottom: 25px; flex-grow: 1;">Consultas rápidas, dudas sobre turnos y asesoramiento personalizado.</p>
                <a href="https://wa.me/<?= htmlspecialchars($configRaw['telefono_whatsapp'] ?? '') ?>" target="_blank" style="padding: 10px 20px; border: 2px solid var(--primary); color: var(--primary); border-radius: 30px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='var(--primary)'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='var(--primary)';">Escribinos</a>
            </div>
        </div>
    </section>

    <!-- Ubicación Section -->
    <section id="ubicacion" class="services-section" style="background-color: var(--bg-color);">
        <h2>Dónde Encontrarnos</h2>
        <p class="section-subtitle">Te esperamos en nuestro exclusivo estudio. Reserva tu cita para disfrutar del mejor servicio.</p>
        
        <div class="container" style="max-width: 1000px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 30px; align-items: stretch;">
            <!-- Mapa -->
            <div style="flex: 1 1 400px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3560.1064506304416!2d-65.2155734!3d-26.8365611!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94225c0e2ec3a411%3A0x6a2c26210f9a2b97!2sGral.%20Julio%20A.%20Roca%20507%2C%20T4000%20San%20Miguel%20de%20Tucum%C3%A1n!5e0!3m2!1ses-419!2sar!4v1714902000000!5m2!1ses-419!2sar" 
                    width="100%" 
                    height="100%" 
                    style="border:0; min-height: 350px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Detalles de Contacto -->
            <div class="card" style="flex: 1 1 400px; padding: 40px; text-align: left; display: flex; flex-direction: column; justify-content: center;">
                <div style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 10px; color: var(--primary-dark); font-family: var(--font-heading); font-size: 1.5rem;">
                        <i class="fa-solid fa-location-dot" style="margin-right: 10px; color: var(--primary);"></i> Dirección
                    </h3>
                    <p style="font-size: 1.1rem; color: var(--text-main); font-weight: 500;">Av. Gral. Roca 507/571</p>
                    <p style="color: var(--text-muted);">San Miguel de Tucumán, Argentina.</p>
                </div>
                
                <div>
                    <h3 style="margin-bottom: 10px; color: var(--primary-dark); font-family: var(--font-heading); font-size: 1.5rem;">
                        <i class="fa-solid fa-clock" style="margin-right: 10px; color: var(--primary);"></i> Horarios de Atención
                    </h3>
                    <p style="color: var(--text-main); font-weight: 500;">Lunes a Sábados: <span style="color: var(--text-muted); font-weight: 400;">09:00 hs - 20:00 hs</span></p>
                    <p style="color: var(--text-main); font-weight: 500;">Domingos y Feriados: <span style="color: var(--text-muted); font-weight: 400;">Cerrado</span></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Reserva -->
    <div id="reservaModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('reservaModal')">&times;</button>
            
            <!-- Paso 1: Fecha y Profesional -->
            <div id="step1">
                <h2>Paso 1: ¿Cuándo quieres venir?</h2>
                <p id="reservaServicioNombre" style="font-weight:600; color:var(--primary);"></p>
                <input type="hidden" id="selectedServicio">
                
                <div class="form-group">
                    <label>Elegí tu Profesional (Opcional)</label>
                    <select id="selectProfesional" class="form-control" onchange="cargarDisponibilidad()">
                        <option value="">Cualquiera disponible</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Selecciona un Día</label>
                    <input type="date" id="selectFecha" class="form-control" min="<?= date('Y-m-d') ?>" onchange="cargarDisponibilidad()">
                </div>

                <div class="form-group">
                    <label>Horarios Disponibles</label>
                    <div id="timeSlots" class="time-slots">
                        <p style="grid-column: span 4; text-align:center; color:#999;">Selecciona una fecha primero</p>
                    </div>
                </div>
                <input type="hidden" id="selectedHora">

                <button class="btn-primary" style="width:100%; margin-top:20px;" onclick="goToStep2()">Continuar</button>
            </div>

            <!-- Paso 2: Datos del Cliente -->
            <div id="step2" style="display:none;">
                <h2>Paso 2: Tus Datos</h2>
                <div class="form-group">
                    <label>Nombre y Apellido</label>
                    <input type="text" id="clienteNombre" class="form-control">
                </div>
                <div class="form-group">
                    <label>WhatsApp</label>
                    <input type="text" id="clienteTelefono" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="clienteEmail" class="form-control">
                </div>
                <div class="form-group">
                    <label>Notas o Consultas Adicionales</label>
                    <textarea id="clienteNotas" class="form-control" rows="2"></textarea>
                </div>
                
                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button class="btn-primary" style="background:#ccc; flex:1;" onclick="goToStep1()">Atrás</button>
                    <button class="btn-primary" style="flex:2;" onclick="confirmarReserva()">Confirmar Reserva</button>
                </div>
            </div>

            <!-- Paso 3: Éxito (Con datos de pago) -->
            <div id="step3" style="display:none; text-align:center;">
                <h2>¡Turno Solicitado! 🎉</h2>
                <div class="alert alert-success">Tu código es: <strong id="codigoReserva"></strong></div>
                <p>Hemos guardado tu lugar. Para confirmar tu turno definitivamente, por favor transfiere la seña a la siguiente cuenta:</p>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px dashed var(--primary); text-align: left; margin: 15px 0;">
                    <p style="margin-bottom: 5px;"><strong>Banco:</strong> <?= htmlspecialchars($configRaw['banco_nombre'] ?? '') ?></p>
                    <p style="margin-bottom: 5px;"><strong>Titular:</strong> <?= htmlspecialchars($configRaw['banco_titular'] ?? '') ?></p>
                    <p style="margin-bottom: 5px;"><strong>CBU/CVU:</strong> <?= htmlspecialchars($configRaw['banco_cbu'] ?? '') ?></p>
                    <p style="margin-bottom: 5px;"><strong>Alias:</strong> <?= htmlspecialchars($configRaw['banco_alias'] ?? '') ?></p>
                </div>

                <p style="font-size: 0.9rem; color: var(--text-muted);">Una vez que transfieras, envíanos el comprobante por WhatsApp al <strong><?= htmlspecialchars($configRaw['telefono_whatsapp'] ?? '') ?></strong>.</p>
                
                <button class="btn-primary" style="margin-top: 20px;" onclick="location.reload()">Cerrar y Volver al Inicio</button>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
