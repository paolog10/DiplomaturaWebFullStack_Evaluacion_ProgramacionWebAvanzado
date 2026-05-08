-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-12-2021 a las 13:20:24
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `phpavanzado`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(30) NOT NULL,
  `Apellido` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Consulta` varchar(800) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `consultas`
--

INSERT INTO `consultas` (`id`, `Nombre`, `Apellido`, `Email`, `Consulta`) VALUES
(1, '', '', '', ''),
(2, '', '', '', ''),
(3, 'Paolo', 'Gamarra', 'paolog10@gmail.com', 'prueba de carga de datos U5'),
(4, 'Natalia', 'Soto', 'natalias@hotmail.com', 'prueba de carga'),
(5, 'María Belén', 'Córdoba', 'beluc@gmail.com', 'Prueba de carga...'),
(6, 'María Paola', 'Gamarra', 'paolagamarra1982@hotmail.com', 'Prueba de carga de datos U5'),
(7, 'Beto', 'Capello', 'betocap19@gmail.com', 'Prueba de carga U5'),
(8, 'Soledad', 'Bocca', 'solebocca@hotmail.com', 'Prueba de carga U5'),
(9, 'Pilar ', 'López', 'pilarlopez@gmail.com', 'siogfwpigu'),
(10, 'jfhasuo', 'sdikghfsoigh', 'paolog10@hotmail.com', 'sudgheuirgheruagheru'),
(11, 'Paolo', 'Gamarra', 'paolog10@gmail.com', 'dsufynhorty8ty485t6'),
(12, 'Franco', 'Cerutti', 'francoc@gmail.com', 'jsfhuurgh'),
(13, 'Gerado', 'Pratto', 'gerarpratto@gmail.com', 'jsfhuwiefgwugfw'),
(14, 'Maya', 'Socha', 'mayasocha@hotmail.com', 'sugfeurtveru'),
(15, 'Mauro', 'Fugiglando', 'mef@hotmail.com', 'Prueba de carga');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
