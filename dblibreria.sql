CREATE DATABASE IF NOT EXISTS dblibreria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dblibreria;

CREATE TABLE IF NOT EXISTS publicadores (
  id_pub VARCHAR(20) NOT NULL PRIMARY KEY,
  nombre_pub VARCHAR(100) NOT NULL,
  ciudad VARCHAR(60) NULL,
  pais VARCHAR(60) NULL
);

CREATE TABLE IF NOT EXISTS tiendas (
  id_tienda VARCHAR(20) NOT NULL PRIMARY KEY,
  nombre_tienda VARCHAR(100) NOT NULL,
  direccion VARCHAR(150) NULL,
  ciudad VARCHAR(60) NULL,
  estado VARCHAR(40) NULL,
  codigo_postal VARCHAR(20) NULL
);

CREATE TABLE IF NOT EXISTS titulos (
  id_titulo VARCHAR(20) NOT NULL PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  tipo VARCHAR(40) NULL,
  id_pub VARCHAR(20) NULL,
  precio DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  notas VARCHAR(255) NULL,
  CONSTRAINT fk_titulos_publicadores
    FOREIGN KEY (id_pub) REFERENCES publicadores(id_pub)
    ON UPDATE CASCADE ON DELETE SET NULL
);

-- Datos de prueba iniciales
INSERT IGNORE INTO publicadores (id_pub, nombre_pub, ciudad, pais) VALUES
('PUB01', 'Editorial Alfa', 'Santo Domingo', 'República Dominicana'),
('PUB02', 'Ediciones Caribe', 'Madrid', 'España');

INSERT IGNORE INTO tiendas (id_tienda, nombre_tienda, direccion, ciudad, estado, codigo_postal) VALUES
('T001', 'BookManager Central', 'Av. Winston Churchill #45', 'Santo Domingo', 'DN', '10148'),
('T002', 'BookManager Norte', 'Av. Hermanas Mirabal #12', 'Santo Domingo', 'SDN', '11501');

INSERT IGNORE INTO titulos (id_titulo, titulo, tipo, id_pub, precio, notas) VALUES
('LIB001', 'Fundamentos de Programación', 'Tecnología', 'PUB01', 1250.00, 'Edición actualizada'),
('LIB002', 'Arquitectura de Software', 'Ingeniería', 'PUB02', 1800.00, 'Incluye casos prácticos');
