-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-05-2026 a las 22:14:59
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `utic_tickets`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas`
--

CREATE TABLE `areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas`
--

INSERT INTO `areas` (`id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 'Mantenimiento / Soporte técnico', 'Área encargada del soporte técnico y mantenimiento de equipos.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(2, 'Proyectos y desarrollo de software', 'Área encargada del desarrollo, mantenimiento y soporte de sistemas.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(3, 'Redes e infraestructura', 'Área encargada de redes, conectividad e infraestructura tecnológica.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(4, 'Soporte y problemas de acceso', 'Área encargada de cuentas, accesos, contraseñas y plataformas.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(5, 'CPD / Datacenter', 'Área encargada del centro de datos, servidores y servicios críticos.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(6, 'DBA', 'Área encargada de administración y soporte de bases de datos.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(7, 'Administración', 'Área encargada de la administración general del sistema.', '2026-05-06 04:46:06', '2026-05-06 04:46:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_ticket`
--

CREATE TABLE `categorias_ticket` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_ticket`
--

INSERT INTO `categorias_ticket` (`id`, `area_id`, `nombre`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mantenimiento / Soporte técnico', 'Problemas con computadoras, impresoras, equipos tecnológicos o mantenimiento técnico.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(2, 2, 'Proyectos y desarrollo de software', 'Solicitudes de sistemas, desarrollo de software, mejoras o soporte de aplicaciones.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(3, 3, 'Redes e infraestructura', 'Problemas de internet, red, cableado, servidores o infraestructura tecnológica.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(4, 4, 'Soporte y problemas de acceso', 'Problemas con cuentas, contraseñas, accesos a plataformas o correo institucional.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(5, 5, 'CPD / Datacenter', 'Problemas relacionados con servidores, datacenter, servicios críticos o infraestructura central.', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(6, 6, 'DBA', 'Problemas relacionados con bases de datos, consultas, respaldos o administración de datos.', '2026-05-06 04:46:06', '2026-05-06 04:46:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encargados_area`
--

CREATE TABLE `encargados_area` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `area_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `encargados_area`
--

INSERT INTO `encargados_area` (`id`, `usuario_id`, `area_id`, `created_at`, `updated_at`) VALUES
(1, 4, 3, NULL, NULL),
(2, 5, 5, NULL, NULL),
(3, 6, 6, NULL, NULL),
(4, 7, 1, NULL, NULL),
(5, 10, 2, '2026-05-12 00:36:37', '2026-05-12 00:36:37'),
(6, 11, 4, '2026-05-12 00:39:17', '2026-05-12 00:39:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_05_05_204200_create_personas_table', 1),
(5, '2026_05_05_204200_create_usuarios_table', 1),
(6, '2026_05_05_204201_create_categoria_tickets_table', 1),
(7, '2026_05_05_204201_create_tickets_table', 1),
(8, '2026_05_05_213035_create_areas_table', 1),
(9, '2026_05_05_213035_create_roles_table', 1),
(10, '2026_05_05_213036_create_encargados_area_table', 1),
(11, '2026_05_05_213036_create_notificacions_table', 1),
(12, '2026_05_05_213036_create_usuario_roles_table', 1),
(13, '2026_05_05_213037_add_area_id_to_categorias_ticket_table', 1),
(14, '2026_05_11_204518_add_archivado_to_tickets_table', 2),
(15, '2026_05_11_215637_add_debe_cambiar_password_to_usuarios_table', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_id` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `leido` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `usuario_id`, `ticket_id`, `titulo`, `mensaje`, `leido`, `created_at`, `updated_at`) VALUES
(1, 4, 2, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0002 para el área Redes e infraestructura', 1, '2026-05-06 05:16:49', '2026-05-06 05:17:49'),
(2, 5, 3, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0003 para el área CPD / Datacenter', 1, '2026-05-06 06:37:28', '2026-05-06 20:09:21'),
(3, 4, 4, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0004 para el área Redes e infraestructura', 0, '2026-05-06 17:06:26', '2026-05-06 17:06:26'),
(4, 5, 5, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0005 para el área CPD / Datacenter', 1, '2026-05-06 17:10:59', '2026-05-06 20:27:31'),
(5, 5, 6, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0006 para el área CPD / Datacenter', 1, '2026-05-06 17:16:18', '2026-05-11 20:32:29'),
(6, 5, 7, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0007 para el área CPD / Datacenter', 1, '2026-05-06 17:22:51', '2026-05-06 17:28:44'),
(7, 5, 8, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0008 para el área CPD / Datacenter', 1, '2026-05-06 17:24:22', '2026-05-06 17:28:35'),
(8, 5, 9, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0009 para el área CPD / Datacenter', 1, '2026-05-06 20:05:47', '2026-05-06 20:06:20'),
(9, 5, 10, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0010 para el área CPD / Datacenter', 1, '2026-05-06 20:08:35', '2026-05-06 20:27:35'),
(10, 5, 11, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0011 para el área CPD / Datacenter', 1, '2026-05-08 00:40:15', '2026-05-11 20:32:43'),
(11, 7, 12, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0012 para el área Mantenimiento / Soporte técnico', 0, '2026-05-11 17:39:20', '2026-05-11 17:39:20'),
(12, 5, 13, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0013 para el área CPD / Datacenter', 1, '2026-05-12 01:23:27', '2026-05-12 01:23:49'),
(13, 5, 14, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0014 para el área CPD / Datacenter', 1, '2026-05-12 01:25:42', '2026-05-12 01:26:34'),
(14, 5, 15, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0015 para el área CPD / Datacenter', 1, '2026-05-12 01:42:54', '2026-05-12 01:51:16'),
(15, 5, 16, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0016 para el área CPD / Datacenter', 1, '2026-05-12 01:45:35', '2026-05-12 01:51:11'),
(16, 7, 17, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0017 para el área Mantenimiento / Soporte técnico', 0, '2026-05-12 01:48:08', '2026-05-12 01:48:08'),
(17, 4, 18, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0018 para el área Redes e infraestructura', 0, '2026-05-12 01:49:59', '2026-05-12 01:49:59'),
(18, 7, 19, 'Nuevo ticket recibido', 'Se creó el ticket TIC-2026-0019 para el área Mantenimiento / Soporte técnico', 0, '2026-05-12 04:05:43', '2026-05-12 04:05:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personas`
--

CREATE TABLE `personas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ci` varchar(255) NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `cargo` varchar(255) DEFAULT NULL,
  `correo_institucional` varchar(255) NOT NULL,
  `carrera_unidad` varchar(255) DEFAULT NULL,
  `celular` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personas`
--

INSERT INTO `personas` (`id`, `ci`, `nombres`, `apellidos`, `cargo`, `correo_institucional`, `carrera_unidad`, `celular`, `created_at`, `updated_at`) VALUES
(1, '1234567', 'Juan Carlos', 'Mamani Flores', 'Estudiante', 'juan.mamani@utic.edu.bo', 'Ingeniería de Sistemas', '76543210', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(2, '7654321', 'Maria Elena', 'Quispe Rojas', 'Docente', 'maria.quispe@utic.edu.bo', 'Administración', '71234567', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(3, '9000001', 'Administrador', 'Sistema', 'Administrador', 'admin@utic.edu.bo', 'Administración', '70000001', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(4, '9000002', 'Encargado', 'Redes', 'Encargado de área', 'redes@utic.edu.bo', 'Redes e infraestructura', '70000000', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(5, '9000003', 'Encargado', 'CPD', 'Encargado de área', 'cpd@utic.edu.bo', 'CPD / Datacenter', '70000000', '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(6, '9000004', 'Encargado', 'DBA', 'Encargado de área', 'dba@utic.edu.bo', 'DBA', '70000000', '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(7, '9000005', 'Encargado', 'Soporte', 'Encargado de área', 'soporte@utic.edu.bo', 'Mantenimiento / Soporte técnico', '70000000', '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(8, '9000006', 'Encargado', 'Software', 'Encargado de área', 'software@utic.edu.bo', 'Proyectos y desarrollo de software', '70000006', '2026-05-12 00:31:48', '2026-05-12 00:31:48'),
(9, '9000007', 'Encargado', 'Accesos', 'Encargado de área', 'accesos@utic.edu.bo', 'Soporte y problemas de acceso', '70000007', '2026-05-12 00:37:37', '2026-05-12 00:37:37'),
(10, '9000008', 'Administrador', 'Soporte', 'Administrador', 'admin.soporte@utic.edu.bo', 'Administración', '70000008', '2026-05-12 00:43:06', '2026-05-12 00:43:06'),
(11, '9000009', 'Administrador', 'Tickets', 'Administrador', 'admin.tickets@utic.edu.bo', 'Administración', '70000009', '2026-05-12 00:46:06', '2026-05-12 00:46:06'),
(12, '9000010', 'Administrador', 'General', 'Administrador', 'admin.general@utic.edu.bo', 'Administración', '70000010', '2026-05-12 00:48:13', '2026-05-12 00:48:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'usuario', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(2, 'encargado', '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(3, 'administrador', '2026-05-06 04:46:06', '2026-05-06 04:46:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Ejue28sr85IPpgAh47czUtqQDPzeFD3CsXk1VwRm', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 'YTo3OntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjY6Il90b2tlbiI7czo0MDoienRscURETTFDTzB5THFLVTFDMzdKWGIxcU01SDk1ZVh5WlI5TEwzbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9lbmNhcmdhZG8vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE5OiJlbmNhcmdhZG8uZGFzaGJvYXJkIjt9czoxMDoidXN1YXJpb19pZCI7aTo1O3M6MTA6InBlcnNvbmFfaWQiO2k6NTtzOjE1OiJub21icmVfY29tcGxldG8iO3M6MTM6IkVuY2FyZ2FkbyBDUEQiO3M6NToicm9sZXMiO2E6MTp7aTowO3M6OToiZW5jYXJnYWRvIjt9fQ==', 1778629868),
('JLeNerrnDNCPO3VaWpp19TsMTkPn9Eaoe8m20G6G', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjY6Il90b2tlbiI7czo0MDoiWXpyM0VFZHZrUWh0NkhWWVFXcFNrc050d05ZejhueEZQWmNaR3JEeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9lbmNhcmdhZG8vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE5OiJlbmNhcmdhZG8uZGFzaGJvYXJkIjt9czoxMDoidXN1YXJpb19pZCI7aToxMDtzOjEwOiJwZXJzb25hX2lkIjtpOjg7czoxNToibm9tYnJlX2NvbXBsZXRvIjtzOjE4OiJFbmNhcmdhZG8gU29mdHdhcmUiO3M6NToicm9sZXMiO2E6MTp7aTowO3M6OToiZW5jYXJnYWRvIjt9fQ==', 1778547566);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero_ticket` varchar(255) NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `categoria_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('en_proceso','arreglado','terminado') NOT NULL DEFAULT 'en_proceso',
  `archivado` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tickets`
--

INSERT INTO `tickets` (`id`, `numero_ticket`, `persona_id`, `categoria_ticket_id`, `descripcion`, `estado`, `archivado`, `created_at`, `updated_at`) VALUES
(1, 'TIC-2026-0001', 1, 3, 'mi cable se rompio', 'arreglado', 0, '2026-05-06 05:03:33', '2026-05-06 05:04:35'),
(2, 'TIC-2026-0002', 1, 3, 'Mi inter se fue', 'en_proceso', 0, '2026-05-06 05:16:49', '2026-05-06 05:16:49'),
(3, 'TIC-2026-0003', 1, 5, 'mi red esta mal', 'en_proceso', 0, '2026-05-06 06:37:28', '2026-05-06 06:37:28'),
(4, 'TIC-2026-0004', 1, 3, 'se frego mi cable', 'en_proceso', 0, '2026-05-06 17:06:26', '2026-05-06 17:06:26'),
(5, 'TIC-2026-0005', 1, 5, 'se cayo el servicio', 'en_proceso', 0, '2026-05-06 17:10:59', '2026-05-06 17:10:59'),
(6, 'TIC-2026-0006', 1, 5, 'mi red se fue', 'en_proceso', 0, '2026-05-06 17:16:18', '2026-05-06 17:16:18'),
(7, 'TIC-2026-0007', 1, 5, 'no da mi wifi', 'arreglado', 0, '2026-05-06 17:22:51', '2026-05-06 20:01:56'),
(8, 'TIC-2026-0008', 5, 5, 'se frego mi lap', 'arreglado', 0, '2026-05-06 17:24:22', '2026-05-12 00:17:39'),
(9, 'TIC-2026-0009', 1, 5, 'MI RED SE CAYO', 'en_proceso', 0, '2026-05-06 20:05:47', '2026-05-06 20:05:47'),
(10, 'TIC-2026-0010', 1, 5, 'hola como estas', 'arreglado', 0, '2026-05-06 20:08:35', '2026-05-12 00:17:28'),
(11, 'TIC-2026-0011', 1, 5, 'se aruino mi red', 'en_proceso', 0, '2026-05-08 00:40:15', '2026-05-12 01:22:39'),
(12, 'TIC-2026-0012', 1, 1, 'mi compu se frego', 'arreglado', 0, '2026-05-11 17:39:20', '2026-05-12 01:19:14'),
(13, 'TIC-2026-0013', 1, 5, 'que pasoo por que tanto', 'en_proceso', 0, '2026-05-12 01:23:27', '2026-05-12 01:23:27'),
(14, 'TIC-2026-0014', 1, 5, 'hhjhjh        gffgfgrtr', 'en_proceso', 0, '2026-05-12 01:25:42', '2026-05-12 01:42:11'),
(15, 'TIC-2026-0015', 1, 5, 'amigo que hacesss', 'en_proceso', 0, '2026-05-12 01:42:54', '2026-05-12 01:42:54'),
(16, 'TIC-2026-0016', 1, 5, 'amigo por que tomas tanto', 'en_proceso', 0, '2026-05-12 01:45:35', '2026-05-12 01:45:35'),
(17, 'TIC-2026-0017', 5, 1, 'holaaaaaaaaaaaaaaaaaa', 'en_proceso', 0, '2026-05-12 01:48:08', '2026-05-12 01:48:08'),
(18, 'TIC-2026-0018', 5, 3, 'jjjjjjjjjjjjjjjjjjjjjjjjjjjjjj', 'en_proceso', 0, '2026-05-12 01:49:59', '2026-05-12 01:49:59'),
(19, 'TIC-2026-0019', 1, 1, 'que paso carnalll', 'en_proceso', 0, '2026-05-12 04:05:43', '2026-05-12 04:05:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `persona_id` bigint(20) UNSIGNED NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `debe_cambiar_password` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `persona_id`, `usuario`, `password`, `debe_cambiar_password`, `created_at`, `updated_at`) VALUES
(1, 1, 'juan.mamani', '$2y$12$Zh2Q4h4a5puoD/UjTTm7lusJTd19NzEiliCTNBp27d1Y54t.oGDbS', 0, '2026-05-06 04:46:06', '2026-05-12 03:59:55'),
(2, 2, 'maria.quispe', '$2y$12$7q0xE7mv1cJW6HcZYTWrMO7JlNgS7iE30.Pk3KwvX7M6AQamJp.va', 1, '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(3, 3, 'admin.sistema', '$2y$12$NXoPSXaHPanrQRGhK4vzsOZB5PwOQtgZkYK/VK6HYxt63eQ3BXwM6', 0, '2026-05-06 04:46:06', '2026-05-06 04:46:06'),
(4, 4, 'encargado.redes', '$2y$12$qMgpDQRLSAPTA8crn3Hile3wEt2/tO6E1d4f17zFgKwFxabURwUn.', 0, '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(5, 5, 'encargado.cpd', '$2y$12$BZZw1LHkA5Qjn81LwgH/AONh.WHvEivUFA0rA7WFrtkHrSqTec2cm', 0, '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(6, 6, 'encargado.dba', '$2y$12$eL3pOf6FYIaaYzwkQ9MARupZ6hRz5NmPqg9MKwholwMseT8eAPyxS', 0, '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(7, 7, 'encargado.soporte', '$2y$12$h3LmgppioiK5YiR1wesr4.C6WKB8MhaaXo5OVDh3r/NscxLVndj2G', 0, '2026-05-06 04:46:07', '2026-05-06 04:46:07'),
(10, 8, 'encargado.software', '$2y$12$WKjlzrif/.sNP/xMJaPgGO.l3Y1zsRvqs/zZ3DDPadWeY.iEGZwEq', 0, '2026-05-12 00:34:56', '2026-05-12 04:59:06'),
(11, 9, 'encargado.accesos', '$2y$12$/VauJBSjnTB0MTUsX9XvtexGj9pEv53Hpxpzs.hontgAuw5qfZwe.', 0, '2026-05-12 00:38:15', '2026-05-12 04:59:07'),
(12, 10, 'admin.soporte', '$2y$12$l5hphHw2O5jXhzA/YZ1/CuH/6xYfPiaVQR0tR67BL1cR2ghXLxQQq', 0, '2026-05-12 00:44:35', '2026-05-12 04:57:37'),
(13, 11, 'admin.tickets', '$2y$12$ROqUFK6/zji8KRJ4o6Sc.eKdatZXUMscsVcv/ONkkTqIldwAWFo1K', 0, '2026-05-12 00:46:38', '2026-05-12 04:59:06'),
(14, 12, 'admin.general', '$2y$12$3Wd9IqqgX.UwI1nfSFnDGe/ckW9RYFmQxjpi428U74BX83pHEhAU2', 0, '2026-05-12 00:48:54', '2026-05-12 04:59:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_roles`
--

CREATE TABLE `usuario_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `rol_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario_roles`
--

INSERT INTO `usuario_roles` (`id`, `usuario_id`, `rol_id`, `created_at`, `updated_at`) VALUES
(1, 3, 3, NULL, NULL),
(2, 4, 2, NULL, NULL),
(3, 5, 2, NULL, NULL),
(4, 6, 2, NULL, NULL),
(5, 7, 2, NULL, NULL),
(6, 10, 2, '2026-05-12 00:35:48', '2026-05-12 00:35:48'),
(7, 11, 2, '2026-05-12 00:38:47', '2026-05-12 00:38:47'),
(8, 12, 3, '2026-05-12 00:45:29', '2026-05-12 00:45:29'),
(9, 13, 3, '2026-05-12 00:47:39', '2026-05-12 00:47:39'),
(10, 14, 3, '2026-05-12 00:49:23', '2026-05-12 00:49:23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `categorias_ticket`
--
ALTER TABLE `categorias_ticket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorias_ticket_area_id_foreign` (`area_id`);

--
-- Indices de la tabla `encargados_area`
--
ALTER TABLE `encargados_area`
  ADD PRIMARY KEY (`id`),
  ADD KEY `encargados_area_usuario_id_foreign` (`usuario_id`),
  ADD KEY `encargados_area_area_id_foreign` (`area_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notificaciones_usuario_id_foreign` (`usuario_id`),
  ADD KEY `notificaciones_ticket_id_foreign` (`ticket_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personas_ci_unique` (`ci`),
  ADD UNIQUE KEY `personas_correo_institucional_unique` (`correo_institucional`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_nombre_unique` (`nombre`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_numero_ticket_unique` (`numero_ticket`),
  ADD KEY `tickets_persona_id_foreign` (`persona_id`),
  ADD KEY `tickets_categoria_ticket_id_foreign` (`categoria_ticket_id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuarios_usuario_unique` (`usuario`),
  ADD KEY `usuarios_persona_id_foreign` (`persona_id`);

--
-- Indices de la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_roles_usuario_id_foreign` (`usuario_id`),
  ADD KEY `usuario_roles_rol_id_foreign` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas`
--
ALTER TABLE `areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `categorias_ticket`
--
ALTER TABLE `categorias_ticket`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `encargados_area`
--
ALTER TABLE `encargados_area`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `categorias_ticket`
--
ALTER TABLE `categorias_ticket`
  ADD CONSTRAINT `categorias_ticket_area_id_foreign` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `encargados_area`
--
ALTER TABLE `encargados_area`
  ADD CONSTRAINT `encargados_area_area_id_foreign` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `encargados_area_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD CONSTRAINT `notificaciones_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notificaciones_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_categoria_ticket_id_foreign` FOREIGN KEY (`categoria_ticket_id`) REFERENCES `categorias_ticket` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_persona_id_foreign` FOREIGN KEY (`persona_id`) REFERENCES `personas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_roles`
--
ALTER TABLE `usuario_roles`
  ADD CONSTRAINT `usuario_roles_rol_id_foreign` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `usuario_roles_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
