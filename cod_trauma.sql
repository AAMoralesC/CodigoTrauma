-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-10-2023 a las 02:45:01
-- Versión del servidor: 10.4.25-MariaDB
-- Versión de PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `cod_trauma`
--
CREATE DATABASE IF NOT EXISTS `cod_trauma` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cod_trauma`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alerta`
--

DROP TABLE IF EXISTS `alerta`;
CREATE TABLE `alerta` (
  `id_alerta` int(11) NOT NULL,
  `id_emergencia` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

DROP TABLE IF EXISTS `cargo`;
CREATE TABLE `cargo` (
  `id_cargo` int(11) NOT NULL,
  `nombre_cargo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`id_cargo`, `nombre_cargo`) VALUES
(1, 'Administrador'),
(2, 'Medico'),
(3, 'Paramédico'),
(4, 'Enfermera'),
(5, 'Cirujano'),
(6, 'Reanimador'),
(7, 'Categorizador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conformacion_turno`
--

DROP TABLE IF EXISTS `conformacion_turno`;
CREATE TABLE `conformacion_turno` (
  `id_usuario` int(11) NOT NULL,
  `id_turno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `conformacion_turno`
--

INSERT INTO `conformacion_turno` (`id_usuario`, `id_turno`) VALUES
(1, 1),
(2, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `emergencia`
--

DROP TABLE IF EXISTS `emergencia`;
CREATE TABLE `emergencia` (
  `id_emergencia` int(11) NOT NULL,
  `descripcion_emergencia` varchar(100) NOT NULL,
  `fecha_emergencia` datetime NOT NULL,
  `nivel_emergencia` varchar(20) NOT NULL,
  `cant_pacientes` int(11) NOT NULL,
  `id_tipo_emergencia` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `emergencia`
--

INSERT INTO `emergencia` (`id_emergencia`, `descripcion_emergencia`, `fecha_emergencia`, `nivel_emergencia`, `cant_pacientes`, `id_tipo_emergencia`, `id_usuario`) VALUES
(7, 'aaaa', '2023-10-17 21:10:17', 'C1-Grave', 1, 10, 1),
(8, 'descripcion', '2023-10-17 21:33:34', 'C1-Grave', 10, 19, 2),
(9, 'aaa', '2023-10-17 21:34:47', 'C4-Leve', 10, 10, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidad`
--

DROP TABLE IF EXISTS `especialidad`;
CREATE TABLE `especialidad` (
  `id_especialidad` int(11) NOT NULL,
  `nombre_especialidad` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `especialidad`
--

INSERT INTO `especialidad` (`id_especialidad`, `nombre_especialidad`) VALUES
(1, 'Administrador'),
(2, 'Categorizador'),
(3, 'Enfermero'),
(4, 'Traumatologo'),
(5, 'Cardiologo'),
(6, 'Neurologo'),
(7, 'Ginecologo'),
(8, 'Pediatra'),
(9, 'Cirujano'),
(10, 'Anestesiologo'),
(12, 'Medico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_emergencia`
--

DROP TABLE IF EXISTS `tipo_emergencia`;
CREATE TABLE `tipo_emergencia` (
  `id_tipo_emergencia` int(11) NOT NULL,
  `nombre_emergencia` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tipo_emergencia`
--

INSERT INTO `tipo_emergencia` (`id_tipo_emergencia`, `nombre_emergencia`) VALUES
(1, 'Infarto de miocardio'),
(2, 'Accidente cerebrovascular (ACV)'),
(3, 'Convulsiones'),
(4, 'Traumatismo craneoencefálico'),
(5, 'Fracturas de huesos'),
(6, 'Quemaduras graves'),
(7, 'Asma grave'),
(8, 'Neumonía grave'),
(9, 'Hemorragia cerebral'),
(10, 'Aborto espontáneo'),
(11, 'Fiebre alta en niños'),
(12, 'Intentos de suicidio'),
(13, 'Sepsisemia'),
(14, 'Envenenamiento por sustancias químicas'),
(15, 'Apendicitis aguda'),
(16, 'Accidente de Tráfico'),
(17, 'Quemaduras leves'),
(18, 'Intoxicación Alimentaria'),
(19, 'Envenenamiento');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turno`
--

DROP TABLE IF EXISTS `turno`;
CREATE TABLE `turno` (
  `id_turno` int(11) NOT NULL,
  `tipo_turno` varchar(20) NOT NULL,
  `horario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `turno`
--

INSERT INTO `turno` (`id_turno`, `tipo_turno`, `horario`) VALUES
(1, 'dia', 8),
(2, 'noche', 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `rut` varchar(12) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidoP` varchar(50) NOT NULL,
  `apellidoM` varchar(50) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telefono` int(11) NOT NULL,
  `id_especialidad` int(11) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `clave` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `rut`, `nombre`, `apellidoP`, `apellidoM`, `direccion`, `email`, `telefono`, `id_especialidad`, `id_cargo`, `clave`) VALUES
(1, '17081680-3', 'Admin', 'Toledo', 'Farias', 'Almirante lynch', 'jc.toledof@gmail.com', 950416713, 1, 1, 'd490b20658b98b892cc9760ce9a4a9a7'),
(2, '20604944-8', 'Categorizador', '1', '', 'los lagos', 'morales@morales.cl', 2147483647, 1, 7, 'd490b20658b98b892cc9760ce9a4a9a7'),
(4, '22222222-2', 'Sampa', 'Teeste', '', 'aaaa', 'aaa@aa.cl', 65464564, 1, 7, '6169972aaf63b94630771424a3e48303');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alerta`
--
ALTER TABLE `alerta`
  ADD PRIMARY KEY (`id_alerta`);

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id_cargo`);

--
-- Indices de la tabla `emergencia`
--
ALTER TABLE `emergencia`
  ADD PRIMARY KEY (`id_emergencia`);

--
-- Indices de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  ADD PRIMARY KEY (`id_especialidad`);

--
-- Indices de la tabla `tipo_emergencia`
--
ALTER TABLE `tipo_emergencia`
  ADD PRIMARY KEY (`id_tipo_emergencia`);

--
-- Indices de la tabla `turno`
--
ALTER TABLE `turno`
  ADD PRIMARY KEY (`id_turno`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alerta`
--
ALTER TABLE `alerta`
  MODIFY `id_alerta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `emergencia`
--
ALTER TABLE `emergencia`
  MODIFY `id_emergencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  MODIFY `id_especialidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tipo_emergencia`
--
ALTER TABLE `tipo_emergencia`
  MODIFY `id_tipo_emergencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `turno`
--
ALTER TABLE `turno`
  MODIFY `id_turno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
