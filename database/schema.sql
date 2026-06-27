-- Creación de la base de datos
CREATE DATABASE IF NOT EXISTS `transfrio_h5` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `transfrio_h5`;

-- Tabla de Usuarios (Vendedores/Administradores)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `usuario` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `rol` VARCHAR(20) DEFAULT 'vendedor',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_usuario_login` (`usuario`)
) ENGINE=InnoDB;

-- Tabla de Materiales y Componentes (Catálogo para la API REST)
CREATE TABLE IF NOT EXISTS `materiales` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL UNIQUE,
  `categoria` VARCHAR(50) NOT NULL, -- 'aislamiento', 'unidad_frio', 'accesorio'
  `precio_base` DECIMAL(10,2) NOT NULL,
  `descripcion` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_categoria` (`categoria`)
) ENGINE=InnoDB;

-- Tabla de Cotizaciones de Furgones Refrigerados
CREATE TABLE IF NOT EXISTS `cotizaciones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `cliente_nombre` VARCHAR(150) NOT NULL,
  `cliente_telefono` VARCHAR(20) NOT NULL,
  `furgon_largo` DECIMAL(5,2) NOT NULL, -- metros
  `furgon_ancho` DECIMAL(5,2) NOT NULL, -- metros
  `furgon_alto` DECIMAL(5,2) NOT NULL,  -- metros
  `temperatura_requerida` VARCHAR(50) NOT NULL, -- e.g. 'Congelados (-18°C)', 'Frescos (0°C)'
  `material_aislamiento_id` INT NOT NULL,
  `unidad_frio_id` INT NOT NULL,
  `precio_estimado` DECIMAL(12,2) NOT NULL,
  `estado` VARCHAR(20) DEFAULT 'Pendiente', -- 'Pendiente', 'Aprobado', 'Rechazado'
  `usuario_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`material_aislamiento_id`) REFERENCES `materiales`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`unidad_frio_id`) REFERENCES `materiales`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE RESTRICT,
  -- Índices para optimización de consultas
  INDEX `idx_cliente_nombre` (`cliente_nombre`),
  INDEX `idx_fecha_creacion` (`created_at`),
  INDEX `idx_usuario_cotiza` (`usuario_id`)
) ENGINE=InnoDB;

-- ========================================================
-- INSERCIÓN DE DATOS DE PRUEBA E INICIALIZACIÓN
-- ========================================================

-- Insertar usuario administrador por defecto (password: 'admin123')
-- Hash de password generado con password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO `usuarios` (`usuario`, `password`, `nombre`, `rol`) VALUES
('admin', '$2y$10$kbgxbggipYmcYSF2DXnarukr2WeKCipT20wk7LEED9TbpNpv3rGQG', 'Administrador Transfrio', 'admin'),
('vendedor1', '$2y$10$kbgxbggipYmcYSF2DXnarukr2WeKCipT20wk7LEED9TbpNpv3rGQG', 'Juan Pérez', 'vendedor');

-- Insertar materiales del catálogo de furgones refrigerados (aislamientos y motores)
INSERT INTO `materiales` (`nombre`, `categoria`, `precio_base`, `descripcion`) VALUES
-- Aislamientos (precio por metro cuadrado de paneles)
('Poliuretano Inyectado Alta Densidad (3 pulgadas)', 'aislamiento', 45.00, 'Paneles de poliuretano inyectado de 3 pulgadas de espesor. Recomendado para mantener temperaturas de frescos (0°C a 5°C).'),
('Poliuretano Inyectado Alta Densidad (4 pulgadas)', 'aislamiento', 60.00, 'Paneles de poliuretano inyectado de 4 pulgadas de espesor. Especial para congelados de alto rendimiento (-18°C a -25°C).'),
('Fibra de Vidrio Reforzada con Poliéster', 'aislamiento', 35.00, 'Aislamiento estándar con revestimiento de fibra de vidrio, ideal para furgones de reparto rápido de lácteos.'),

-- Unidades de Frío (Precio unitario del equipo de refrigeración)
('Thermo King V-300 MAX (Congelados)', 'unidad_frio', 4800.00, 'Equipo de frío con compresor acoplado al motor del vehículo, refrigerante ecológico R-404a. Apto para transporte de congelados.'),
('Carrier Viento 200 (Frescos)', 'unidad_frio', 3200.00, 'Unidad de refrigeración compacta y ligera, óptima para vehículos de reparto urbano de alimentos frescos.'),
('Hwasung Thermo HT-100 (Frescos/Climatizado)', 'unidad_frio', 2900.00, 'Unidad de frío ultra delgada, ideal para furgones pequeños y furgonetas. Operación silenciosa.'),

-- Accesorios adicionales (Precios fijos)
('Cortina Hawaiana de PVC Térmico', 'accesorio', 150.00, 'Barrera térmica de bandas transparentes para reducir pérdidas de frío al abrir las puertas.'),
('Piso Acanalado de Aluminio Extruido', 'accesorio', 750.00, 'Piso reforzado de aluminio acanalado que facilita la circulación de aire frío por debajo de la carga.'),
('Divisor Térmico Móvil', 'accesorio', 400.00, 'Pared divisoria ajustable para transportar carga con temperaturas mixtas (congelado y fresco) en el mismo furgón.');

-- Insertar algunas cotizaciones iniciales para demostración
INSERT INTO `cotizaciones` (`cliente_nombre`, `cliente_telefono`, `furgon_largo`, `furgon_ancho`, `furgon_alto`, `temperatura_requerida`, `material_aislamiento_id`, `unidad_frio_id`, `precio_estimado`, `estado`, `usuario_id`) VALUES
('Distribuidora San Fernando', '987654321', 4.50, 2.20, 2.00, 'Congelados (-18°C)', 2, 1, 9850.00, 'Pendiente', 2),
('Lácteos Gloria S.A.', '912345678', 3.80, 2.00, 1.80, 'Frescos (0°C a 5°C)', 1, 2, 6200.00, 'Aprobado', 2);
