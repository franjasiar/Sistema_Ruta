-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-07-2025 a las 21:49:55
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
-- Base de datos: `juridico`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_fuentes`
--

CREATE TABLE `tbl_fuentes` (
  `Fuente de Información` varchar(50) NOT NULL,
  `Otra Fuente` varchar(50) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Nombre Identitario` varchar(50) NOT NULL,
  `Número de Identificación` int(50) NOT NULL,
  `Género` varchar(50) NOT NULL,
  `Otro Género` varchar(50) NOT NULL,
  `Sexo` varchar(50) NOT NULL,
  `Otro sexo` varchar(50) NOT NULL,
  `Dirección` varchar(50) NOT NULL,
  `Comuna` varchar(50) NOT NULL,
  `Número de Contacto` int(50) NOT NULL,
  `Correo` varchar(50) NOT NULL,
  `Grupo Étnico` varchar(50) NOT NULL,
  `Descripción Grupo Étnico` varchar(50) NOT NULL,
  `Discapacidad` varchar(50) NOT NULL,
  `Descripción Discapacidad` varchar(50) NOT NULL,
  `Victima del Conflicto` varchar(50) NOT NULL,
  `RUV` varchar(50) NOT NULL,
  `Situación de Riesgo` varchar(50) NOT NULL,
  `Descripción Situación` varchar(50) NOT NULL,
  `Fecha del Hecho` varchar(50) NOT NULL,
  `Materialización Riesgo` varchar(50) NOT NULL,
  `Descripción Materialización Riesgo` varchar(50) NOT NULL,
  `Autores` varchar(50) NOT NULL,
  `Otros Autores` varchar(50) NOT NULL,
  `Presencia en Territorio` varchar(50) NOT NULL,
  `Hechos` varchar(50) NOT NULL,
  `Remisión Caso` varchar(50) NOT NULL,
  `Entidad - Remisión` varchar(50) NOT NULL,
  `Otra Entidad` varchar(50) NOT NULL,
  `Descripción Anexos` varchar(50) NOT NULL,
  `Anexos` blob NOT NULL,
  `Nombre de Quien Reporta` varchar(50) NOT NULL,
  `Nombre Organización` varchar(50) NOT NULL,
  `Razón Social` varchar(50) NOT NULL,
  `Personería Juridica` varchar(50) NOT NULL,
  `NIT` varchar(50) NOT NULL,
  `Dirección Organización` varchar(50) NOT NULL,
  `Comuna Organización` varchar(50) NOT NULL,
  `Contacto Organización` int(50) NOT NULL,
  `Correo Organización` varchar(50) NOT NULL,
  `Id_Fuente` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tbl_fuentes`
--

INSERT INTO `tbl_fuentes` (`Fuente de Información`, `Otra Fuente`, `Nombre`, `Nombre Identitario`, `Número de Identificación`, `Género`, `Otro Género`, `Sexo`, `Otro sexo`, `Dirección`, `Comuna`, `Número de Contacto`, `Correo`, `Grupo Étnico`, `Descripción Grupo Étnico`, `Discapacidad`, `Descripción Discapacidad`, `Victima del Conflicto`, `RUV`, `Situación de Riesgo`, `Descripción Situación`, `Fecha del Hecho`, `Materialización Riesgo`, `Descripción Materialización Riesgo`, `Autores`, `Otros Autores`, `Presencia en Territorio`, `Hechos`, `Remisión Caso`, `Entidad - Remisión`, `Otra Entidad`, `Descripción Anexos`, `Anexos`, `Nombre de Quien Reporta`, `Nombre Organización`, `Razón Social`, `Personería Juridica`, `NIT`, `Dirección Organización`, `Comuna Organización`, `Contacto Organización`, `Correo Organización`, `Id_Fuente`) VALUES
('Mesa de trabajo', 'sssssssssssss', 'francisco', '', 2147483647, 'Femenino', 'prueba50', 'Femenino', 'prueba', 'dddddddddddd', '14', 0, 'fararara@gmail.com', 'SI', '', '', '', '', '', '', '', 'sasasasa', '', '', '', '', '', 'saasasasa', '', '', '', 'sasasasa', '', '', '', '', '', '', '', '', 0, '', 6),
('Llamada', 'sssssssssssss', 'prueba', '', 12345, 'Masculino', 'prueba50', 'Masculino', 'prueba', 'dddddddddddd', '17', 0, 'abogadazaibolanos@gmail.com', 'SI', 'afrodescendiente', '', '', '', '', '', '', '26162', '', '', '', '', '', 'sasasa', '', '', '', 'sasasas', '', '', '', '', '', '', '', '', 0, '', 7),
('Llamada', 'sssssssssssss', 'prueba', '', 12345, 'Masculino', 'prueba50', 'Masculino', 'prueba', 'dddddddddddd', '17', 0, 'abogadazaibolanos@gmail.com', 'SI', 'afrodescendiente', '', '', '', '', '', '', '26162', '', '', '', '', '', 'sasasa', '', '', '', 'sasasas', '', '', '', '', '', '', '', '', 0, '', 8),
('Correo Electrónico', 'sssssssssssss', 'sasasasa', '', 2147483647, '', '', '', '', '', '', 0, 'fararara@gmail.com', '', '', '', '', '', '', '', '', 'sasasa', '', '', '', '', '', 'sasasasa', '', '', '', 'sasasasasa', '', '', '', '', '', '', '', '', 0, '', 9),
('Correo Electrónico', 'sssssssssssss', 'sasasasa', '', 2147483647, '', '', '', '', '', '', 0, 'fararara@gmail.com', '', '', '', '', '', '', '', '', 'sasasa', '', '', '', '', '', 'sasasasa', '', '', '', 'sasasasasa', '', '', '', '', '', '', '', '', 0, '', 10),
('Llamada', 'N/A', 'N/A', 'N/A', 222222, 'Otro', 'N/A', '', 'N/A', 'N/A', '6', 0, 'aaa@com', 'SI', 'N/A', 'NO', 'Intelectual', 'SI', '22222', 'Asesinato', 'N/A', 'N/A', 'Escrita', 'N/A', 'FFMM', 'N/A', 'NO', 'N/A', 'NO', 'Fiscalía General de la Nación', 'N/A', 'N/A', 0x747265696e74612e706466, 'N/A', 'N/A', 'N/A', 'NO', 'N/A', 'N/A', 'La Elvira', 0, 'N/A', 11);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tbl_fuentes`
--
ALTER TABLE `tbl_fuentes`
  ADD PRIMARY KEY (`Id_Fuente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tbl_fuentes`
--
ALTER TABLE `tbl_fuentes`
  MODIFY `Id_Fuente` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
