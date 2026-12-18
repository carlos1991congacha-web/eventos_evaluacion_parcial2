CREATE DATABASE IF NOT EXISTS eventos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventos_db;

CREATE TABLE IF NOT EXISTS eventos (
  evento_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT NULL,
  fecha DATETIME NOT NULL,
  ubicacion VARCHAR(180) NOT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clientes (
  cliente_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  telefono VARCHAR(30) NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservaciones (
  reservacion_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  evento_id INT UNSIGNED NOT NULL,
  cliente_id INT UNSIGNED NOT NULL,
  fecha_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY reserva_unica (evento_id, cliente_id),
  CONSTRAINT fk_reserva_evento FOREIGN KEY (evento_id) REFERENCES eventos(evento_id) ON DELETE CASCADE,
  CONSTRAINT fk_reserva_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(cliente_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO eventos (nombre, descripcion, fecha, ubicacion) VALUES
('Conferencia de Tecnología', 'Tendencias actuales de desarrollo web.', '2027-02-20 09:00:00', 'Auditorio Central'),
('Feria de Emprendimiento', 'Encuentro para proyectos y negocios locales.', '2027-03-15 10:00:00', 'Centro de Convenciones');

INSERT INTO clientes (nombre, apellido, email, telefono) VALUES
('Ana', 'Paredes', 'ana.paredes@gmail.com', '0991234567'),
('Luis', 'Mendoza', 'luis.mendoza@gmail.com', '0987654321');
