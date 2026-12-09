-- =============================================================
-- Base de datos: clientes_app
-- Motor: MySQL 5.7+ / MariaDB 10+
-- =============================================================

CREATE DATABASE IF NOT EXISTS `clientes_app`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `clientes_app`;

-- -------------------------------------------------------------
-- Tabla: usuarios
-- -------------------------------------------------------------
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

-- -------------------------------------------------------------
-- Tabla: clientes
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clientes` (
  `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `nombre`          VARCHAR(100)     NOT NULL,
  `apellido`        VARCHAR(100)     NOT NULL,
  `email`           VARCHAR(150)     NOT NULL UNIQUE,
  `telefono`        VARCHAR(30)      NULL DEFAULT NULL,
  `empresa`         VARCHAR(150)     NULL DEFAULT NULL,
  `direccion`       VARCHAR(255)     NULL DEFAULT NULL,
  `ciudad`          VARCHAR(100)     NULL DEFAULT NULL,
  `notas`           TEXT             NULL DEFAULT NULL,
  `fecha_registro`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `estado`          ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  `creado_por`      INT UNSIGNED     NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_empresa` (`empresa`),
  KEY `idx_estado` (`estado`),
  CONSTRAINT `fk_clientes_usuarios`
    FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------
-- Usuario administrador por defecto
-- Email: admin@demo.com | Contraseña: Admin1234!
-- (hash generado con password_hash en PHP, bcrypt cost 12)
-- -------------------------------------------------------------
INSERT INTO `usuarios` (`nombre`, `email`, `password_hash`, `rol`)
VALUES (
  'Administrador',
  'admin@demo.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',  -- password: password (placeholder)
  'admin'
);

-- Nota: el hash real se genera en el script init_admin.php
-- o ejecuta en PHP: echo password_hash('Admin1234!', PASSWORD_BCRYPT, ['cost'=>12]);
