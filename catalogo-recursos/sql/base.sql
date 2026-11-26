CREATE DATABASE IF NOT EXISTS catalogo_recursos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_recursos;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS recursos;
DROP TABLE IF EXISTS temas;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE temas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE recursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    tipo ENUM('tutorial', 'paper', 'video', 'herramienta') NOT NULL,
    tema_id INT NOT NULL,
    nivel ENUM('basico', 'intermedio', 'avanzado') NOT NULL,
    enlace VARCHAR(255) NOT NULL,
    valoracion TINYINT NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_recursos_temas FOREIGN KEY (tema_id) REFERENCES temas(id)
) ENGINE=InnoDB;

INSERT INTO usuarios (usuario, clave, nombre) VALUES
('admin', '$2y$10$DfxGRKd7rO1P2QFMeAvsQ.VF5xbomNUPE3ABM2naHIZzGciYeM9Xe', 'Administrador');

INSERT INTO temas (id, nombre) VALUES
(1, 'Desarrollo web'),
(2, 'Bases de datos'),
(3, 'Programación'),
(4, 'Control de versiones'),
(5, 'Seguridad');

INSERT INTO recursos (titulo, tipo, tema_id, nivel, enlace, valoracion) VALUES
('Manual oficial de PHP', 'tutorial', 1, 'basico', 'https://www.php.net/manual/es/', 5),
('Guía de JavaScript de MDN', 'tutorial', 3, 'basico', 'https://developer.mozilla.org/es/docs/Web/JavaScript/Guide', 5),
('Documentación de Bootstrap', 'herramienta', 1, 'basico', 'https://getbootstrap.com/docs/5.3/', 4),
('Centro de aprendizaje de jQuery', 'tutorial', 1, 'intermedio', 'https://learn.jquery.com/', 3),
('SQLBolt: ejercicios de SQL', 'tutorial', 2, 'basico', 'https://sqlbolt.com/', 5),
('Manual de referencia de MySQL', 'herramienta', 2, 'avanzado', 'https://dev.mysql.com/doc/', 4),
('A Relational Model of Data for Large Shared Data Banks', 'paper', 2, 'avanzado', 'https://dl.acm.org/doi/10.1145/362384.362685', 5),
('CS50: Introducción a las ciencias de la computación', 'video', 3, 'intermedio', 'https://cs50.harvard.edu/x/', 5),
('Libro Pro Git', 'tutorial', 4, 'intermedio', 'https://git-scm.com/book/es/v2', 5),
('GitHub Docs', 'herramienta', 4, 'basico', 'https://docs.github.com/es', 4),
('OWASP: prevención de inyección SQL', 'tutorial', 5, 'intermedio', 'https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html', 5),
('PHP The Right Way', 'tutorial', 1, 'intermedio', 'https://phptherightway.com/', 4);
