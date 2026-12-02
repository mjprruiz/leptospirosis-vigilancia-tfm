SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- =============================================================================
-- PROYECTO TFM: Sistema de Vigilancia Epidemiológica de Leptospirosis
-- Base de Datos: zoonoticas
-- Descripción: Estructura consolidada y catálogos maestros del módulo Leptospirosis
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `zoonoticas` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `zoonoticas`;

-- 1. Catálogo de Tipos de Antecedente
CREATE TABLE IF NOT EXISTS `mae_lepto_antecedente_tipo` (
  `id_tipo_antecedente` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL COMMENT 'VIAJE, AGUA, RIO, etc',
  `descripcion` varchar(150) NOT NULL,
  `estado` tinyint(1) DEFAULT 1 COMMENT '1=Activo, 0=Inactivo',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_tipo_antecedente`),
  UNIQUE KEY `uk_codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mae_lepto_antecedente_tipo` (`id_tipo_antecedente`, `codigo`, `descripcion`, `estado`) VALUES
  (1, 'VIAJE', 'Viaje', 1),
  (2, 'AGUA', 'Agua estancada / inundaciones', 1),
  (3, 'RIO', 'Río / lago / piscinas / canales', 1),
  (4, 'CHARCA', 'Charcas / barro / suelo con animales', 1),
  (5, 'POZO', 'Pozo séptico / letrina / desagüe', 1),
  (6, 'ANIMALES', 'Porcinos / vacunos / canes', 1),
  (7, 'ROEDORES', 'Ratas / ratones / mucas / zarigüeyas', 1),
  (8, 'OTRO', 'Otros', 1)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- 2. Catálogo de Muestras de Laboratorio
CREATE TABLE IF NOT EXISTS `mae_lepto_muestra` (
  `id_muestra` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(100) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_muestra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mae_lepto_muestra` (`id_muestra`, `descripcion`, `estado`) VALUES
  (1, 'Sangre total', 1),
  (2, 'Suero', 1),
  (3, 'Orina', 1),
  (4, 'Gota gruesa / frotis', 1),
  (5, 'LCR', 1),
  (6, 'Otro', 1)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- 3. Catálogo de Pruebas de Laboratorio
CREATE TABLE IF NOT EXISTS `mae_lepto_prueba` (
  `id_prueba` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(100) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_prueba`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mae_lepto_prueba` (`id_prueba`, `descripcion`, `estado`) VALUES
  (1, 'Cultivo de sangre', 1),
  (2, 'Cultivo de orina', 1),
  (3, 'ELISA', 1),
  (4, 'Microaglutinación (MAT)', 1),
  (5, 'PCR', 1),
  (6, 'Otro', 1)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- 4. Catálogo Completo de Signos y Síntomas (1 al 52)
CREATE TABLE IF NOT EXISTS `mae_lepto_sintomas` (
  `id_sintoma` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(150) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_sintoma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mae_lepto_sintomas` (`id_sintoma`, `descripcion`, `estado`) VALUES
  (1, 'Fiebre > 38 °C', 1),
  (2, 'Malestar general', 1),
  (3, 'Anorexia', 1),
  (4, 'Astenia', 1),
  (5, 'Dolor de cabeza', 1),
  (6, 'Mareo', 1),
  (7, 'Escalofríos', 1),
  (8, 'Dolor muscular', 1),
  (9, 'Dolor de pantorrillas', 1),
  (10, 'Dolor lumbar', 1),
  (11, 'Tos', 1),
  (12, 'Dificultad respiratoria', 1),
  (13, 'Dolor precordial', 1),
  (14, 'Dolor paravertebral', 1),
  (15, 'Dolor abdominal', 1),
  (16, 'Diarrea', 1),
  (17, 'Estreñimiento', 1),
  (18, 'Náuseas', 1),
  (19, 'Vómitos', 1),
  (20, 'Epistaxis', 1),
  (21, 'Hemoptisis', 1),
  (22, 'Gingivorragia', 1),
  (23, 'Hematoquecia', 1),
  (24, 'Hematemesis', 1),
  (25, 'Melena', 1),
  (26, 'Hematuria', 1),
  (27, 'Oliguria o Anuria', 1),
  (28, 'Alteración cardíaca', 1),
  (29, 'Rash', 1),
  (30, 'Ictericia', 1),
  (31, 'Petequias', 1),
  (32, 'Hemorragia conjuntival bil.', 1),
  (33, 'Hepatomegalia', 1),
  (34, 'Esplenomegalia', 1),
  (35, 'Rigidez de nuca', 1),
  (36, 'Trastorno del sensorio', 1),
  (37, 'Otros', 1),
  (38, 'Inyección conjuntival', 1),
  (39, 'Fotofobia', 1),
  (40, 'Dolor torácico', 1),
  (41, 'Hipotensión', 1),
  (42, 'Signos de shock', 1),
  (43, 'Hemorragia', 1),
  (44, 'Cefalea leve', 1),
  (45, 'Dolor de pantorrillas leve', 1),
  (46, 'Dolor lumbar leve', 1),
  (47, 'Dolor abdominal leve', 1),
  (48, 'Cefalea intensa', 1),
  (49, 'Dolor de pantorrillas severa', 1),
  (50, 'Dolor lumbar severo', 1),
  (51, 'Dolor abdominal severo', 1),
  (52, 'Tos con rasgos de sangre', 1)
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion), estado = VALUES(estado);

-- 5. Tabla Principal: ficha_leptospirosis
CREATE TABLE IF NOT EXISTS `ficha_leptospirosis` (
  `id_ficha` int(11) NOT NULL AUTO_INCREMENT,
  `diresa` varchar(10) NOT NULL,
  `red` varchar(10) DEFAULT NULL,
  `microred` varchar(10) DEFAULT NULL,
  `establecimiento` varchar(15) NOT NULL,
  `nro_ficha` varchar(30) DEFAULT NULL,
  `subsistema_vigilancia` tinyint(1) DEFAULT 1,
  `fecha_notificacion` date NOT NULL,
  `fecha_investigacion` date NOT NULL,
  `tipo_documento` char(2) DEFAULT NULL,
  `nro_documento` varchar(20) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `historia_clinica` varchar(30) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `apellido_paterno` varchar(100) DEFAULT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `nombres` varchar(150) DEFAULT NULL,
  `sexo` char(1) DEFAULT NULL COMMENT 'M/F',
  `edad` int(11) DEFAULT NULL,
  `tipo_edad` char(1) DEFAULT NULL COMMENT 'A/M/D',
  `etnia` varchar(10) DEFAULT NULL,
  `gestante` varchar(1) DEFAULT NULL,
  `ocupacion` varchar(150) DEFAULT NULL,
  `tiene_comorbilidad` tinyint(1) DEFAULT NULL,
  `comorbilidad_especificar` varchar(255) DEFAULT NULL,
  `vinculo_apoderado` varchar(50) DEFAULT NULL,
  `nombre_apoderado` varchar(200) DEFAULT NULL,
  `celular_apoderado` varchar(20) DEFAULT NULL,
  `pais_residencia` varchar(10) DEFAULT NULL,
  `departamento_residencia` varchar(10) DEFAULT NULL,
  `provincia_residencia` varchar(10) DEFAULT NULL,
  `distrito_residencia` varchar(10) DEFAULT NULL,
  `localidad_residencia` varchar(10) DEFAULT NULL,
  `zona_residencia` char(1) DEFAULT NULL COMMENT 'U/R',
  `tipo_via` varchar(50) DEFAULT NULL,
  `nombre_via` varchar(150) DEFAULT NULL,
  `agrupamiento` varchar(150) DEFAULT NULL,
  `manzana` varchar(100) DEFAULT NULL,
  `lote` varchar(100) DEFAULT NULL,
  `interior` varchar(100) DEFAULT NULL,
  `kilometro` varchar(100) DEFAULT NULL,
  `block` varchar(100) DEFAULT NULL,
  `referencia` varchar(255) DEFAULT NULL,
  `longitud` varchar(30) DEFAULT NULL,
  `latitud` varchar(30) DEFAULT NULL,
  `altitud` varchar(30) DEFAULT NULL,
  `ingreso_otro_pais` tinyint(1) DEFAULT 0,
  `pais_origen` varchar(10) DEFAULT NULL,
  `fecha_ingreso_pais` date DEFAULT NULL,
  `fecha_inicio_sintomas` date DEFAULT NULL,
  `tiempo_enfermedad` int(11) DEFAULT NULL,
  `clasificacion_clinica` varchar(30) DEFAULT NULL,
  `signo_alarma_especificar_1` varchar(255) DEFAULT NULL,
  `signo_alarma_especificar_2` varchar(255) DEFAULT NULL,
  `forma_inicio` char(1) DEFAULT NULL COMMENT 'B/I',
  `tuvo_leptospirosis_anteriormente` tinyint(1) DEFAULT NULL,
  `tuvo_leptospirosis_ano` int(11) DEFAULT NULL,
  `vacuna_dengue` tinyint(1) DEFAULT NULL,
  `vacuna_fiebre_amarilla` tinyint(1) DEFAULT NULL,
  `realizo_viaje` tinyint(1) DEFAULT NULL,
  `contacto_agua_estancada` tinyint(1) DEFAULT NULL,
  `agua_inundaciones` tinyint(1) DEFAULT NULL,
  `agua_letrina` tinyint(1) DEFAULT NULL,
  `agua_otro` tinyint(1) DEFAULT NULL,
  `agua_otro_especificar` varchar(255) DEFAULT NULL,
  `actividades_recreativas` tinyint(1) DEFAULT NULL,
  `actividad_rio` tinyint(1) DEFAULT NULL,
  `actividad_lago` tinyint(1) DEFAULT NULL,
  `actividad_piscina` tinyint(1) DEFAULT NULL,
  `actividad_canales` tinyint(1) DEFAULT NULL,
  `actividad_charco` tinyint(1) DEFAULT NULL,
  `actividad_corral` tinyint(1) DEFAULT 0,
  `actividad_otros` tinyint(1) DEFAULT NULL,
  `actividad_otros_especificar` varchar(255) DEFAULT NULL,
  `visto_roedores` tinyint(1) DEFAULT NULL,
  `visto_roedores_observacion` varchar(255) DEFAULT NULL,
  `cria_animales` tinyint(1) DEFAULT NULL,
  `animal_perro` tinyint(1) DEFAULT NULL,
  `animal_gatos` tinyint(1) DEFAULT NULL,
  `animal_bovinos` tinyint(1) DEFAULT NULL,
  `animal_porcinos` tinyint(1) DEFAULT NULL,
  `animal_equinos` tinyint(1) DEFAULT NULL,
  `animal_otro` tinyint(1) DEFAULT NULL,
  `animal_otro_especificar` varchar(255) DEFAULT NULL,
  `fecha_muestra_1` date DEFAULT NULL,
  `fecha_muestra_2` date DEFAULT NULL,
  `hemograma` varchar(100) DEFAULT NULL,
  `recuento_plaquetas` varchar(100) DEFAULT NULL,
  `hto` varchar(50) DEFAULT NULL,
  `proteinas_orina` varchar(100) DEFAULT NULL,
  `recibio_tratamiento` tinyint(1) DEFAULT 0,
  `otras_pruebas_muestra` text DEFAULT NULL,
  `otras_pruebas_laboratorio` text DEFAULT NULL,
  `muestra_previa` tinyint(1) DEFAULT NULL,
  `fecha_muestra_previa` date DEFAULT NULL,
  `resultado_laboratorio` text DEFAULT NULL,
  `prueba_resultado` text DEFAULT NULL,
  `hospitalizado` tinyint(1) DEFAULT NULL,
  `fecha_hospitalizacion` date DEFAULT NULL,
  `tiempo_hospitalizacion` int(11) DEFAULT NULL,
  `lugar_hospitalizacion` varchar(255) DEFAULT NULL,
  `referido` tinyint(1) DEFAULT NULL,
  `fecha_referencia` date DEFAULT NULL,
  `lugar_referencia` varchar(255) DEFAULT NULL,
  `ingreso_uci` tinyint(1) DEFAULT NULL,
  `fecha_ingreso_uci` date DEFAULT NULL,
  `lugar_uci` varchar(255) DEFAULT NULL,
  `alta` tinyint(1) DEFAULT NULL,
  `fecha_alta` date DEFAULT NULL,
  `lugar_alta` varchar(255) DEFAULT NULL,
  `fallecido` tinyint(1) DEFAULT NULL,
  `fecha_defuncion` date DEFAULT NULL,
  `lugar_defuncion` varchar(255) DEFAULT NULL,
  `causa_muerte` varchar(255) DEFAULT NULL,
  `clas_leptospirosis` tinyint(1) DEFAULT NULL,
  `clas_dengue_sin_alarma` tinyint(1) DEFAULT NULL,
  `clas_dengue_con_alarma` tinyint(1) DEFAULT NULL,
  `clas_dengue_grave` tinyint(1) DEFAULT NULL,
  `clas_fiebre_amarilla` tinyint(1) DEFAULT NULL,
  `clas_malaria` tinyint(1) DEFAULT NULL,
  `clas_otro` tinyint(1) DEFAULT NULL,
  `clas_otro_especificar` varchar(255) DEFAULT NULL,
  `resultado_gota_gruesa` varchar(255) DEFAULT NULL,
  `resultado_lcr` varchar(255) DEFAULT NULL,
  `requirio_dialisis` tinyint(1) DEFAULT NULL,
  `dialisis_dias` int(11) DEFAULT NULL,
  `dialisis_fecha_inicio` date DEFAULT NULL,
  `antibiotico_previo_dialisis` tinyint(1) DEFAULT NULL,
  `condicion_egreso` varchar(20) DEFAULT NULL,
  `fecha_egreso` date DEFAULT NULL,
  `responsable_nombre` varchar(255) DEFAULT NULL,
  `responsable_cargo` varchar(255) DEFAULT NULL,
  `responsable_celular` varchar(50) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `usuario_registro` varchar(50) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `clave` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`id_ficha`),
  KEY `idx_diresa` (`diresa`),
  KEY `idx_red` (`red`),
  KEY `idx_microred` (`microred`),
  KEY `idx_establecimiento` (`establecimiento`),
  KEY `idx_fecha_notificacion` (`fecha_notificacion`),
  KEY `idx_fecha_investigacion` (`fecha_investigacion`),
  KEY `idx_nro_ficha` (`nro_ficha`),
  KEY `idx_nro_documento` (`nro_documento`),
  KEY `idx_clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabla de Antecedentes Registrados
CREATE TABLE IF NOT EXISTS `ficha_lepto_antecedente` (
  `id_antecedente` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `id_antecedente_tipo` int(11) NOT NULL,
  `pais` varchar(10) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `departamento` varchar(10) DEFAULT NULL,
  `provincia` varchar(10) DEFAULT NULL,
  `distrito` varchar(10) DEFAULT NULL,
  `dias_permanencia` int(11) DEFAULT NULL,
  `localidad` varchar(10) DEFAULT NULL,
  `fecha_exposicion` date DEFAULT NULL,
  `especificar` varchar(255) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT NULL,
  PRIMARY KEY (`id_antecedente`),
  KEY `idx_ficha` (`id_ficha`),
  KEY `idx_tipo` (`id_antecedente_tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabla de Síntomas Registrados por Ficha
CREATE TABLE IF NOT EXISTS `ficha_lepto_sintoma` (
  `id_ficha_sintoma` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `id_sintoma` int(11) NOT NULL,
  `eval_1` tinyint(1) DEFAULT NULL COMMENT '1=Si, 0=No',
  `eval_2` tinyint(1) DEFAULT NULL COMMENT '1=Si, 0=No',
  `otro_sintoma` varchar(255) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ficha_sintoma`),
  KEY `idx_ficha` (`id_ficha`),
  KEY `idx_sintoma` (`id_sintoma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Muestras de Laboratorio por Ficha
CREATE TABLE IF NOT EXISTS `ficha_lepto_muestra` (
  `id_ficha_muestra` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `id_muestra` int(11) NOT NULL,
  `fecha_muestra` date DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ficha_muestra`),
  KEY `idx_ficha` (`id_ficha`),
  KEY `idx_muestra` (`id_muestra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Pruebas de Laboratorio por Ficha
CREATE TABLE IF NOT EXISTS `ficha_lepto_prueba` (
  `id_ficha_prueba` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `id_prueba` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_ficha_prueba`),
  KEY `idx_ficha` (`id_ficha`),
  KEY `idx_prueba` (`id_prueba`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Resultados de Laboratorio
CREATE TABLE IF NOT EXISTS `ficha_lepto_resultado` (
  `id_resultado` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `nro_muestra` tinyint(4) NOT NULL COMMENT '1=Primera, 2=Segunda',
  `elisa_igm` varchar(5) DEFAULT NULL,
  `pcr` varchar(5) DEFAULT NULL,
  `mat` varchar(5) DEFAULT NULL,
  `serovar1` varchar(50) DEFAULT NULL,
  `titulo_serovar1` varchar(50) DEFAULT NULL,
  `serovar2` varchar(50) DEFAULT NULL,
  `titulo_serovar2` varchar(50) DEFAULT NULL,
  `serovar3` varchar(50) DEFAULT NULL,
  `titulo_serovar3` varchar(50) DEFAULT NULL,
  `unidad_lepto` varchar(50) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_resultado`),
  KEY `idx_ficha` (`id_ficha`),
  KEY `idx_muestra` (`nro_muestra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Tratamientos de la Ficha
CREATE TABLE IF NOT EXISTS `ficha_lepto_tratamiento` (
  `id_tratamiento` int(11) NOT NULL AUTO_INCREMENT,
  `id_ficha` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `dias` int(11) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id_tratamiento`),
  KEY `idx_ficha` (`id_ficha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. Auditoría
CREATE TABLE IF NOT EXISTS `auditoria` (
  `id_auditoria` int(11) NOT NULL AUTO_INCREMENT,
  `idAplicacion` int(11) DEFAULT 103,
  `usuario` varchar(50) DEFAULT NULL,
  `accion` varchar(100) DEFAULT NULL,
  `registroid` varchar(50) DEFAULT NULL,
  `ipentrada` varchar(50) DEFAULT NULL,
  `browser` text DEFAULT NULL,
  `ejecuta` text DEFAULT NULL,
  `pagina` text DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `anio` int(4) DEFAULT NULL,
  `mes` int(2) DEFAULT NULL,
  `data_enviada` longtext DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_auditoria`),
  KEY `idx_usuario` (`usuario`),
  KEY `idx_registroid` (`registroid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Usuarios Locales para Autenticación / Demo TFM
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombres` varchar(150) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `nivel` int(2) NOT NULL COMMENT '1=Nacional, 5=DIRESA, 6=Red, 7=Microred, 8=EESS',
  `nivel_nombre` varchar(50) NOT NULL,
  `diresa` varchar(10) DEFAULT '',
  `red` varchar(10) DEFAULT '',
  `microred` varchar(10) DEFAULT '',
  `establec` varchar(15) DEFAULT '',
  `estado` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uk_usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cuentas Demo de prueba para todos los niveles de vigilancia (password por defecto: '123456')
INSERT INTO `usuarios` (`id_usuario`, `usuario`, `password`, `nombres`, `correo`, `nivel`, `nivel_nombre`, `diresa`, `red`, `microred`, `establec`, `estado`) VALUES
  (1, 'admin', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'ADMINISTRADOR NACIONAL CDC', 'admin@dge.gob.pe', 1, 'NIVEL CENTRAL / NACIONAL', '', '', '', '', 1),
  (2, 'nacional', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'USUARIO NIVEL CENTRAL', 'nacional@dge.gob.pe', 1, 'NIVEL CENTRAL / NACIONAL', '', '', '', '', 1),
  (3, 'diresa', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'EPIDEMIOLOGÍA DIRESA LORETO', 'diresa.loreto@dge.gob.pe', 5, 'GERESA LORETO', '08', '', '', '', 1),
  (4, 'red', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'COORDINADOR RED MAYNAS', 'red.maynas@dge.gob.pe', 6, 'RED MAYNAS', '08', '01', '', '', 1),
  (5, 'microred', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'SUPERVISOR MICRORED IQUITOS SUR', 'mr.iquitos@dge.gob.pe', 7, 'MICRORED IQUITOS SUR', '08', '01', '01', '', 1),
  (6, 'establecimiento', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'MÉDICO C.S. BELÉN', 'cs.belen@dge.gob.pe', 8, 'CENTRO DE SALUD BELEN', '08', '01', '01', '00004928', 1),
  (7, 'belen', '$2y$10$B3WRJ5mnOD4hAFBTlAD3Hekd9vbK6J8StDyIrypo/M8JSRd16JO5q', 'MÉDICO C.S. BELÉN', 'belen@dge.gob.pe', 8, 'CENTRO DE SALUD BELEN', '08', '01', '01', '00004928', 1)
ON DUPLICATE KEY UPDATE nombres = VALUES(nombres), password = VALUES(password);
