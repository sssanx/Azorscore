-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-08-2024 a las 16:14:51
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `regristro_usuario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autoevaluacion`
--

CREATE TABLE `autoevaluacion` (
  `matricula` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `programa_educativo_id` varchar(255) DEFAULT NULL,
  `acuerdos` int(11) NOT NULL,
  `comunicacion` int(11) NOT NULL,
  `respeto` int(11) NOT NULL,
  `trabajo` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `promedio_total` decimal(5,2) DEFAULT NULL,
  `porcentaje` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autoevaluacion`
--

INSERT INTO `autoevaluacion` (`matricula`, `nombre`, `programa_educativo_id`, `acuerdos`, `comunicacion`, `respeto`, `trabajo`, `fecha`, `promedio_total`, `porcentaje`) VALUES
('1111', 'Miguelon', '2', 10, 9, 10, 10, '2024-08-01 01:21:45', '9.75', NULL),
('2024', 'Isabela', '1', 10, 10, 9, 10, '2024-07-31 16:02:23', '9.75', NULL),
('2025', 'Miguelon', '2', 10, 10, 9, 10, '2024-07-26 19:03:18', '9.75', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `coevaluaciones`
--

CREATE TABLE `coevaluaciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `programa_educativo_id` int(11) DEFAULT NULL,
  `nombre_compa` varchar(100) DEFAULT NULL,
  `honesto` int(11) DEFAULT NULL,
  `responsable` int(11) DEFAULT NULL,
  `leal` int(11) DEFAULT NULL,
  `trabajado_en_equipo` int(11) DEFAULT NULL,
  `promedio_total` decimal(5,2) DEFAULT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `coevaluaciones`
--

INSERT INTO `coevaluaciones` (`id`, `nombre`, `programa_educativo_id`, `nombre_compa`, `honesto`, `responsable`, `leal`, `trabajado_en_equipo`, `promedio_total`, `fecha_envio`) VALUES
(6, 'Miguelon', 2, 'oscar peregrina', 9, 10, 10, 8, '9.25', '2024-07-25 19:30:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa_educativo`
--

CREATE TABLE `programa_educativo` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `programa_educativo`
--

INSERT INTO `programa_educativo` (`id`, `nombre`) VALUES
(1, 'TSU Sistemas Automotriz'),
(2, 'TSU Tecnología de la Información Área Desarrollo de Software'),
(3, 'TSU Procesos Alimentarios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `matricula` varchar(20) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sexo` varchar(6) NOT NULL,
  `programa_educativo_id` int(11) NOT NULL,
  `cuatrimestre` int(11) NOT NULL,
  `tipo_usuario` enum('estudiante','administrador') NOT NULL,
  `tiempo` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`matricula`, `nombre`, `password`, `email`, `sexo`, `programa_educativo_id`, `cuatrimestre`, `tipo_usuario`, `tiempo`) VALUES
('2024', 'Isabela', '12345S', 'isa22m@sks.com', 'mujer', 1, 6, 'estudiante', '2024-07-31 15:56:37'),
('6223110020', 'Miguel Angel Merino Espinosa', '12345A', 'lm@gmail.com', 'hombre', 2, 3, 'administrador', '2024-07-01 21:18:11');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autoevaluacion`
--
ALTER TABLE `autoevaluacion`
  ADD PRIMARY KEY (`matricula`);

--
-- Indices de la tabla `coevaluaciones`
--
ALTER TABLE `coevaluaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `programa_educativo`
--
ALTER TABLE `programa_educativo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`matricula`),
  ADD KEY `programa_educativo_id` (`programa_educativo_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `coevaluaciones`
--
ALTER TABLE `coevaluaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `programa_educativo`
--
ALTER TABLE `programa_educativo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`programa_educativo_id`) REFERENCES `programa_educativo` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
