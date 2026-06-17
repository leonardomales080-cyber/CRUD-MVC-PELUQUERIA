-- 1. Preparación del entorno
DROP DATABASE IF EXISTS db_peluqueria;
CREATE DATABASE db_peluqueria;
USE db_peluqueria;

-- 2. Creación de la tabla con los 6 tipos de datos requeridos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- 1. INT
    nombre VARCHAR(100) NOT NULL,               -- 2. VARCHAR
    precio DECIMAL(10,2) NOT NULL,              -- 3. DECIMAL
    fecha_adquisicion DATE NOT NULL,            -- 4. DATE
    estado TINYINT(1) DEFAULT 1,                -- 5. TINYINT
    foto VARCHAR(255) DEFAULT NULL              -- 6. Imagen (VARCHAR)
);

-- 3. Inserción de 10 registros de prueba
INSERT INTO productos (nombre, precio, fecha_adquisicion, estado, foto) VALUES 
('Champú Profesional', 15.50, '2026-01-10', 1, 'views/img/champu.jpg'),
('Tijeras de Corte', 45.00, '2026-02-15', 1, 'views/img/tijeras.jpg'),
('Secador de Pelo', 89.99, '2026-03-05', 1, 'views/img/secador.jpg'),
('Peine de Carbono', 5.25, '2026-03-20', 1, 'views/img/peine.jpg'),
('Máquina de Afeitar', 65.00, '2026-04-12', 1, 'views/img/maquina.jpg'),
('Gel Fijador Extra', 8.00, '2026-04-25', 1, 'views/img/gel.jpg'),
('Capa de Corte', 12.50, '2026-05-01', 1, 'views/img/capa.jpg'),
('Espejo de Mano', 22.00, '2026-05-10', 1, 'views/img/espejo.jpg'),
('Silla de Peluquería', 250.00, '2026-05-20', 1, 'views/img/silla.jpg'),
('Spray Desenredante', 10.75, '2026-06-01', 1, 'views/img/spray.jpg');`productos`