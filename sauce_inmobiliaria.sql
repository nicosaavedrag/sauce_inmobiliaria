-- phpMyAdmin SQL Dump - sauce_inmobiliaria v2
-- Sauce Inmobiliaria - Segunda Entrega
-- Cambios respecto a v1:
--   * Tabla `gestores`: nueva, recibe datos del formulario registro-gestor.html
--   * Tabla `propiedades`: sin cambios estructurales (ya estaba completa)
--   * Tabla `usuarios`: sin cambios (ya estaba correcta)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Base de datos: `sauce_inmobiliaria`
-- --------------------------------------------------------

-- --------------------------------------------------------
-- Tabla: `propiedades`  (sin cambios respecto a v1)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `propiedades` (
  `id`               int(11)          NOT NULL AUTO_INCREMENT,
  `tipo_propiedad`   varchar(50)      NOT NULL,
  `precio_clp`       decimal(15,2)    NOT NULL,
  `precio_uf`        decimal(10,2)    NOT NULL,
  `dormitorios`      int(11)          NOT NULL,
  `banios`           int(11)          NOT NULL,
  `area_construida`  decimal(10,2)    NOT NULL,
  `area_total`       decimal(10,2)    NOT NULL,
  `fecha_publicacion` date            NOT NULL,
  `solicitar_visita` enum('si','no')  NOT NULL,
  `descripcion`      text             NOT NULL,
  `extras`           text             DEFAULT NULL,
  `ubicacion`        varchar(255)     DEFAULT NULL,
  `imagenes`         text             DEFAULT NULL,
  `created_at`       timestamp        NOT NULL DEFAULT current_timestamp(),
  `bodega`           tinyint(1)       DEFAULT 0,
  `estacionamiento`  tinyint(1)       DEFAULT 0,
  `piscina`          tinyint(1)       DEFAULT 0,
  `cocina_amoblada`  tinyint(1)       DEFAULT 0,
  `antejardin`       tinyint(1)       DEFAULT 0,
  `patio_trasero`    tinyint(1)       DEFAULT 0,
  `logia`            tinyint(1)       DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: `usuarios`  (sin cambios respecto a v1)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id`     int(11)       NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100)  NOT NULL,
  `email`  varchar(100)  NOT NULL,
  `clave`  varchar(255)  NOT NULL,
  `rol`    varchar(20)   NOT NULL DEFAULT 'admin',
  `estado` varchar(20)   NOT NULL DEFAULT 'activo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: `gestores`  *** NUEVA ***
-- Recibe los datos del formulario registro-gestor.html
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gestores` (
  `id`              int(11)       NOT NULL AUTO_INCREMENT,
  `rut`             varchar(12)   NOT NULL COMMENT 'Formato sin puntos con guión: 12345678-9',
  `nombre`          varchar(150)  NOT NULL,
  `fecha_nac`       date          NOT NULL,
  `email`           varchar(100)  NOT NULL,
  `clave`           varchar(255)  NOT NULL COMMENT 'Hash bcrypt',
  `sexo`            enum('M','F','O') NOT NULL,
  `telefono`        varchar(9)    NOT NULL COMMENT '9 dígitos sin código de país',
  `certificado_pdf` varchar(255)  DEFAULT NULL COMMENT 'Ruta relativa al archivo subido',
  `estado`          varchar(20)   NOT NULL DEFAULT 'pendiente' COMMENT 'pendiente | activo | inactivo',
  `created_at`      timestamp     NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `rut`   (`rut`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Datos iniciales: usuarios administradores
-- Contraseña Admin_Sauce: (hash almacenado, usar crear_usuario.php para generar)
-- Contraseña test@example.com: Test123!
-- --------------------------------------------------------
INSERT IGNORE INTO `usuarios` (`id`, `nombre`, `email`, `clave`, `rol`, `estado`) VALUES
(1, 'Admin_Sauce',    'admin@sauce.cl',    '$2y$10$TKh8H1.PfR0A3LxD7F4X8eZ8eM6mQ3L7r9N2K1J5P0A8C4B6D7E9F', 'admin', 'activo'),
(2, 'Usuario Prueba', 'test@example.com',  '$2y$10$KfYclwtSQ3YwlDNb36q1Ve73B3NfEczROzSAmKaqYO3sK4NNlSUJq', 'admin', 'activo');

COMMIT;
