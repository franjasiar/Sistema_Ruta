-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-07-2025 a las 21:15:10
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
-- Estructura de tabla para la tabla `formulario`
--

CREATE TABLE `formulario` (
  `fecha_recepcion` date NOT NULL,
  `realizo_proceso` varchar(50) NOT NULL,
  `entidad` varchar(50) NOT NULL,
  `nombre_organizacion` varchar(50) NOT NULL,
  `razon_social` varchar(50) NOT NULL,
  `personeria_juridica` varchar(50) NOT NULL,
  `nit` varchar(50) NOT NULL,
  `correo_organizacion` varchar(50) NOT NULL,
  `direccion_organizacion` varchar(50) NOT NULL,
  `territorio` varchar(50) NOT NULL,
  `municipio_organizacion` varchar(11) NOT NULL,
  `departamento_organizacion` varchar(50) NOT NULL,
  `telefono_organizacion` varchar(50) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `nombre_identitario` varchar(50) NOT NULL,
  `numero_identificacion` int(11) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `otro_genero` varchar(50) NOT NULL,
  `sexo` varchar(50) NOT NULL,
  `otro_sexo` varchar(50) NOT NULL,
  `direccion` varchar(50) NOT NULL,
  `comuna` varchar(50) NOT NULL,
  `municipio` varchar(11) NOT NULL,
  `departamento` varchar(50) NOT NULL,
  `contacto` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  `estado_civil` varchar(50) NOT NULL,
  `otro_estado_civil` varchar(50) NOT NULL,
  `grupo_etnico` varchar(50) NOT NULL,
  `otro_grupo_etnico` varchar(50) NOT NULL,
  `discapacidad` varchar(50) NOT NULL,
  `descripcion_discapacidad` varchar(50) NOT NULL,
  `victima` varchar(50) NOT NULL,
  `numero_registro_victima` int(11) NOT NULL,
  `residente` varchar(50) NOT NULL,
  `parentesco` varchar(50) NOT NULL,
  `edad` int(11) NOT NULL,
  `situacion_riesgo` text NOT NULL,
  `fecha_del_hecho` date NOT NULL,
  `medio_usado` text NOT NULL,
  `materializacion` text NOT NULL,
  `presuntos_autores` varchar(50) NOT NULL,
  `presencia_en_territorio` varchar(50) NOT NULL,
  `hechos` varchar(50) NOT NULL,
  `remision_caso` varchar(50) NOT NULL,
  `entidad_remision` varchar(50) NOT NULL,
  `seguimiento` varchar(50) NOT NULL,
  `fecha_respuesta` date NOT NULL,
  `orientacion_psicosocial` varchar(50) NOT NULL,
  `relacion_anexos` varchar(50) NOT NULL,
  `anexos` blob NOT NULL,
  `proteccion_datos` tinyint(1) NOT NULL,
  `id_formulario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `formulario`
--

INSERT INTO `formulario` (`fecha_recepcion`, `realizo_proceso`, `entidad`, `nombre_organizacion`, `razon_social`, `personeria_juridica`, `nit`, `correo_organizacion`, `direccion_organizacion`, `territorio`, `municipio_organizacion`, `departamento_organizacion`, `telefono_organizacion`, `nombre`, `nombre_identitario`, `numero_identificacion`, `genero`, `otro_genero`, `sexo`, `otro_sexo`, `direccion`, `comuna`, `municipio`, `departamento`, `contacto`, `email`, `fecha`, `estado_civil`, `otro_estado_civil`, `grupo_etnico`, `otro_grupo_etnico`, `discapacidad`, `descripcion_discapacidad`, `victima`, `numero_registro_victima`, `residente`, `parentesco`, `edad`, `situacion_riesgo`, `fecha_del_hecho`, `medio_usado`, `materializacion`, `presuntos_autores`, `presencia_en_territorio`, `hechos`, `remision_caso`, `entidad_remision`, `seguimiento`, `fecha_respuesta`, `orientacion_psicosocial`, `relacion_anexos`, `anexos`, `proteccion_datos`, `id_formulario`) VALUES
('2024-07-09', 'SI', 'sasasa', 'aaaaaaaaaaaaaaa', 'aaaaaaaaaaaaa', 'SI', '11111111111111111', 'aaaaa@dddd.com', 'qqqqqqqqqqqqqqqqqqqqq', '15', 'aaaaaaaaaa', 'Caquetá', '1111111111111', 'francisco', 'ssssssssssssssssssss', 2147483647, 'Masculino', '1111111111111', 'Masculino', 'ddddddddddd', 'prueba50', '8', 'Santiago de', 'Casanare', '3261548', 'fararara@gmail.com', '2025-01-08', 'Casado (a)', '111111111111111111111', 'NO', 'prueba', 'SI', 'Intelectual', 'SI', 11, 'prueba', 'Primo (a)', 45, 'amenaza', '1111-11-11', 'Escrita', '1111111111111111111111111', ' 111111111111111111', 'NO', 'eeee', 'SI', 'Policia Nacional', 'eeee', '1111-11-11', 'SI', 'eee', 0x2c, 1, 21),
('2025-02-03', 'SI', 'saasa', 'Organizacion de prueba', 'Organizacion de prueba', 'SI', '12312312312', 'aaaaa@dddd.com', 'Organizacion de prueba', '11', 'Santiago de', 'Valle del Cauca', '3167449716', 'prueba', 'prueba', 12345, 'Masculino', 'N/A', 'Masculino', 'N/A', 'prueba', '11', 'Santiago de', 'Valle del Cauca', '3128948174', 'fararara@gmail.com', '2025-07-01', 'Soltero (a)', '', 'NO', '', 'NO', '', 'NO', 0, '', '', 0, 'prueba', '0000-00-00', 'Verbal', 'prueba', ' prueba50', 'NO', 'sasasasasa', 'NO', '', 'sasasasas', '0000-00-00', 'NO', 'archivo_adjunto', 0x2c, 1, 25),
('2025-07-09', 'NO', 'prueba actualizacion', 'N/A', 'N/A', '', 'N/A', 'aaaaa@dddd.com', 'Calle 6 # 04 - 08 Oficina 101', '18', 'Santiago de', 'Atlántico', '3167449716', 'da', 'da', 123456, 'Masculino', 'prueba', 'Masculino', 'prueba', 'da', '15', 'Cali', 'Arauca', '111111111111111', 'fararara@gmail.com', '2025-07-09', 'Soltero (a)', 'prueba', 'NO', 'prueba', 'SI', 'Visual', 'SI', 222, '', 'Madre', 0, 'amenaza', '2025-07-09', 'Escrita', '1111111111111111111111111', ' prueba', 'NO', 'dadada', 'NO', 'Secretaría de Seguridad y Justicia', 'dadadada', '2025-07-03', 'si', 'dadada', 0x2c, 1, 26),
('2025-07-03', 'NO', 'N/A', 'N/A', 'N/A', 'NO', 'N/A', 'aaaaa@dddd.com', 'N/A', '15', 'Santiago de', 'Quindío', 'N/A', 'javier', '', 123456, 'Masculino', 'N/A', 'Masculino', 'N/A', 'prueba50', '20', 'Santiago de', 'Guaviare', '3128948174', 'fararara@gmail.com', '2025-07-11', 'Casado (a)', 'N/A', 'NO', 'N/A', 'NO', 'Fisica', 'SI', 123, '', '', 0, 'amenaza', '2025-07-11', 'Verbal', 'prueba', ' prueba50', 'No tiene conocimiento', 'jijijij', 'NO', 'Policia Nacional', 'jijijijij', '2025-07-09', 'NO', 'huuuhuhuhuhu', 0x2c, 1, 27),
('2025-07-08', 'NO', 'N/A', 'N/A', 'N/A', 'NO', 'N/A', 'fundafepc01@gmail.com', 'N/A', '12', 'N/A', 'Guainía', 'N/A', 'javier', 'prueba2', 12345, 'Femenino', 'prueba', 'Masculino', 'N/A', 'prueba', '10', 'Santiago de', 'Atlántico', '3261548', 'fararara@gmail.com', '2025-07-17', 'Union Libre', 'N/A', 'SI', 'prueba', 'NO', 'Visual', 'NO', 123, 'asssssssssssssss', 'Abuelo(a)', 45, '5', '2025-07-08', 'Escrita', 'prueba', ' prueba50', 'NO', 'dasdasdas', 'NO', 'Policia Nacional', 'dasdasdas', '2025-07-08', '', 'dsdasdada', 0x2c, 1, 28);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `formulario`
--
ALTER TABLE `formulario`
  ADD PRIMARY KEY (`id_formulario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `formulario`
--
ALTER TABLE `formulario`
  MODIFY `id_formulario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
