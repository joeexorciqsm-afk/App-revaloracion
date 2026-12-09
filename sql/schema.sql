CREATE DATABASE IF NOT EXISTS `clientes_app`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `clientes_app`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `nombre`          VARCHAR(100)     NOT NULL,
  `email`           VARCHAR(150)     NOT NULL UNIQUE,
  `password_hash`   VARCHAR(255)     NOT NULL,
  `rol`             ENUM('admin','usuario') NOT NULL DEFAULT 'usuario',
  `token_reset`     VARCHAR(64)      NULL DEFAULT NULL,
  `token_expira`    DATETIME         NULL DEFAULT NULL,
  `fecha_registro`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activo`          TINYINT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `clientes` (
  `id`                   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `nombre`               VARCHAR(100)  NOT NULL,
  `apellido`             VARCHAR(100)  NOT NULL,
  `email`                VARCHAR(150)  NOT NULL UNIQUE,
  `telefono`             VARCHAR(30)   NULL DEFAULT NULL,
  `empresa`              VARCHAR(150)  NULL DEFAULT NULL,
  `direccion`            VARCHAR(255)  NULL DEFAULT NULL,
  `ciudad`               VARCHAR(100)  NULL DEFAULT NULL,
  `notas`                TEXT          NULL DEFAULT NULL,
  `problema`             TEXT          NULL DEFAULT NULL,
  `fecha_entrega`        DATETIME      NULL DEFAULT NULL,
  `fecha_recogida`       DATETIME      NULL DEFAULT NULL,
  `fecha_registro`       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado`               ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  `creado_por`           INT UNSIGNED  NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email`   (`email`),
  KEY `idx_estado`  (`estado`),
  CONSTRAINT `fk_clientes_usuarios`
    FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `usuarios` (`nombre`, `email`, `password_hash`, `rol`)
VALUES (
  'Administrador',
  'admin@demo.com',
  '$2y$12$placeholder',
  'admin'
);
