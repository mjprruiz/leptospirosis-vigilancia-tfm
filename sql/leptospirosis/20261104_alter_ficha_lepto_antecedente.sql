-- =============================================================================
-- MÓDULO: Leptospirosis (TFM)
-- BASE DE DATOS: zoonoticas
-- FECHA: 2026-11-04
-- DESCRIPCIÓN: Adecuación de columnas en tabla ficha_lepto_antecedente
--              para sincronización con controlador de guardado y catálogo de viajes.
-- =============================================================================

USE `zoonoticas`;

ALTER TABLE `ficha_lepto_antecedente`
  ADD COLUMN IF NOT EXISTS `fecha` DATE NULL AFTER `pais`,
  ADD COLUMN IF NOT EXISTS `dias_permanencia` INT(11) NULL AFTER `distrito`,
  ADD COLUMN IF NOT EXISTS `fecha_registro` DATETIME NULL AFTER `estado`;

-- Actualizar fecha_exposicion si estuviese vacía
UPDATE `ficha_lepto_antecedente`
SET `fecha_exposicion` = `fecha`
WHERE `fecha_exposicion` IS NULL AND `fecha` IS NOT NULL;
