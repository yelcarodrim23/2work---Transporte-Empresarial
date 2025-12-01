-- Crear base de datos
CREATE DATABASE IF NOT EXISTS 2work_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE 2work_db;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identificacion VARCHAR(20) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    primer_apellido VARCHAR(100) NOT NULL,
    segundo_apellido VARCHAR(100),
    email VARCHAR(100) UNIQUE NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    tipo_usuario ENUM('cliente', 'administrador') DEFAULT 'cliente',
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultima_conexion DATETIME NULL,
    INDEX idx_identificacion (identificacion),
    INDEX idx_email (email),
    INDEX idx_tipo (tipo_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de choferes
CREATE TABLE IF NOT EXISTS choferes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    identificacion VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    primer_apellido VARCHAR(100) NOT NULL,
    segundo_apellido VARCHAR(100),
    telefono VARCHAR(20) NOT NULL,
    licencia VARCHAR(50) NOT NULL,
    fecha_vencimiento_licencia DATE NOT NULL,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_identificacion (identificacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de buses
CREATE TABLE IF NOT EXISTS buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    capacidad INT NOT NULL,
    costo_km DECIMAL(10,2) NOT NULL,
    chofer_id INT,
    imagen VARCHAR(255),
    descripcion TEXT,
    estado ENUM('disponible', 'en_servicio', 'mantenimiento') DEFAULT 'disponible',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chofer_id) REFERENCES choferes(id) ON DELETE SET NULL,
    INDEX idx_codigo (codigo),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de características de buses
CREATE TABLE IF NOT EXISTS caracteristicas_buses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bus_id INT NOT NULL,
    caracteristica VARCHAR(100) NOT NULL,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de empresas clientes
CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    identificacion VARCHAR(50) UNIQUE NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    contacto_nombre VARCHAR(100),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_identificacion (identificacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de rutas
CREATE TABLE IF NOT EXISTS rutas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    origen VARCHAR(200) NOT NULL,
    destino VARCHAR(200) NOT NULL,
    distancia_km DECIMAL(10,2),
    duracion_estimada TIME,
    estado ENUM('activa', 'inactiva') DEFAULT 'activa',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de reservas/contratos mensuales
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    bus_id INT NOT NULL,
    empresa_id INT,
    ruta_id INT,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE,
    tipo_servicio ENUM('mensual', 'especial', 'diario') DEFAULT 'mensual',
    estado ENUM('activa', 'finalizada', 'cancelada') DEFAULT 'activa',
    costo_total DECIMAL(10,2),
    observaciones TEXT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE SET NULL,
    FOREIGN KEY (ruta_id) REFERENCES rutas(id) ON DELETE SET NULL,
    INDEX idx_usuario (usuario_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha_inicio (fecha_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de contactos (para formulario de contacto)
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    asunto VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    calificacion TINYINT DEFAULT 0,
    estado ENUM('pendiente', 'leido', 'respondido') DEFAULT 'pendiente',
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_respuesta DATETIME NULL,
    INDEX idx_email (email),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (identificacion, contrasena, nombre, primer_apellido, segundo_apellido, email, telefono, tipo_usuario) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador', 'Sistema', '2Work', 'admin@2work.com', '2222-3333', 'administrador');
-- Contraseña: password (cambiarla después)

-- Insertar algunos choferes de ejemplo
INSERT INTO choferes (identificacion, nombre, primer_apellido, segundo_apellido, telefono, licencia, fecha_vencimiento_licencia) VALUES
('101230456', 'Carlos', 'Ramírez', 'Mora', '8888-1111', 'D2-12345', '2026-12-31'),
('102340567', 'María', 'González', 'Pérez', '8888-2222', 'D2-23456', '2026-11-30'),
('103450678', 'José', 'Hernández', 'López', '8888-3333', 'D2-34567', '2027-01-15');

-- Insertar algunos buses de ejemplo
INSERT INTO buses (codigo, nombre, capacidad, costo_km, chofer_id, imagen, descripcion) VALUES
('BUS-004', 'Eco Efficient', 50, 650.00, 1, 'assets/images/bus-eco.png', 'Autobús ecológico con motor híbrido, perfecto para empresas comprometidas con el ambiente.'),
('BUS-005', 'VIP Exclusive', 25, 1500.00, 2, 'assets/images/bus-vip.png', 'Experiencia VIP con asientos tipo primera clase, bar privado y pantallas individuales.'),
('BUS-006', 'Standard Plus', 48, 600.00, 3, 'assets/images/bus-standard.png', 'Opción económica sin sacrificar calidad, ideal para rutas cortas y medianas.');

-- Insertar características de buses
INSERT INTO caracteristicas_buses (bus_id, caracteristica) VALUES
(7, 'Asientos reclinables'), (7, 'WiFi básico'), (7, 'Aire acondicionado'), (7, 'Asientos cómodos');

-- Insertar algunas empresas de ejemplo
INSERT INTO empresas (nombre, identificacion, telefono, email, direccion, contacto_nombre) VALUES
('TechCorp S.A.', '3-101-234567', '2222-4444', 'info@techcorp.com', 'San José, Escazú', 'María González'),
('GlobalSoft', '3-102-345678', '2222-5555', 'contacto@globalsoft.com', 'Heredia, Barreal', 'Carlos Rodríguez');

-- Insertar algunas rutas de ejemplo
INSERT INTO rutas (nombre, origen, destino, distancia_km, duracion_estimada) VALUES
('San José - Escazú', 'San José Centro', 'Escazú, Multiplaza', 8.5, '00:25:00'),
('San José - Heredia', 'San José Centro', 'Heredia Centro', 11.2, '00:30:00'),
('Alajuela - San José', 'Alajuela Centro', 'San José, La Sabana', 18.5, '00:40:00');