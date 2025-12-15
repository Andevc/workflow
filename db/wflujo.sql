-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2025 a las 05:18:10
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
-- Base de datos: `wflujo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `flujo`
--

CREATE TABLE `flujo` (
  `codflujo` varchar(5) DEFAULT NULL,
  `codproceso` varchar(5) DEFAULT NULL,
  `cod_procesosiguiente` varchar(5) DEFAULT NULL,
  `rol` varchar(15) DEFAULT NULL,
  `pantalla` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `flujo`
--

INSERT INTO `flujo` (`codflujo`, `codproceso`, `cod_procesosiguiente`, `rol`, `pantalla`) VALUES
('F1', 'P1', 'P2', 'estudiante', 'inicio'),
('F1', 'P2', 'P3', 'estudiante', 'listado'),
('F1', 'P3', 'P4', 'estudiante', 'mencion'),
('F1', 'P4', NULL, 'kardex', 'fin'),
('F1', 'P5', 'P6', 'kardex', 'inicio'),
('F1', 'P6', 'P8', 'kardex', 'inicio'),
('F1', 'P7', 'P8', 'kardex', 'inicio'),
('F1', 'P7', 'P8', 'estudiante', 'inicio');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento`
--

CREATE TABLE `seguimiento` (
  `nrotramite` int(11) DEFAULT NULL,
  `flujo` varchar(3) DEFAULT NULL,
  `proceso` varchar(3) DEFAULT NULL,
  `fechainicio` datetime DEFAULT NULL,
  `fechafinal` datetime DEFAULT NULL,
  `usuario` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `seguimiento`
--

INSERT INTO `seguimiento` (`nrotramite`, `flujo`, `proceso`, `fechainicio`, `fechafinal`, `usuario`) VALUES
(10, 'F1', 'P2', '2025-11-24 12:01:00', '2025-11-26 12:01:00', 'msilva'),
(10, 'F1', 'P1', '2025-11-24 10:00:00', '2025-11-26 12:00:00', 'msilva'),
(10, 'F1', 'P2', '2025-11-26 12:01:00', NULL, 'kardex'),
(15, 'F1', 'P1', '2025-11-26 10:00:00', '2025-11-26 12:00:00', 'jperez'),
(15, 'F1', 'P2', '2025-11-26 12:01:00', NULL, 'jperez');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
