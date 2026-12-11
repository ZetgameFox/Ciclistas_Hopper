/* creacion de la base de datos */
DROP DATABASE IF EXISTS ciclistas;
CREATE DATABASE IF NOT EXISTS ciclistas
  CHARACTER SET utf8
  COLLATE utf8_spanish_ci;

/* codificacion en transmision castellano */
SET NAMES 'utf8';

/* SELECCIONAMOS LA BASE DE DATOS */
USE ciclistas;

/* CREAR TABLA EQUIPO */
CREATE TABLE IF NOT EXISTS equipo (
  -- CREAMOS LOS CAMPOS
  nomequipo varchar(25) NOT NULL,
  director varchar(30) DEFAULT NULL,
  -- COLOCAMOS RESTRICCIONES, CLAVES Y CHECKS
  PRIMARY KEY (nomequipo)
)
  -- OPCIONES DE LA TABLA
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;

/* crear tabla maillot */
CREATE TABLE IF NOT EXISTS maillot (
-- CREAR CAMPOS
  código varchar(3) NOT NULL,
  tipo varchar(30) NOT NULL,
  color varchar(20) NOT NULL,
  premio int(10) NOT NULL,
  -- RESTRICCIONES
  PRIMARY KEY (código)
)
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;

/* CREAR TABLA CICLISTA */

CREATE TABLE IF NOT EXISTS ciclista (
  -- CREAMOS LOS CAMPOS
  dorsal smallint(5) NOT NULL,
  nombre varchar(30) NOT NULL,
  edad smallint(5) DEFAULT NULL,
  nomequipo varchar(25) NOT NULL,
  -- RESTRICCIONES
  PRIMARY KEY (dorsal), -- CLAVE PRINCIPAL
  INDEX ciclistanomequipo (nomequipo), -- INDEXADO CON DUPLICADOS
  CONSTRAINT fk_ciclista_equipo
      FOREIGN KEY (nomequipo) REFERENCES equipo(nomequipo)
      ON DELETE CASCADE ON UPDATE CASCADE -- CLAVE AJENA
)
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;

/* creamos la tabla etapa */
CREATE TABLE IF NOT EXISTS etapa (
  -- campos
  numetapa smallint(5) NOT NULL,
  kms smallint(5) NOT NULL,
  salida varchar(35) NOT NULL,
  llegada varchar(35) NOT NULL,
  dorsal smallint(5) DEFAULT NULL,
  -- restricciones
  PRIMARY KEY (numetapa),
  CONSTRAINT fk_etapa_ciclista FOREIGN KEY (dorsal) REFERENCES
    ciclista(dorsal) ON DELETE CASCADE ON UPDATE CASCADE
)
  -- opciones de tabla
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;

/* crear tabla lleva */
CREATE TABLE IF NOT EXISTS lleva (
  -- campos
  dorsal smallint(5) NOT NULL,
  numetapa smallint(5) NOT NULL,
  código varchar(3) NOT NULL,
  -- restricciones
  PRIMARY KEY (numetapa, código),
  INDEX FK_lleva_etapa_numetapa (numetapa),
  CONSTRAINT FK_lleva_etapa_numetapa FOREIGN KEY (numetapa)
    REFERENCES ciclistas.etapa (numetapa) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT FK_lleva_maillot_código FOREIGN KEY (código)
    REFERENCES ciclistas.maillot (código) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_lleva_ciclista FOREIGN KEY (dorsal)
    REFERENCES ciclista (dorsal) ON DELETE CASCADE ON UPDATE CASCADE
)
  -- opciones
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;



/* CRER TABLA PUERTO */
CREATE TABLE IF NOT EXISTS puerto (
  nompuerto varchar(35) NOT NULL,
  altura smallint(5) NOT NULL,
  categoria varchar(1) NOT NULL,
  pendiente double(15, 5) DEFAULT NULL,
  numetapa smallint(5) NOT NULL,
  dorsal smallint(5) DEFAULT NULL,
  PRIMARY KEY (nompuerto),
  CONSTRAINT fk_puerto_etapa FOREIGN KEY (numetapa)
    REFERENCES etapa(numetapa) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_puerto_ciclista FOREIGN KEY (dorsal)
    REFERENCES ciclista (dorsal) ON DELETE CASCADE ON UPDATE CASCADE
)
ENGINE = INNODB
CHARACTER SET utf8
COLLATE utf8_spanish_ci;

-- Disable foreign key checks
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

INSERT INTO `ciclistas`.`ciclista`(`dorsal`, `nombre`, `edad`, `nomequipo`)
VALUES (1, 'Miguel Induráin', 32, 'Banesto'),
  (2, 'Pedro Delgado', 35, 'Banesto'),
  (3, 'Alex Zulle', 27, 'ONCE'),
  (4, 'Tony Rominger', 30, 'Mapei-Clas'),
  (5, 'Gert-Jan Theunisse', 32, 'TVM'),
  (6, 'Adriano Baffi', 33, 'Mercatone Uno'),
  (7, 'Massimiliano Lelli', 30, 'Mercatone Uno'),
  (8, 'Jean Van Poppel', 33, 'Lotus Festina'),
  (9, 'Massimo Podenzana', 34, 'Navigare'),
  (10, 'Mario Cipollini', 28, 'Mercatone Uno'),
  (11, 'Flavio Giupponi', 31, 'Bresciali-Refin'),
  (12, 'Alessio Di Basco', 31, 'Amore Vita'),
  (13, 'Lale Cubino', 28, 'Seguros Amaya'),
  (14, 'Roberto Pagnin', 33, 'Navigare'),
  (15, 'Jesper Skibby', 31, 'TVM'),
  (16, 'Dimitri Konishev', 29, 'Jolly Club'),
  (17, 'Bruno Leali', 37, 'Bresciali-Refin'),
  (18, 'Robert Millar', 37, 'TVM'),
  (19, 'Julian Gorospe', 34, 'Banesto'),
  (20, 'Alfonso Gutiérrez', 29, 'Artiach'),
  (21, 'Erwin Nijboer', 31, 'Artiach'),
  (22, 'Giorgio Furlan', 32, 'Gewiss'),
  (23, 'Lance Armstrong', 27, 'Motorola'),
  (24, 'Claudio Chiappucci', 29, 'Carrera'),
  (25, 'Gianni Bugno', 32, 'Gatorade'),
  (26, 'Mikel Zarrabeitia', 27, 'Banesto'),
  (27, 'Laurent Jalabert', 28, 'ONCE'),
  (28, 'Jesus Montoya', 33, 'Banesto'),
  (29, 'Angel Edo', 28, 'Kelme'),
  (30, 'Melchor Mauri', 28, 'Banesto'),
  (31, 'Vicente Aparicio', 30, 'Banesto'),
  (32, 'Laurent Dufaux', 28, 'ONCE'),
  (33, 'Stefano della Santa', 29, 'Mapei-Clas'),
  (34, 'Angel Yesid Camargo', 30, 'Kelme'),
  (35, 'Erik Dekker', 28, 'Wordperfect'),
  (36, 'Gian Matteo Fagnini', 32, 'Mercatone Uno'),
  (37, 'Scott Sunderland', 29, 'TVM'),
  (38, 'Javier Palacin', 25, 'Euskadi'),
  (39, 'Rudy Verdonck', 30, 'Lotus Festina'),
  (40, 'Viatceslav Ekimov', 32, 'Wordperfect'),
  (41, 'Rolf Aldag', 25, 'Telecom'),
  (42, 'Davide Cassani', 29, 'TVM'),
  (43, 'Francesco Casagrande', 28, 'Mercatone Uno'),
  (44, 'Luca Gelfi', 27, 'Gatorade'),
  (45, 'Alberto Elli', 26, 'Artiach'),
  (46, 'Agustin Sagasti', 24, 'Euskadi'),
  (47, 'Laurent Pillon', 32, 'Gewiss'),
  (48, 'Marco Saligari', 29, 'Gewiss'),
  (49, 'Eugeni Berzin', 23, 'Gewiss'),
  (50, 'Fernando Escartin', 27, 'Mapei-Clas'),
  (51, 'Udo Bolts', 30, 'Telecom'),
  (52, 'Vladislav Bobrik', 26, 'Gewiss'),
  (53, 'Michele Bartoli', 28, 'Mercatone Uno'),
  (54, 'Steffen Wesemann', 30, 'Telecom'),
  (55, 'Nicola Minali', 28, 'Gewiss'),
  (56, 'Andrew Hampsten', 29, 'Banesto'),
  (57, 'Stefano Zanini', 28, 'Navigare'),
  (58, 'Gerd Audehm', 34, 'Telecom'),
  (59, 'Mariano Picolli', 28, 'Mercatone Uno'),
  (60, 'Giovanni Lombardi', 28, 'Bresciali-Refin'),
  (61, 'Walte Castignola', 26, 'Navigare'),
  (62, 'Raul Alcala', 30, 'Motorola'),
  (63, 'Alvaro Mejia', 32, 'Motorola'),
  (64, 'Giuseppe Petito', 28, 'Mercatone Uno'),
  (65, 'Pascal Lino', 29, 'Amore Vita'),
  (66, 'Enrico Zaina', 24, 'Gewiss'),
  (67, 'Armand de las Cuevas', 28, 'Castorama'),
  (68, 'Angel Citracca', 28, 'Navigare'),
  (69, 'Eddy Seigneur', 27, 'Castorama'),
  (70, 'Sandro Heulot', 29, 'Banesto'),
  (71, 'Prudencio Induráin', 27, 'Banesto'),
  (72, 'Stefano Colage', 28, 'Bresciali-Refin'),
  (73, 'Laurent Fignon', 35, 'Gatorade'),
  (74, 'Claudio Chioccioli', 36, 'Amore Vita'),
  (75, 'Juan Romero', 32, 'Seguros Amaya'),
  (76, 'Marco Giovannetti', 34, 'Gatorade'),
  (77, 'Javier Mauleon', 33, 'Mapei-Clas'),
  (78, 'Antonio Esparza', 35, 'Kelme'),
  (79, 'Johan Bruyneel', 33, 'ONCE'),
  (80, 'Federico Echave', 37, 'Mapei-Clas'),
  (81, 'Piotr Ugrumov', 33, 'Gewiss'),
  (82, 'Edgar Corredor', 30, 'Kelme'),
  (83, 'Hernan Buenahora', 32, 'Kelme'),
  (84, 'Jon Unzaga', 31, 'Mapei-Clas'),
  (85, 'Dimitri Abdoujaparov', 30, 'Carrera'),
  (86, 'Juan Martinez Oliver', 32, 'Kelme'),
  (87, 'Fernando Mota', 32, 'Artiach'),
  (88, 'Angel Camarillo', 28, 'Mapei-Clas'),
  (89, 'Stefan Roche', 36, 'Carrera'),
  (90, 'Ivan Ivanov', 27, 'Artiach'),
  (91, 'Nestor Mora', 28, 'Kelme'),
  (92, 'Federico Garcia', 27, 'Artiach'),
  (93, 'Bo Hamburger', 29, 'TVM'),
  (94, 'Marino Alonso', 30, 'Banesto'),
  (95, 'Manuel Guijarro', 31, 'Lotus Festina'),
  (96, 'Tom Cordes', 29, 'Wordperfect'),
  (97, 'Casimiro Moreda', 28, 'ONCE'),
  (98, 'Eleuterio Anguita', 25, 'Artiach'),
  (99, 'Per Pedersen', 29, 'Seguros Amaya'),
  (100, 'William Palacios', 30, 'Jolly Club'),
  (1000, 'prueba', 18, 'Amore Vita');

INSERT INTO `ciclistas`.`equipo`(`nomequipo`, `director`)
VALUES ('Amore Vita', 'Ricardo Padacci'),
  ('Artiach', 'José Peréz'),
  ('Banesto', 'Miguel Echevarria'),
  ('Bresciali-Refin', 'Pietro Armani'),
  ('Carrera', 'Luigi Petroni'),
  ('Castorama', 'Jean Philip'),
  ('Euskadi', 'Pedro Txucaru'),
  ('Gatorade', 'Gian Luca Pacceli'),
  ('Gewiss', 'Moreno Argentin'),
  ('Jolly Club', 'Johan Richard'),
  ('Kelme', 'Álvaro Pino'),
  ('Lotus Festina', 'Suarez Cuevas'),
  ('Mapei-Clas', 'Juan Fernandez'),
  ('Mercatone Uno', 'Ettore Romano'),
  ('Motorola', 'John Fidwell'),
  ('Navigare', 'Lonrenzo Sciacci'),
  ('ONCE', 'Manuel Sainz'),
  ('PDM', 'Piet Van Der Kruis'),
  ('Seguros Amaya', 'Minguez'),
  ('Telecom', 'Morgan Reikcard'),
  ('TVM', 'Steveens Henk'),
  ('Wordperfect', 'Bill Gates');

INSERT INTO `ciclistas`.`etapa`(`numetapa`, `kms`, `salida`, `llegada`, `dorsal`)
VALUES (1, 9, 'Valladolid', 'Valladolid', 1),
  (2, 180, 'Valladolid', 'Salamanca', 36),
  (3, 240, 'Salamanca', 'Caceres', 12),
  (4, 230, 'Almendralejo', 'Córdoba', 83),
  (5, 170, 'Córdoba', 'Granada', 27),
  (6, 150, 'Granada', 'Sierra Nevada', 52),
  (7, 250, 'Baza', 'Alicante', 22),
  (8, 40, 'Benidorm', 'Benidorm', 1),
  (9, 150, 'Benidorm', 'Valencia', 35),
  (10, 200, 'Igualada', 'Andorra', 2),
  (11, 195, 'Andorra', 'Estación de Cerler', 65),
  (12, 220, 'Benasque', 'Zaragoza', 12),
  (13, 200, 'Zaragoza', 'Pamplona', 93),
  (14, 172, 'Pamplona', 'Alto de la Cruz de la Demanda', 86),
  (15, 207, 'Santo Domingo de la Calzada', 'Santander', 10),
  (16, 160, 'Santander', 'Lagos de Covadonga', 5),
  (17, 140, 'Cangas de Onis', 'Alto del Naranco', 4),
  (18, 195, 'Ávila', 'Ávila', 8),
  (19, 190, 'Ávila', 'Destilerias Dyc', 2),
  (20, 52, 'Segovia', 'Destilerias Dyc', 2),
  (21, 170, 'Destilerias Dyc', 'Madrid', 27);

INSERT INTO `ciclistas`.`lleva`(`dorsal`, `numetapa`, `código`)
VALUES (1, 1, 'MGE'),
  (1, 1, 'MMO'),
  (67, 1, 'MMS'),
  (1, 1, 'MMV'),
  (1, 1, 'MRE'),
  (1, 1, 'MSE'),
  (1, 2, 'MGE'),
  (25, 2, 'MMO'),
  (69, 2, 'MMS'),
  (16, 2, 'MMV'),
  (27, 2, 'MRE'),
  (8, 2, 'MSE'),
  (1, 3, 'MGE'),
  (25, 3, 'MMO'),
  (67, 3, 'MMS'),
  (16, 3, 'MMV'),
  (27, 3, 'MRE'),
  (12, 3, 'MSE'),
  (1, 4, 'MGE'),
  (24, 4, 'MMO'),
  (69, 4, 'MMS'),
  (17, 4, 'MMV'),
  (27, 4, 'MRE'),
  (8, 4, 'MSE'),
  (2, 5, 'MGE'),
  (25, 5, 'MMO'),
  (16, 5, 'MMV'),
  (27, 5, 'MRE'),
  (12, 5, 'MSE'),
  (2, 6, 'MGE'),
  (26, 6, 'MMO'),
  (16, 6, 'MMV'),
  (20, 6, 'MRE'),
  (12, 6, 'MSE'),
  (2, 7, 'MGE'),
  (26, 7, 'MMO'),
  (33, 7, 'MMV'),
  (20, 7, 'MRE'),
  (99, 7, 'MSE'),
  (4, 8, 'MGE'),
  (26, 8, 'MMO'),
  (33, 8, 'MMV'),
  (20, 8, 'MRE'),
  (99, 8, 'MSE'),
  (26, 9, 'MGE'),
  (26, 9, 'MMO'),
  (48, 9, 'MMV'),
  (20, 9, 'MRE'),
  (99, 9, 'MSE'),
  (26, 10, 'MGE'),
  (30, 10, 'MMO'),
  (48, 10, 'MMV'),
  (20, 10, 'MRE'),
  (99, 10, 'MSE'),
  (3, 11, 'MGE'),
  (30, 11, 'MMO'),
  (48, 11, 'MMV'),
  (20, 11, 'MRE'),
  (99, 11, 'MSE'),
  (3, 12, 'MGE'),
  (30, 12, 'MMO'),
  (48, 12, 'MMV'),
  (20, 12, 'MRE'),
  (99, 12, 'MSE'),
  (30, 13, 'MGE'),
  (30, 13, 'MMO'),
  (48, 13, 'MMV'),
  (20, 13, 'MRE'),
  (99, 13, 'MSE'),
  (30, 14, 'MGE'),
  (28, 14, 'MMO'),
  (42, 14, 'MMV'),
  (20, 14, 'MRE'),
  (22, 14, 'MSE'),
  (30, 15, 'MGE'),
  (28, 15, 'MMO'),
  (42, 15, 'MMV'),
  (20, 15, 'MRE'),
  (22, 15, 'MSE'),
  (1, 16, 'MGE'),
  (28, 16, 'MMO'),
  (42, 16, 'MMV'),
  (20, 16, 'MRE'),
  (22, 16, 'MSE'),
  (1, 17, 'MGE'),
  (28, 17, 'MMO'),
  (42, 17, 'MMV'),
  (20, 17, 'MRE'),
  (22, 17, 'MSE'),
  (1, 18, 'MGE'),
  (26, 18, 'MMO'),
  (20, 18, 'MMV'),
  (27, 18, 'MRE'),
  (10, 18, 'MSE'),
  (1, 19, 'MGE'),
  (28, 19, 'MMO'),
  (42, 19, 'MMV'),
  (20, 19, 'MRE'),
  (22, 19, 'MSE'),
  (1, 20, 'MGE'),
  (28, 20, 'MMO'),
  (42, 20, 'MMV'),
  (20, 20, 'MRE'),
  (22, 20, 'MSE'),
  (1, 21, 'MGE'),
  (2, 21, 'MMO'),
  (42, 21, 'MMV'),
  (20, 21, 'MRE'),
  (22, 21, 'MSE');

INSERT INTO `ciclistas`.`maillot`(`código`, `tipo`, `color`, `premio`)
VALUES ('MGE', 'General', 'amarillo', 8000000),
  ('MMO', 'Montaña', 'blanco y rojo', 2000000),
  ('MMS', 'Más Sufrido', 'estrellas moradas', 2000000),
  ('MMV', 'Metas volantes', 'rojo', 2000000),
  ('MRE', 'Regularidad', 'verde', 2000000),
  ('MSE', 'Sprints especiales', 'rosa', 2000000);

INSERT INTO `ciclistas`.`puerto`(`nompuerto`, `altura`, `categoria`, `pendiente`, `numetapa`, `dorsal`)
VALUES ('Alto del Naranco', 565, '1', 6.9, 10, 30),
  ('Arcalis', 2230, 'E', 6.5, 10, 4),
  ('Cerler-Circo de Ampriu', 2500, 'E', 5.87, 11, 9),
  ('Coll de la Comella', 1362, '1', 8.07, 10, 2),
  ('Coll de Ordino', 1980, 'E', 5.3, 10, 7),
  ('Cruz de la Demanda', 1850, 'E', 7.0, 11, 20),
  ('Lagos de Covadonga', 1134, 'E', 6.86, 16, 42),
  ('Navacerrada', 1860, '1', 7.5, 19, 2),
  ('Puerto de Alisas', 672, '1', 5.8, 15, 1),
  ('Puerto de la Morcuera', 1760, '2', 6.5, 19, 2),
  ('Puerto de Mijares', 1525, '1', 4.9, 18, 24),
  ('Puerto de Navalmoral', 1521, '2', 4.3, 18, 2),
  ('Puerto de Pedro Bernardo', 1250, '1', 4.2, 18, 25),
  ('Sierra Nevada', 2500, 'E', 6.0, 2, 26);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;

-- End of script
