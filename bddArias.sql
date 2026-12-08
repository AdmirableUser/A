CREATE DATABASE IF NOT EXISTS bddarias;
USE bddarias;

CREATE TABLE docentes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  usuario VARCHAR(30) NOT NULL UNIQUE,
  clave VARCHAR(30) NOT NULL
);

CREATE TABLE cursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  docente_id INT NOT NULL,
  FOREIGN KEY (docente_id) REFERENCES docentes(id)
);

CREATE TABLE estudiantes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  curso_id INT NOT NULL,
  parcial1 DECIMAL(4,2) NULL,
  parcial2 DECIMAL(4,2) NULL,
  FOREIGN KEY (curso_id) REFERENCES cursos(id)
);

INSERT INTO docentes (nombre, usuario, clave) VALUES
('Carlos Mendez', 'cmendez', '1234'),
('Lucia Torres', 'ltorres', '1234');

INSERT INTO cursos (nombre, docente_id) VALUES
('Programacion I', 1),
('Base de Datos', 1),
('Redes', 2);

INSERT INTO estudiantes (nombre, curso_id) VALUES
('Ana Lopez', 1),
('Bruno Diaz', 1),
('Camila Vera', 1),
('Diego Mora', 1),
('Elena Paz', 2),
('Fabian Rios', 2),
('Gabriela Cruz', 2),
('Hector Luna', 3),
('Ines Soto', 3);
