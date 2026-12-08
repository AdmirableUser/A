CREATE DATABASE IF NOT EXISTS Arias;
USE Arias;

CREATE TABLE estudiantes (
  cedula VARCHAR(10) PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL
);

CREATE TABLE eventos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  fecha DATE NOT NULL,
  costo DECIMAL(8,2) NOT NULL
);

CREATE TABLE inscripciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cedula VARCHAR(10) NOT NULL,
  evento_id INT NOT NULL,
  UNIQUE (cedula, evento_id),
  FOREIGN KEY (cedula) REFERENCES estudiantes(cedula),
  FOREIGN KEY (evento_id) REFERENCES eventos(id)
);

INSERT INTO estudiantes (cedula, nombre) VALUES
('1801', 'Andres Paredes'),
('1802', 'Valeria Cedeno'),
('1803', 'Mateo Guzman'),
('1804', 'Daniela Ruiz');

INSERT INTO eventos (nombre, fecha, costo) VALUES
('Congreso de Inteligencia Artificial', '2027-01-15', 25.00),
('Taller de Desarrollo Web', '2027-01-22', 10.00),
('Seminario de Ciberseguridad', '2027-02-05', 15.50),
('Congreso de Robotica', '2027-02-19', 30.00);
