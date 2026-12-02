SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- =============================================================================
-- PROYECTO TFM: Sistema de Vigilancia Epidemiológica de Leptospirosis
-- Base de Datos: maestros
-- Descripción: Catálogos maestros, ubigeos, establecimientos y parámetros
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `maestros` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `maestros`;

-- 1. Países
CREATE TABLE IF NOT EXISTS `paises` (
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `paises` (`codigo`, `nombre`) VALUES
  ('PER', 'PERÚ'),
  ('BRA', 'BRASIL'),
  ('COL', 'COLOMBIA'),
  ('ECU', 'ECUADOR'),
  ('BOL', 'BOLIVIA'),
  ('VEN', 'VENEZUELA'),
  ('ARG', 'ARGENTINA'),
  ('CHL', 'CHILE')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 2. Departamentos
CREATE TABLE IF NOT EXISTS `departamento` (
  `ubigeo` varchar(2) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`ubigeo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departamento` (`ubigeo`, `nombre`) VALUES
  ('16', 'LORETO'),
  ('22', 'SAN MARTIN'),
  ('25', 'UCAYALI'),
  ('17', 'MADRE DE DIOS'),
  ('15', 'LIMA'),
  ('20', 'PIURA'),
  ('14', 'LAMBAYEQUE'),
  ('13', 'LA LIBERTAD'),
  ('06', 'CAJAMARCA'),
  ('10', 'HUANUCO'),
  ('12', 'JUNIN'),
  ('01', 'AMAZONAS'),
  ('08', 'CUSCO')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 3. Provincias (Enfocado en regiones endémicas y principales)
CREATE TABLE IF NOT EXISTS `provincia` (
  `ubigeo` varchar(4) NOT NULL,
  `departamento` varchar(2) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`ubigeo`),
  KEY `idx_dep` (`departamento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `provincia` (`ubigeo`, `departamento`, `nombre`) VALUES
  ('1601', '16', 'MAYNAS'),
  ('1602', '16', 'ALTO AMAZONAS'),
  ('1603', '16', 'LORETO'),
  ('1604', '16', 'MARISCAL RAMON CASTILLA'),
  ('1605', '16', 'REQUENA'),
  ('1606', '16', 'UCAYALI'),
  ('1607', '16', 'DATEM DEL MARAÑON'),
  ('2209', '22', 'SAN MARTIN'),
  ('2201', '22', 'MOYOBAMBA'),
  ('2501', '25', 'CORONEL PORTILLO'),
  ('1701', '17', 'TAMBOPATA'),
  ('1501', '15', 'LIMA'),
  ('2001', '20', 'PIURA')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 4. Distritos
CREATE TABLE IF NOT EXISTS `distrito` (
  `ubigeo` varchar(6) NOT NULL,
  `departamento` varchar(2) NOT NULL,
  `provinci` varchar(4) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`ubigeo`),
  KEY `idx_dep_prov` (`departamento`, `provinci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `distrito` (`ubigeo`, `departamento`, `provinci`, `nombre`) VALUES
  ('160101', '16', '1601', 'IQUITOS'),
  ('160108', '16', '1601', 'PUNCHANA'),
  ('160112', '16', '1601', 'BELEN'),
  ('160113', '16', '1601', 'SAN JUAN BAUTISTA'),
  ('160201', '16', '1602', 'YURIMAGUAS'),
  ('220901', '22', '2209', 'TARAPOTO'),
  ('220910', '22', '2209', 'MORALES'),
  ('220903', '22', '2209', 'LA BANDA DE SHILCAYO'),
  ('250101', '25', '2501', 'CALLERIA'),
  ('250102', '25', '2501', 'YARINACOCHA'),
  ('170101', '17', '1701', 'TAMBOPATA'),
  ('150101', '15', '1501', 'LIMA'),
  ('150132', '15', '1501', 'SAN JUAN DE LURIGANCHO'),
  ('200101', '20', '2001', 'PIURA')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 5. Localidades
CREATE TABLE IF NOT EXISTS `localidad` (
  `codloc` varchar(10) NOT NULL,
  `coddep` varchar(2) NOT NULL,
  `codprov` varchar(4) NOT NULL,
  `ubigeo` varchar(6) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  PRIMARY KEY (`codloc`),
  KEY `idx_ubigeo` (`ubigeo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `localidad` (`codloc`, `coddep`, `codprov`, `ubigeo`, `nombre`) VALUES
  ('1601010001', '16', '1601', '160101', 'IQUITOS CENTRO'),
  ('1601120001', '16', '1601', '160112', 'BELEN'),
  ('1601120002', '16', '1601', '160112', 'PUEBLO LIBRE'),
  ('1601130001', '16', '1601', '160113', 'SAN JUAN'),
  ('1601080001', '16', '1601', '160108', 'PUNCHANA'),
  ('2209010001', '22', '2209', '220901', 'TARAPOTO'),
  ('2501010001', '25', '2501', '250101', 'PUCALLPA'),
  ('1701010001', '17', '1701', '170101', 'PUERTO MALDONADO'),
  ('1501010001', '15', '1501', '150101', 'LIMA CENTRO')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 6. DIRESA (Direcciones Regionales de Salud)
CREATE TABLE IF NOT EXISTS `diresas` (
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `diresas` (`codigo`, `nombre`, `estado`) VALUES
  ('08', 'GERESA LORETO', 1),
  ('22', 'DIRESA SAN MARTIN', 1),
  ('25', 'DIRESA UCAYALI', 1),
  ('17', 'DIRESA MADRE DE DIOS', 1),
  ('15', 'DIRIS LIMA CENTRO', 1),
  ('20', 'DIRESA PIURA', 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 7. Redes de Salud
CREATE TABLE IF NOT EXISTS `redes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subregion` varchar(10) NOT NULL COMMENT 'Código DIRESA',
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_subregion` (`subregion`),
  KEY `idx_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `redes` (`subregion`, `codigo`, `nombre`, `estado`) VALUES
  ('08', '01', 'RED MAYNAS', 1),
  ('08', '02', 'RED ALTO AMAZONAS', 1),
  ('22', '01', 'RED SAN MARTIN', 1),
  ('25', '01', 'RED CORONEL PORTILLO', 1),
  ('15', '01', 'RED LIMA CENTRO', 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 8. Microredes de Salud
CREATE TABLE IF NOT EXISTS `microred` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subregion` varchar(10) NOT NULL,
  `red` varchar(10) NOT NULL,
  `codigo` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_sub_red` (`subregion`, `red`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `microred` (`subregion`, `red`, `codigo`, `nombre`, `estado`) VALUES
  ('08', '01', '01', 'MICRORED IQUITOS SUR', 1),
  ('08', '01', '02', 'MICRORED PUNCHANA', 1),
  ('08', '01', '03', 'MICRORED BELEN', 1),
  ('08', '01', '04', 'MICRORED SAN JUAN', 1),
  ('22', '01', '01', 'MICRORED TARAPOTO', 1),
  ('25', '01', '01', 'MICRORED CALLERIA', 1),
  ('15', '01', '01', 'MICRORED LIMA', 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 9. Instituciones de Salud
CREATE TABLE IF NOT EXISTS `institucion` (
  `codigo` varchar(10) NOT NULL,
  `insti_nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `institucion` (`codigo`, `insti_nombre`) VALUES
  ('1', 'MINSA'),
  ('2', 'GORE'),
  ('3', 'ESSALUD'),
  ('4', 'SANIDAD PNP'),
  ('5', 'SANIDAD FFAA'),
  ('6', 'PRIVADO')
ON DUPLICATE KEY UPDATE insti_nombre = VALUES(insti_nombre);

-- 10. RENACE (Registro Nacional de Establecimientos de Salud y Servicios Médicos de Apoyo)
CREATE TABLE IF NOT EXISTS `renace` (
  `cod_est` varchar(15) NOT NULL,
  `raz_soc` varchar(200) NOT NULL,
  `subregion` varchar(10) NOT NULL,
  `red` varchar(10) NOT NULL,
  `microred` varchar(10) NOT NULL,
  `insti_rn` varchar(10) DEFAULT '2',
  `categoria` varchar(10) DEFAULT 'I-3',
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`cod_est`),
  KEY `idx_jerarquia` (`subregion`, `red`, `microred`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `renace` (`cod_est`, `raz_soc`, `subregion`, `red`, `microred`, `insti_rn`, `categoria`, `estado`) VALUES
  ('00004928', 'CENTRO DE SALUD BELEN', '08', '01', '01', '2', 'I-3', 1),
  ('00004929', 'HOSPITAL DE APOYO IQUITOS CESAR GARAYAR GARCIA', '08', '01', '01', '2', 'II-2', 1),
  ('00004930', 'HOSPITAL REGIONAL DE LORETO FELIPE ARRIOLA IGLESIAS', '08', '01', '01', '2', 'III-1', 1),
  ('00004931', 'CENTRO DE SALUD SAN JUAN', '08', '01', '04', '2', 'I-4', 1),
  ('00004932', 'CENTRO DE SALUD PUNCHANA', '08', '01', '02', '2', 'I-3', 1),
  ('00005110', 'HOSPITAL II-2 TARAPOTO', '22', '01', '01', '2', 'II-2', 1),
  ('00005112', 'CENTRO DE SALUD MORALES', '22', '01', '01', '2', 'I-3', 1),
  ('00006200', 'HOSPITAL REGIONAL DE PUCALLPA', '25', '01', '01', '2', 'II-2', 1),
  ('00001001', 'HOSPITAL NACIONAL DOS DE MAYO', '15', '01', '01', '1', 'III-1', 1)
ON DUPLICATE KEY UPDATE raz_soc = VALUES(raz_soc);

-- 11. Parámetros Generales (idPadre: 1=Sexo, 4=Tipo Doc, 30=Agrupamientos)
CREATE TABLE IF NOT EXISTS `parametros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idPadre` int(11) NOT NULL,
  `valor` varchar(50) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_padre` (`idPadre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `parametros` (`idPadre`, `valor`, `nombre`, `estado`) VALUES
  -- Sexo (idPadre = 1)
  (1, 'M', 'MASCULINO', 1),
  (1, 'F', 'FEMENINO', 1),

  -- Tipo de Documento (idPadre = 4)
  (4, '1', 'DNI', 1),
  (4, '2', 'CARNET DE EXTRANJERIA', 1),
  (4, '3', 'PASAPORTE', 1),
  (4, '4', 'SIN DOCUMENTO', 1),
  (4, '5', 'CEDULA DE IDENTIDAD', 1),
  (4, '6', 'PERMISO TEMPORAL DE PERMANENCIA (PTP)', 1),

  -- Tipo de Vía (idPadre = 11)
  (11, '1', 'AVENIDA', 1),
  (11, '2', 'JIRÓN', 1),
  (11, '3', 'CALLE', 1),
  (11, '4', 'PASAJE', 1),
  (11, '5', 'CARRETERA', 1),

  -- Agrupamientos de Vivienda (idPadre = 30)
  (30, '1', 'URBANIZACIÓN', 1),
  (30, '2', 'ASENTAMIENTO HUMANO', 1),
  (30, '3', 'CASERÍO', 1),
  (30, '4', 'COMUNIDAD NATIVA', 1),
  (30, '5', 'BARRIO', 1),
  (30, '6', 'CENTRO POBLADO', 1),
  (30, '7', 'COOPERATIVA', 1),
  (30, '8', 'ASOCIACIÓN PRO VIVIENDA', 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- 12. Etnias
CREATE TABLE IF NOT EXISTS `etnias` (
  `registroId` varchar(10) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`registroId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `etnias` (`registroId`, `nombre`) VALUES
  ('1', 'MESTIZO'),
  ('2', 'QUECHUA'),
  ('3', 'AYMARA'),
  ('4', 'ASHANINKA'),
  ('5', 'AWAJUN'),
  ('6', 'SHIPIBO-KONIBO'),
  ('7', 'KUKAMA-KUKAMIRIA'),
  ('8', 'SHONA'),
  ('9', 'BLANCO'),
  ('10', 'AFRODESCENDIENTE'),
  ('99', 'OTRO')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);
