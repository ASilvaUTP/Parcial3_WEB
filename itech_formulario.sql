-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2025 a las 17:21:16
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
-- Base de datos: `itech_formulario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas_interes`
--

CREATE TABLE `areas_interes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `areas_interes`
--

INSERT INTO `areas_interes` (`id`, `nombre`, `descripcion`, `created_at`) VALUES
(1, 'Inteligencia Artificial', 'Machine Learning, Deep Learning, NLP', '2025-11-14 15:07:18'),
(2, 'Desarrollo Web', 'Frontend, Backend, Full Stack', '2025-11-14 15:07:18'),
(3, 'Desarrollo Móvil', 'iOS, Android, React Native', '2025-11-14 15:07:18'),
(4, 'Ciberseguridad', 'Seguridad informática, ethical hacking', '2025-11-14 15:07:18'),
(5, 'Data Science', 'Análisis de datos, Big Data', '2025-11-14 15:07:18'),
(6, 'Cloud Computing', 'AWS, Azure, Google Cloud', '2025-11-14 15:07:18'),
(7, 'Blockchain', 'Criptomonedas, contratos inteligentes', '2025-11-14 15:07:18'),
(8, 'IoT', 'Internet de las cosas, dispositivos conectados', '2025-11-14 15:07:18'),
(9, 'DevOps', 'CI/CD, contenedores, automatización', '2025-11-14 15:07:18'),
(10, 'UI/UX Design', 'Diseño de interfaces y experiencia de usuario', '2025-11-14 15:07:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `sexo` enum('M','F','Otro') NOT NULL,
  `pais_residencia_id` int(11) NOT NULL,
  `nacionalidad_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `celular` varchar(20) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_formulario` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `nombre`, `apellido`, `edad`, `sexo`, `pais_residencia_id`, `nacionalidad_id`, `email`, `celular`, `observaciones`, `fecha_formulario`, `created_at`, `updated_at`) VALUES
(1, 'Alejandro', 'Silva', 20, 'M', 12, 11, 'alejandro.silva@utp.ac.pa', '+507 6590-3084', 'No conozco bien cuando será', '2025-11-14', '2025-11-14 15:30:21', '2025-11-14 15:30:21'),
(2, 'Alejandro', 'Silva', 20, 'M', 12, 11, 'pepe@gmail.com', '', 'Habrá comida?', '2025-11-14', '2025-11-14 15:36:14', '2025-11-14 15:36:14'),
(3, 'Juanito', 'Alimaña', 43, 'M', 4, 12, 'juan@gmail.com', '+507 6239-1923', 'pruebita', '2025-11-14', '2025-11-14 16:00:54', '2025-11-14 16:00:54'),
(4, 'Pepito', 'Perez', 40, 'M', 2, 6, 'pepito@hotmail.com', '', 'excelente', '2025-11-14', '2025-11-14 16:11:46', '2025-11-14 16:11:46'),
(5, 'Alejandro', 'Silva', 50, 'M', 3, 5, 'juan29@gmail.com', '', 'muy bien', '2025-11-14', '2025-11-14 16:15:06', '2025-11-14 16:15:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripcion_areas_interes`
--

CREATE TABLE `inscripcion_areas_interes` (
  `id` int(11) NOT NULL,
  `inscripcion_id` int(11) NOT NULL,
  `area_interes_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inscripcion_areas_interes`
--

INSERT INTO `inscripcion_areas_interes` (`id`, `inscripcion_id`, `area_interes_id`, `created_at`) VALUES
(1, 1, 7, '2025-11-14 15:30:21'),
(2, 1, 5, '2025-11-14 15:30:21'),
(3, 2, 3, '2025-11-14 15:36:14'),
(4, 2, 10, '2025-11-14 15:36:14'),
(5, 3, 7, '2025-11-14 16:00:54'),
(6, 3, 2, '2025-11-14 16:00:54'),
(7, 3, 1, '2025-11-14 16:00:54'),
(8, 4, 3, '2025-11-14 16:11:46'),
(9, 4, 1, '2025-11-14 16:11:46'),
(10, 5, 7, '2025-11-14 16:15:06'),
(11, 5, 3, '2025-11-14 16:15:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paises`
--

CREATE TABLE `paises` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `codigo` varchar(3) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `paises`
--

INSERT INTO `paises` (`id`, `nombre`, `codigo`, `created_at`) VALUES
(1, 'Argentina', 'ARG', '2025-11-14 15:07:17'),
(2, 'Brasil', 'BRA', '2025-11-14 15:07:17'),
(3, 'Chile', 'CHL', '2025-11-14 15:07:17'),
(4, 'Colombia', 'COL', '2025-11-14 15:07:17'),
(5, 'México', 'MEX', '2025-11-14 15:07:17'),
(6, 'Perú', 'PER', '2025-11-14 15:07:17'),
(7, 'España', 'ESP', '2025-11-14 15:07:17'),
(8, 'Estados Unidos', 'USA', '2025-11-14 15:07:17'),
(9, 'Uruguay', 'URY', '2025-11-14 15:07:17'),
(10, 'Paraguay', 'PRY', '2025-11-14 15:07:17'),
(11, 'Venezuela', 'VEN', '2025-11-14 15:07:17'),
(12, 'Panamá', 'PTY', '2025-11-14 15:29:11');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas_interes`
--
ALTER TABLE `areas_interes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `pais_residencia_id` (`pais_residencia_id`),
  ADD KEY `nacionalidad_id` (`nacionalidad_id`);

--
-- Indices de la tabla `inscripcion_areas_interes`
--
ALTER TABLE `inscripcion_areas_interes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_inscripcion_area` (`inscripcion_id`,`area_interes_id`),
  ADD KEY `area_interes_id` (`area_interes_id`);

--
-- Indices de la tabla `paises`
--
ALTER TABLE `paises`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas_interes`
--
ALTER TABLE `areas_interes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `inscripcion_areas_interes`
--
ALTER TABLE `inscripcion_areas_interes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `paises`
--
ALTER TABLE `paises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`pais_residencia_id`) REFERENCES `paises` (`id`),
  ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`nacionalidad_id`) REFERENCES `paises` (`id`);

--
-- Filtros para la tabla `inscripcion_areas_interes`
--
ALTER TABLE `inscripcion_areas_interes`
  ADD CONSTRAINT `inscripcion_areas_interes_ibfk_1` FOREIGN KEY (`inscripcion_id`) REFERENCES `inscripciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripcion_areas_interes_ibfk_2` FOREIGN KEY (`area_interes_id`) REFERENCES `areas_interes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
