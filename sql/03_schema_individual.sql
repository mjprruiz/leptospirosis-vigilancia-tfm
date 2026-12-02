SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- =============================================================================
-- PROYECTO TFM: Sistema de Vigilancia Epidemiológica de Leptospirosis
-- Base de Datos: individual (Simulador de NotiWeb / Vigilancia Individual)
-- Descripción: Tabla individual con 10 casos notificados 100% ficticios (CIE-10: A27)
--              usando nombres de personajes históricos y de cine para garantizar
--              que no existen registros reales de pacientes.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `individual` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `individual`;

DROP TABLE IF EXISTS `individual`;

CREATE TABLE `individual` (
  `registroId` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(80) NOT NULL,
  `ano` int(4) NOT NULL DEFAULT 2026,
  `semana` int(2) NOT NULL DEFAULT 47,
  `diagnostic` varchar(10) NOT NULL DEFAULT 'A27' COMMENT 'CIE-10 Leptospirosis: A27',
  `tipo_dx` char(1) NOT NULL DEFAULT 'P' COMMENT 'P=Probable, C=Confirmado, S=Sospechoso',
  `dni` varchar(20) DEFAULT NULL,
  `tipo_doc` char(2) DEFAULT '1' COMMENT '1=DNI, 2=CE, 3=Pasaporte',
  `hc` varchar(30) DEFAULT NULL COMMENT 'Historia Clínica',
  `apepat` varchar(100) NOT NULL,
  `apemat` varchar(100) NOT NULL,
  `nombres` varchar(150) NOT NULL,
  `sexo` char(1) NOT NULL COMMENT 'M/F',
  `edad` int(11) NOT NULL,
  `tipo_edad` char(1) NOT NULL DEFAULT 'A' COMMENT 'A=Años, M=Meses, D=Días',
  `fecha_nac` date DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `nacionalidad` varchar(10) DEFAULT 'PER',
  `paiscod` varchar(10) DEFAULT 'PER',
  `pais_residencia` varchar(10) DEFAULT 'PER',
  `ubigeo_dir` varchar(6) DEFAULT NULL,
  `localidad` varchar(100) DEFAULT NULL,
  `localidad_residencia` varchar(20) DEFAULT NULL,
  `zona` char(1) DEFAULT 'U' COMMENT 'U=Urbano, R=Rural',
  `zona_residencia` char(1) DEFAULT 'U',
  `tipo_via` varchar(10) DEFAULT '3' COMMENT 'idPadre=11: 1=AV, 2=JR, 3=CALLE, 4=PJE, 5=CARR',
  `direccion` varchar(255) DEFAULT NULL,
  `num_puerta` varchar(20) DEFAULT NULL,
  `manzana` varchar(20) DEFAULT NULL,
  `lote` varchar(20) DEFAULT NULL,
  `interior` varchar(20) DEFAULT NULL,
  `block` varchar(20) DEFAULT NULL,
  `kilometro` varchar(20) DEFAULT NULL,
  `agrup_rural` varchar(10) DEFAULT '1' COMMENT 'idPadre=30: Agrupamiento humano',
  `nombre_agrup` varchar(150) DEFAULT NULL,
  `referencia` varchar(255) DEFAULT NULL,
  `latitud` varchar(30) DEFAULT NULL,
  `longitud` varchar(30) DEFAULT NULL,
  `sub_reg_nt` varchar(10) NOT NULL COMMENT 'DIRESA / GERESA',
  `red` varchar(10) DEFAULT '',
  `microred` varchar(10) DEFAULT '',
  `e_salud` varchar(15) NOT NULL COMMENT 'Código RENAES del Establecimiento',
  `fecha_ini` date NOT NULL COMMENT 'Fecha inicio de síntomas',
  `fecha_not` date NOT NULL COMMENT 'Fecha de notificación en NOTI',
  `fecha_inv` date NOT NULL COMMENT 'Fecha de investigación',
  `fecha_hos` date DEFAULT NULL COMMENT 'Fecha de hospitalización (si aplica)',
  `fecha_def` date DEFAULT NULL COMMENT 'Fecha de defunción (si aplica)',
  `etniaproc` varchar(10) DEFAULT '1' COMMENT 'Código de etnia (maestros.etnias)',
  `ocupacion` varchar(150) DEFAULT 'INVESTIGADOR',
  `verifica` tinyint(1) DEFAULT 0 COMMENT '0=Sin Ficha, 1=Con Ficha Registrada',
  `estado` varchar(5) DEFAULT '0' COMMENT '0=Activo',
  PRIMARY KEY (`registroId`),
  UNIQUE KEY `uk_clave` (`clave`),
  KEY `idx_dni` (`dni`),
  KEY `idx_diagnostic` (`diagnostic`),
  KEY `idx_verifica` (`verifica`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================================================
-- 10 Casos Notificados Sintéticos (Personajes Históricos y de Cine)
-- Fechas estrictamente coherentes: fecha_nac < fecha_ini < fecha_not <= fecha_inv <= fecha_hos <= 2026-11-30
-- =============================================================================
INSERT INTO `individual`
(`registroId`, `clave`, `ano`, `semana`, `diagnostic`, `tipo_dx`, `dni`, `tipo_doc`, `hc`,
 `apepat`, `apemat`, `nombres`, `sexo`, `edad`, `tipo_edad`, `fecha_nac`, `telefono`,
 `nacionalidad`, `paiscod`, `pais_residencia`, `ubigeo_dir`, `localidad`, `localidad_residencia`,
 `zona`, `zona_residencia`, `tipo_via`, `direccion`, `num_puerta`, `manzana`, `lote`, `interior`, `block`, `kilometro`,
 `agrup_rural`, `nombre_agrup`, `referencia`, `latitud`, `longitud`,
 `sub_reg_nt`, `red`, `microred`, `e_salud`,
 `fecha_ini`, `fecha_not`, `fecha_inv`, `fecha_hos`, `fecha_def`, `etniaproc`, `ocupacion`, `verifica`, `estado`)
VALUES
  (1, 'NOTI-2026-LEPTO-0001', 2026, 47, 'A27', 'P', '40112233', '1', 'HC-2026-0001',
   'EINSTEIN', 'KOCH', 'ALBERT', 'M', 45, 'A', '1981-03-14', '965100101',
   'PER', 'PER', 'PER', '160112', 'BELEN', '1601120001',
   'U', 'U', '3', 'RAMIREZ HURTADO', '450', 'B', '12', '101', 'A', '',
   '5', 'BARRIO DE BELEN', 'A DOS CUADRAS DEL PUERTO', '-3.760210', '-73.249830',
   '08', '01', '01', '00004928',
   '2026-11-18', '2026-11-21', '2026-11-22', NULL, NULL, '1', 'FISICO INVESTIGADOR', 0, '0'),

  (2, 'NOTI-2026-LEPTO-0002', 2026, 47, 'A27', 'P', '45889911', '1', 'HC-2026-0002',
   'CURIE', 'SKLODOWSKA', 'MARIE', 'F', 38, 'A', '1988-11-07', '965100102',
   'PER', 'PER', 'PER', '160101', 'IQUITOS CENTRO', '1601010001',
   'U', 'U', '2', 'PROSPERO', '1120', 'C', '05', '202', 'B', '',
   '1', 'URB. CENTRO HISTORICO', 'FRENTE A LA PLAZA DE ARMAS', '-3.749120', '-73.253830',
   '08', '01', '01', '00004929',
   '2026-11-17', '2026-11-20', '2026-11-21', '2026-11-22', NULL, '1', 'QUIMICA LABORATORISTA', 0, '0'),

  (3, 'NOTI-2026-LEPTO-0003', 2026, 47, 'A27', 'P', '71223344', '1', 'HC-2026-0003',
   'TESLA', 'MANDIC', 'NIKOLA', 'M', 42, 'A', '1984-07-10', '965100103',
   'PER', 'PER', 'PER', '160113', 'SAN JUAN', '1601130001',
   'U', 'U', '1', 'PARTICIPACION', '350', 'D', '08', '104', 'A', '3.5',
   '2', 'AA.HH. SAN JUAN SUR', 'CERCA AL MERCADO SAN JUAN', '-3.781420', '-73.281210',
   '08', '01', '04', '00004931',
   '2026-11-15', '2026-11-18', '2026-11-19', NULL, NULL, '1', 'INGENIERO ELECTRICISTA', 0, '0'),

  (4, 'NOTI-2026-LEPTO-0004', 2026, 47, 'A27', 'P', '08776655', '1', 'HC-2026-0004',
   'JOHANSSON', 'SLOAN', 'SCARLETT', 'F', 36, 'A', '1990-11-22', '965100104',
   'PER', 'PER', 'PER', '160108', 'PUNCHANA', '1601080001',
   'U', 'U', '3', 'BELLAVISTA', '230', 'E', '14', '301', 'C', '',
   '1', 'URB. BELLAVISTA NANAY', 'A MEDIA CUADRA DEL EMBARCADERO', '-3.722450', '-73.241090',
   '08', '01', '02', '00004932',
   '2026-11-19', '2026-11-22', '2026-11-23', NULL, NULL, '7', 'ACTRIZ DE TEATRO', 0, '0'),

  (5, 'NOTI-2026-LEPTO-0005', 2026, 47, 'A27', 'P', '74556677', '1', 'HC-2026-0005',
   'REEVES', 'TAYLOR', 'KEANU', 'M', 40, 'A', '1986-09-02', '942100105',
   'PER', 'PER', 'PER', '220901', 'TARAPOTO', '2209010001',
   'U', 'U', '2', 'SAN MARTIN', '415', 'F', '02', '102', 'A', '',
   '1', 'URB. LOS JARDINES', 'CERCA AL PARQUE SUCHICHE', '-6.486920', '-76.365140',
   '22', '01', '01', '00005110',
   '2026-11-16', '2026-11-19', '2026-11-20', '2026-11-21', NULL, '1', 'ACTOR DE CINE', 0, '0'),

  (6, 'NOTI-2026-LEPTO-0006', 2026, 47, 'A27', 'P', '42334455', '1', 'HC-2026-0006',
   'WATSON', 'DUESBURY', 'EMMA', 'F', 32, 'A', '1994-04-15', '942100106',
   'PER', 'PER', 'PER', '220910', 'MORALES', '2209010001',
   'U', 'U', '1', 'PERU', '340', 'G', '09', '201', 'B', '',
   '5', 'BARRIO MORALES', 'FRENTE A LA MUNICIPALIDAD', '-6.473110', '-76.382450',
   '22', '01', '01', '00005112',
   '2026-11-20', '2026-11-23', '2026-11-24', NULL, NULL, '1', 'DOCENTE UNIVERSITARIA', 0, '0'),

  (7, 'NOTI-2026-LEPTO-0007', 2026, 47, 'A27', 'P', '48990011', '1', 'HC-2026-0007',
   'FREEMAN', 'REVERE', 'MORGAN', 'M', 54, 'A', '1972-06-01', '961100107',
   'PER', 'PER', 'PER', '250101', 'PUCALLPA', '2501010001',
   'U', 'U', '2', 'INMACULADA', '890', 'H', '11', '105', 'A', '',
   '5', 'BARRIO EL ARENAL', 'A UNA CUADRA DE LA LAGUNA YARINACOCHA', '-8.379150', '-74.553870',
   '25', '01', '01', '00006200',
   '2026-11-19', '2026-11-22', '2026-11-23', '2026-11-23', NULL, '6', 'NARRADOR Y PRODUCTOR', 0, '0'),

  (8, 'NOTI-2026-LEPTO-0008', 2026, 48, 'A27', 'P', '70889922', '1', 'HC-2026-0008',
   'TURING', 'STONEY', 'ALAN', 'M', 34, 'A', '1992-06-23', '965100108',
   'PER', 'PER', 'PER', '160112', 'BELEN', '1601120001',
   'U', 'U', '4', 'PAQUITA', '12', 'J', '04', '101', 'A', '',
   '2', 'AA.HH. PUEBLO LIBRE', 'COSTADO DEL MERCADO DE BELEN', '-3.763840', '-73.247120',
   '08', '01', '01', '00004928',
   '2026-11-21', '2026-11-24', '2026-11-25', NULL, NULL, '1', 'MATEMATICO COMPUTACIONAL', 0, '0'),

  (9, 'NOTI-2026-LEPTO-0009', 2026, 48, 'A27', 'P', '43112299', '1', 'HC-2026-0009',
   'DA VINCI', 'PIERO', 'LEONARDO', 'M', 48, 'A', '1978-04-15', '998100109',
   'PER', 'PER', 'PER', '150132', 'LIMA CENTRO', '1501010001',
   'U', 'U', '1', 'WIESSE', '1420', 'K', '18', '402', 'D', '',
   '1', 'URB. CANTO GRANDE', 'FRENTE A LA ESTACION SAN CARLOS', '-12.002140', '-77.006120',
   '15', '01', '01', '00001001',
   '2026-11-22', '2026-11-25', '2026-11-26', NULL, NULL, '2', 'ARQUITECTO E INVENTOR', 0, '0'),

  (10, 'NOTI-2026-LEPTO-0010', 2026, 48, 'A27', 'P', '60123456', '1', 'HC-2026-0010',
   'LOVELACE', 'BYRON', 'ADA', 'F', 29, 'A', '1997-12-10', '965100110',
   'PER', 'PER', 'PER', '160112', 'BELEN', '1601120001',
   'R', 'R', '3', 'VENECIA', '55', 'M', '07', '103', 'B', '1.2',
   '3', 'CASERIO VENECIA AMAZONA', 'ZONA INUNDABLE JUNTO AL RIO ITAYA', '-3.768910', '-73.243500',
   '08', '01', '01', '00004928',
   '2026-11-23', '2026-11-26', '2026-11-27', NULL, NULL, '1', 'PROGRAMADORA DE SISTEMAS', 0, '0');
