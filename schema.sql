CREATE TABLE IF NOT EXISTS configuracion (
  clave VARCHAR(50) PRIMARY KEY,
  valor TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO configuracion (clave, valor) VALUES
('banco_nombre', 'Banco Galicia'),
('banco_alias', 'tamy.estetica.alias'),
('banco_cbu', '0000003100000000000000'),
('banco_titular', 'Tamara Gómez'),
('email_notificaciones', 'contacto@tamyestetica.com'),
('telefono_whatsapp', '5493813427462');

CREATE TABLE IF NOT EXISTS profesionales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  especialidad VARCHAR(150),
  foto_url VARCHAR(255),
  email VARCHAR(100),
  telefono VARCHAR(50),
  activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO profesionales (id, nombre, especialidad, foto_url, email, telefono, activo) VALUES
(1, 'Tamara Gómez', 'Especialista Facial y Cejas', 'https://images.unsplash.com/photo-1595152772835-219674b2a8a6?auto=format&fit=crop&w=600&q=80', 'tamara@ejemplo.com', '54911111111', 1),
(2, 'Lucía Fernández', 'Manicura Kapping y Esculpidas', 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?auto=format&fit=crop&w=600&q=80', 'lucia@ejemplo.com', '54922222222', 1);

CREATE TABLE IF NOT EXISTS servicios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  descripcion TEXT,
  duracion_min INT NOT NULL DEFAULT 60,
  precio DECIMAL(10,2) NOT NULL,
  monto_sena DECIMAL(10,2) NOT NULL,
  imagen_url VARCHAR(255),
  activo TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO servicios (id, nombre, categoria, descripcion, duracion_min, precio, monto_sena, imagen_url, activo) VALUES
(1, 'Uñas Kapping Gel', 'Manicura', 'Baño de gel sobre uña natural para fortalecer y dar brillo extremo.', 90, 12000.00, 3000.00, 'https://images.unsplash.com/photo-1519014816548-bf5fe059e98b?auto=format&fit=crop&w=600&q=80', 1),
(2, 'Esmaltado Semipermanente', 'Manicura', 'Color duradero por más de 15 días, secado en cabina.', 60, 8000.00, 2000.00, 'https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=600&q=80', 1),
(3, 'Lifting de Pestañas + Tinte', 'Cejas y Pestañas', 'Arqueado natural de tus pestañas desde la raíz con nutrición.', 60, 14000.00, 4000.00, 'https://images.unsplash.com/photo-1512496015851-a1c84139977c?auto=format&fit=crop&w=600&q=80', 1),
(4, 'Laminado de Cejas + Perfilado', 'Cejas y Pestañas', 'Diseño y direccionamiento del pelo de la ceja.', 60, 13000.00, 4000.00, 'https://images.unsplash.com/photo-1588513706482-66cf53642474?auto=format&fit=crop&w=600&q=80', 1),
(5, 'Limpieza Facial Profunda', 'Faciales', 'Exfoliación, extracción de puntos negros y máscara hidratante.', 90, 18000.00, 5000.00, 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=600&q=80', 1),
(6, 'Depilación Láser Definitiva (Zona Chica)', 'Depilación', 'Sesión de depilación médica láser en zonas a elección.', 30, 10000.00, 3000.00, 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=600&q=80', 1);

CREATE TABLE IF NOT EXISTS reservas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo_reserva VARCHAR(10) UNIQUE,
  cliente_nombre VARCHAR(100) NOT NULL,
  cliente_email VARCHAR(100) NOT NULL,
  cliente_telefono VARCHAR(50),
  servicio_id INT NOT NULL,
  profesional_id INT,
  fecha DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  estado ENUM('Pendiente_Sena', 'Confirmado', 'Cancelado', 'Completado') DEFAULT 'Pendiente_Sena',
  comprobante_url VARCHAR(255),
  notas TEXT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (servicio_id) REFERENCES servicios(id),
  FOREIGN KEY (profesional_id) REFERENCES profesionales(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bloques_bloqueados (
  id INT AUTO_INCREMENT PRIMARY KEY,
  profesional_id INT,
  fecha DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fin TIME NOT NULL,
  motivo VARCHAR(255),
  FOREIGN KEY (profesional_id) REFERENCES profesionales(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
