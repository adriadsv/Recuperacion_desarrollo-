-- Script rápido para MySQL / MariaDB
-- CreaTech - gestión básica de proyectos y tareas

CREATE TABLE IF NOT EXISTS `proyectos` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(150) NOT NULL,
  `cliente` VARCHAR(150) NOT NULL,
  `fecha_inicio` DATE NULL,
  `fecha_limite` DATE NULL,
  `estado` VARCHAR(30) NOT NULL DEFAULT 'pendiente',
  `fecha_creacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tareas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `proyecto_id` BIGINT UNSIGNED NOT NULL,
  `titulo` VARCHAR(180) NOT NULL,
  `descripcion` TEXT NULL,
  `prioridad` VARCHAR(20) NOT NULL DEFAULT 'media',
  `estado` VARCHAR(30) NOT NULL DEFAULT 'pendiente',
  `fecha_creacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tareas_proyecto_id_indice` (`proyecto_id`),
  CONSTRAINT `tareas_proyecto_id_foranea` FOREIGN KEY (`proyecto_id`) REFERENCES `proyectos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
