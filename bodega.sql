-- Base de datos: Bodega (Productos)
-- Ejecutar completo en phpMyAdmin ANTES de correr el proyecto.

DROP DATABASE IF EXISTS bodega;
CREATE DATABASE bodega;
USE bodega;

CREATE TABLE productos (
    id       INT NOT NULL AUTO_INCREMENT,
    nombre   VARCHAR(50) NOT NULL,
    precio   DOUBLE NOT NULL,
    cantidad INT NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO productos (nombre, precio, cantidad) VALUES
('Arroz 1kg', 1.20, 100),
('Azucar 1kg', 1.10, 80),
('Aceite 1L', 2.75, 50),
('Leche 1L', 0.95, 120);
