USE `clientes_app`;

ALTER TABLE `clientes`
  ADD COLUMN IF NOT EXISTS `problema`         TEXT     NULL DEFAULT NULL AFTER `notas`,
  ADD COLUMN IF NOT EXISTS `fecha_entrega`    DATETIME NULL DEFAULT NULL AFTER `problema`,
  ADD COLUMN IF NOT EXISTS `fecha_recogida`   DATETIME NULL DEFAULT NULL AFTER `fecha_entrega`;
