-- =====================================================
-- Base de datos de Montelia
-- =====================================================

CREATE DATABASE IF NOT EXISTS `montelia`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `montelia`;


-- =====================================================
-- Tabla: usuarios
-- =====================================================

CREATE TABLE `usuarios` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `google_id` varchar(255) NOT NULL,
    `nombre` varchar(150) NOT NULL,
    `email` varchar(255) NOT NULL,
    `foto` varchar(500) DEFAULT NULL,
    `creado_en` timestamp NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`id`),
    UNIQUE KEY `google_id` (`google_id`),
    UNIQUE KEY `email` (`email`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- =====================================================
-- Tabla: postres
-- =====================================================

CREATE TABLE `postres` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `nombre` varchar(100) NOT NULL,
    `descripcion` text DEFAULT NULL,
    `precio` decimal(10,2) NOT NULL,
    `imagen` varchar(255) DEFAULT NULL,
    `disponible` tinyint(1) DEFAULT 1,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `slug` varchar(255) DEFAULT NULL,

    PRIMARY KEY (`id`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- =====================================================
-- Tabla: testimonios
-- =====================================================

CREATE TABLE `testimonios` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `usuario_id` int(11) NOT NULL,
    `calificacion` tinyint(4) NOT NULL,
    `comentario` text NOT NULL,
    `estado` enum('publicado','oculto') DEFAULT 'publicado',
    `creado_en` timestamp NULL DEFAULT current_timestamp(),

    PRIMARY KEY (`id`),
    KEY `usuario_id` (`usuario_id`),

    CONSTRAINT `testimonios_ibfk_1`
        FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`)
        ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;