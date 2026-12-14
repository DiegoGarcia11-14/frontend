CREATE DATABASE IF NOT EXISTS textilia_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE textilia_ai;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('operario','supervisor','planeamiento') NOT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fuentes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_documento VARCHAR(150) NOT NULL,
  referencia VARCHAR(150) DEFAULT NULL,
  fecha DATE DEFAULT NULL,
  version VARCHAR(20) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS responsables (
  id INT AUTO_INCREMENT PRIMARY KEY,
  area VARCHAR(100) NOT NULL,
  rol VARCHAR(100) NOT NULL,
  contacto VARCHAR(100) DEFAULT NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS base_conocimientos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  pregunta TEXT NOT NULL,
  respuesta TEXT NOT NULL,
  palabras_clave TEXT NOT NULL,
  sinonimos TEXT DEFAULT NULL,
  fuente_id INT NOT NULL,
  version VARCHAR(20) DEFAULT NULL,
  fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_bc_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  CONSTRAINT fk_bc_fuente FOREIGN KEY (fuente_id) REFERENCES fuentes(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(30) NOT NULL UNIQUE,
  etapa VARCHAR(100) NOT NULL,
  ubicacion VARCHAR(100) NOT NULL,
  avance TINYINT UNSIGNED NOT NULL DEFAULT 0,
  estado VARCHAR(50) NOT NULL DEFAULT 'En proceso',
  fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_avance CHECK (avance <= 100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS incidencias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo VARCHAR(100) NOT NULL,
  descripcion TEXT NOT NULL,
  palabras_clave TEXT DEFAULT NULL,
  responsable_id INT NOT NULL,
  prioridad ENUM('baja','media','alta') NOT NULL DEFAULT 'media',
  estado VARCHAR(50) NOT NULL DEFAULT 'Activo',
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_inc_responsable FOREIGN KEY (responsable_id) REFERENCES responsables(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS consultas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  pregunta TEXT NOT NULL,
  tipo VARCHAR(30) NOT NULL,
  resultado VARCHAR(30) NOT NULL,
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  conocimiento_id INT DEFAULT NULL,
  pedido_id INT DEFAULT NULL,
  respuesta_mostrada TEXT DEFAULT NULL,
  CONSTRAINT fk_con_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  CONSTRAINT fk_con_conocimiento FOREIGN KEY (conocimiento_id) REFERENCES base_conocimientos(id),
  CONSTRAINT fk_con_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS derivaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  consulta_id INT NOT NULL,
  responsable_id INT NOT NULL,
  motivo VARCHAR(255) NOT NULL,
  estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente',
  fecha_hora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_der_consulta FOREIGN KEY (consulta_id) REFERENCES consultas(id),
  CONSTRAINT fk_der_responsable FOREIGN KEY (responsable_id) REFERENCES responsables(id)
) ENGINE=InnoDB;
