CREATE DATABASE IF NOT EXISTS Villamarin;
USE Villamarin;

CREATE TABLE participantes (
  ci VARCHAR(10) PRIMARY KEY,
  nombres VARCHAR(60) NOT NULL
);

CREATE TABLE actividades (
  cod_actividad INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(80) NOT NULL,
  dia DATE NOT NULL,
  valor DECIMAL(8,2) NOT NULL
);

CREATE TABLE registros (
  cod_registro INT AUTO_INCREMENT PRIMARY KEY,
  ci VARCHAR(10) NOT NULL,
  cod_actividad INT NOT NULL,
  UNIQUE (ci, cod_actividad),
  FOREIGN KEY (ci) REFERENCES participantes(ci),
  FOREIGN KEY (cod_actividad) REFERENCES actividades(cod_actividad)
);

INSERT INTO participantes (ci, nombres) VALUES
('1801', 'Sofia Montalvo'),
('1802', 'Ricardo Espinoza'),
('1803', 'Lorena Bravo'),
('1804', 'Kevin Alvarado'),
('1805', 'Paula Jaramillo');

INSERT INTO actividades (titulo, dia, valor) VALUES
('Congreso de Computacion en la Nube', '2027-03-10', 40.00),
('Taller de Python para Datos', '2027-03-17', 12.00),
('Seminario de Blockchain', '2027-04-02', 18.75);
