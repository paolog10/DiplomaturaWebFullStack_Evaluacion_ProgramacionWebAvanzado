-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-01-2022 a las 12:38:47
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
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `usuario` varchar(15) NOT NULL,
  `clave` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`nombre`, `apellido`, `email`, `usuario`, `clave`) VALUES
('Roberto', 'Capello', 'betocapello@hotmail.com', 'betocapello10', '$2y$04$2koyAqL3Su1yRtKU42qUuesCCu/jM3bV0u0csee/TDevFzRkckr9e'),
('María del Carmen', 'Cravero', 'maricravero@gmail.com', 'mari53', '$2y$04$DIFlbJ113cmv/kG2BpyFuO5954uTe5S8govBb4pEdCGwsPe6gEbsK'),
('María del Carmen', 'Cravero', 'mari@cravero.com', 'maricravero', '$2y$04$7QW.3xwrHp4V5mjP3RXOOuZ0pAdghHL5XpBJcfN7SRNLmnnEtjUKC'),
('paologamarra10', 'Gamarra', 'paologamarra10@gmail.com', 'paologamarra10', '$2y$04$hYNNHdL6Zq10/wkoj5YIkO8mmHFGIRUEzYW/TMH.k7lQPudzb7zRC'),
('René', 'Gamarra', 'rene1949@gmail.com', 'rene1949', '$2y$04$SOugLADq96H2FjJbCrkvcuhKWh1Jlne03E745yFYZL/Jl/I3AxQXa');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
