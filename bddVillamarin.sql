CREATE DATABASE IF NOT EXISTS bddvillamarin;
USE bddvillamarin;

CREATE TABLE profesores (
  cod_profesor INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(60) NOT NULL,
  login VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(30) NOT NULL
);

CREATE TABLE materias (
  cod_materia INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(60) NOT NULL,
  cod_profesor INT NOT NULL,
  FOREIGN KEY (cod_profesor) REFERENCES profesores(cod_profesor)
);

CREATE TABLE alumnos (
  cod_alumno INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(60) NOT NULL,
  cod_materia INT NOT NULL,
  nota1 DECIMAL(4,2) NULL,
  nota2 DECIMAL(4,2) NULL,
  FOREIGN KEY (cod_materia) REFERENCES materias(cod_materia)
);

INSERT INTO profesores (nombres, login, password) VALUES
('Marco Salazar', 'msalazar', 'abcd'),
('Paola Andrade', 'pandrade', 'abcd');

INSERT INTO materias (titulo, cod_profesor) VALUES
('Matematicas', 1),
('Fisica', 1),
('Contabilidad', 2);

INSERT INTO alumnos (nombres, cod_materia) VALUES
('Jose Guerrero', 1),
('Karla Ponce', 1),
('Luis Benitez', 1),
('Maria Zambrano', 1),
('Nicolas Ortiz', 2),
('Olga Castro', 2),
('Pedro Vargas', 2),
('Rosa Medina', 3),
('Santiago Leon', 3);
