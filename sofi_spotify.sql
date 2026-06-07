-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-06-2026 a las 19:48:25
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
-- Base de datos: `sofi_spotify`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `canciones`
--

CREATE TABLE `canciones` (
  `id` int(3) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `cantante` varchar(150) NOT NULL,
  `autor` varchar(255) NOT NULL,
  `genero` int(3) DEFAULT NULL,
  `enlace_youtube` varchar(255) NOT NULL,
  `año_lanzamiento` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `canciones`
--

INSERT INTO `canciones` (`id`, `titulo`, `cantante`, `autor`, `genero`, `enlace_youtube`, `año_lanzamiento`) VALUES
(1, '3 A.M.', 'Jesse & Joy', 'Jesse Huerta / Joy Huerta', 2, 'https://youtu.be/ZNBqCdakxB8?si=QZg3Iyp5hoWmqJAD', 2017),
(2, 'Beauty and a Beat', 'Justin Bieber', 'Max Martin / Zedd / Savan Kotecha / Nicki Minaj', 2, 'https://youtu.be/Ys7-6_t7OEQ', 2012),
(3, 'Hot Blooded', 'Foreigner', 'Mick Jones', 5, 'https://youtu.be/sw9YfI1TkjA', 1978),
(4, 'Bohemian Rhapsody', 'Queen', 'Freddie Mercury', 5, 'https://youtu.be/fJ9rUzIMcZQ', 1975),
(5, 'Andrea', 'Bad Bunny & Buscabulla', 'Bad Bunny (Benito Martínez) / Buscabulla', 3, 'https://youtu.be/4Hw3d1kUyOA', 2022),
(6, 'Me Porto Bonito', 'Bad Bunny & Chencho Corleone', 'Bad Bunny / Chencho Corleone', 3, 'https://youtu.be/dQw4w9WgXcQ', 2022),
(7, 'Un Poco Loco', 'Luis Ángel Gómez Jaramillo & Gael García Bernal', 'Kristen Anderson-Lopez / Robert Lopez', 1, 'https://youtu.be/yZ7cBunq8xo', 2017),
(8, 'Real in Rio', 'Jesse Eisenberg, Anne Hathaway, Jamie Foxx', 'Sergio Mendes / Carlinhos Brown / Siedah Garrett', 1, 'https://youtu.be/JkUFsW7LUDk', 2011),
(9, 'De Nada', 'Dwayne Johnson', 'Lin-Manuel Miranda', 1, 'https://youtu.be/kBoMutEdpX0', 2016),
(10, 'La Llorona', 'Alanna Ubach', 'Tradicional mexicana', 1, 'https://youtu.be/hAYUQ1ltJj0', 2017),
(11, 'A Sky Full of Stars', 'Coldplay', 'Chris Martin / Avicii', 1, 'https://youtu.be/7Z6G9g5s3bA', 2014),
(12, 'Wannabe', 'Spice Girls', 'Spice Girls / Matt Rowe / Richard Stannard', 1, 'https://youtu.be/4LXCu03H-Lw', 1996),
(13, 'Did I Mention', 'Mitchell Hope', 'Adam Anders / Nikki Anders', 1, 'https://youtu.be/1C7gqWHNDyc', 2015),
(14, 'Trabajo Duro', 'Encanto Cast', 'Lin-Manuel Miranda', 1, 'https://youtu.be/g9sD70rYvrI', 2021),
(15, 'What Is Love?', 'TWICE', 'Park Jin-young (J.Y. Park)', 6, 'https://youtu.be/i0p1bmr0EmE', 2018),
(16, 'Love Shot', 'EXO', 'Teddy Park / Bekuh BOOM / productores SM', 6, 'https://youtu.be/pSudEWBAYRE', 2018),
(17, 'Mikrokosmos', 'BTS', 'RM / SUGA / J-Hope', 6, 'https://youtu.be/Fw7C6IsDYgI', 2019),
(18, 'DDU-DU DDU-DU', 'BLACKPINK', 'Teddy Park', 6, 'https://youtu.be/IHNzOHi8sJs', 2018),
(19, 'Save Me', 'BTS', 'RM / SUGA / J-Hope / Pdogg', 6, 'https://youtu.be/GZjt_sA2eso', 2016),
(20, 'BOOMBAYAH', 'BLACKPINK', 'Teddy Park / Bekuh BOOM', 6, 'https://youtu.be/bwmSjveL3Lc', 2016),
(21, 'Gangnam Style', 'PSY', 'PSY / Yoo Gun-hyung', 6, 'https://youtu.be/9bZkp7q19f0', 2012),
(22, 'Ya Borracho', 'Herencia de Grandes', 'Herencia de Grandes', 4, 'https://youtu.be/7SsmyjVF1Oo', 2025),
(23, 'El Amor de Su Vida', 'Grupo Frontera & Grupo Firme', 'Edgar Barrera / Grupo Frontera', 4, 'https://youtu.be/Vr1M_l-1wjc', 2023),
(24, 'Pídeme', 'Grupo Firme', 'Horacio Palencia', 4, 'https://youtu.be/PbG4YHSJ0DI', 2021),
(25, 'Mañana Voy a Conquistarla', 'Gerardo Ortiz', 'Gerardo Ortiz', 4, 'https://youtu.be/B_etSGv8yyg', 2019),
(26, 'Amor Fugaz', 'Los Del Limit', 'Los Del Limit', 4, 'https://youtu.be/LfGNBmLHsR4', 2021),
(27, 'No Me Hubiera Enamorado', 'Cornelio Vega y Su Dinastía', 'Cornelio Vega Jr.', 4, 'https://youtu.be/taeP2HVRTT4', 2017),
(28, 'Quiero Presumirte', 'Banda El Recodo', 'Espinoza Paz', 4, 'https://youtu.be/Bu1iM65rh9Y', 2014),
(29, 'Te Amo', 'Edgardo Nuñez', 'Edgardo Nuñez', 4, 'https://youtu.be/80uJw-CvbIY', 2024),
(30, 'Dame Amor', 'Fuerza Regida', 'Jesús Ortiz Paz', 4, 'https://youtu.be/l60LEi3deFE', 2023),
(31, 'La Loca', 'Los Dorados', 'Los Dorados', 4, 'https://youtu.be/bsLkwwz4GqU', 2022);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos`
--

CREATE TABLE `generos` (
  `id_genero` int(3) NOT NULL,
  `nombre_genero` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `generos`
--

INSERT INTO `generos` (`id_genero`, `nombre_genero`) VALUES
(1, 'Infantiles'),
(2, 'Pop'),
(3, 'Reggaetón'),
(4, 'Regional mexicano'),
(5, 'Rock'),
(6, 'K-Pop');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos_escuchados`
--

CREATE TABLE `generos_escuchados` (
  `id` int(11) NOT NULL,
  `id_usuario` int(3) NOT NULL,
  `genero` int(3) NOT NULL,
  `total_escuches` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registros`
--

CREATE TABLE `registros` (
  `id_usuarios` int(3) NOT NULL,
  `Nombre` varchar(25) NOT NULL,
  `Email` varchar(25) NOT NULL,
  `password` int(4) NOT NULL,
  `confirm_password` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `registros`
--

INSERT INTO `registros` (`id_usuarios`, `Nombre`, `Email`, `password`, `confirm_password`) VALUES
(1, 'Kevin Salas ', 'kevisalasdc@gmail.com', 4900, 4900),
(2, 'Fernanda Duarte', 'duarte@gmail.com', 9630, 9630),
(3, 'Camila Ortiz', 'wfcgds@gmail.com', 7896, 7896);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `canciones`
--
ALTER TABLE `canciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_canciones_generos` (`genero`);

--
-- Indices de la tabla `generos`
--
ALTER TABLE `generos`
  ADD PRIMARY KEY (`id_genero`);

--
-- Indices de la tabla `generos_escuchados`
--
ALTER TABLE `generos_escuchados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_escuchados_generos` (`genero`),
  ADD KEY `fk_escuchados_usuarios` (`id_usuario`);

--
-- Indices de la tabla `registros`
--
ALTER TABLE `registros`
  ADD PRIMARY KEY (`id_usuarios`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `canciones`
--
ALTER TABLE `canciones`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `generos`
--
ALTER TABLE `generos`
  MODIFY `id_genero` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `generos_escuchados`
--
ALTER TABLE `generos_escuchados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `registros`
--
ALTER TABLE `registros`
  MODIFY `id_usuarios` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `canciones`
--
ALTER TABLE `canciones`
  ADD CONSTRAINT `fk_canciones_generos` FOREIGN KEY (`genero`) REFERENCES `generos` (`id_genero`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `generos_escuchados`
--
ALTER TABLE `generos_escuchados`
  ADD CONSTRAINT `fk_escuchados_generos` FOREIGN KEY (`genero`) REFERENCES `generos` (`id_genero`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_escuchados_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `registros` (`id_usuarios`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
