-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-09-2024 a las 18:27:39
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
-- Base de datos: `tienda1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `added_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`id`, `product_id`, `quantity`, `added_on`) VALUES
(11, 2, 1, '2024-09-05 23:06:09'),
(12, 1, 1, '2024-09-05 23:09:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos`
--

CREATE TABLE `contactos` (
  `id` int(11) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `contactos`
--

INSERT INTO `contactos` (`id`, `nombre`, `correo`, `mensaje`, `fecha`) VALUES
(1, 'Marcela Perez', 'marce123@hotmail.com', 'Solicito precio de bombillos.', '2024-09-10 22:21:21'),
(2, 'Paola Santos', 'paola1234@gmail.com', 'precio por favor', '2024-09-10 22:22:57'),
(3, 'Jose Jimenez', 'joseji555@hotmail.com', 'Por favor encviar cotización bombillos.', '2024-09-12 19:12:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login1`
--

CREATE TABLE `login1` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `login1`
--

INSERT INTO `login1` (`id`, `username`, `password`) VALUES
(1, 'paula@hotmail.com', '$2y$10$dnslMjXbc6o/IjGIX8Bh8um0.7migediCZayx81vFGmO/Q4vl237O'),
(2, 'lilia80@hotmail.com', '$2y$10$R6WbB1fcu4nrn0tTaJ8OZ.A2knp8TWuY8Au/RWxGH/ytlEF1ykJL6'),
(6, 'mile80@hotmail.com', '$2y$10$sG2SQlNQJ6wn5Rf.IpouxucT065cBXkehlXtZGzEDqiER2F1ehW7u'),
(7, 'mari2001@hotmail.com', '$2y$10$sT7Q581NqN2dlVnZxRq/4.U6aqYEjKHoarx.pu6qlVQFshDg8Rv/m'),
(8, 'vale80@hotmail.com', '$2y$10$mwpw3WfyJg1w3IWvMwQXe.YM7/a3OoCwBr9BZUWOr0kcUiYmwQKga');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `fecha` datetime NOT NULL,
  `metodo_pago` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `producto_id`, `cantidad`, `precio`, `fecha`, `metodo_pago`) VALUES
(6, 4, 1, 80000.00, '2024-09-19 18:14:38', 'PSE'),
(7, 1, 1, 70000.00, '2024-09-19 18:19:09', 'PSE'),
(8, 1, 1, 70000.00, '2024-09-19 18:24:30', 'PSE');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `imagen`) VALUES
(1, 'Bombillo LED', 'Bombillo LED ecológico de bajo consumo', 70000.00, 'image/1.png'),
(2, 'Panel Solar', 'Panel solar eficiente para energía renovable', 480000.00, 'image/2.png'),
(3, 'Vajilla Biodegradable', 'Vajilla hecha de materiales biodegradables', 80000.00, 'image/3.png'),
(4, 'Caneca de Reciclaje', 'Caneca para separar residuos reciclables', 80000.00, 'image/4.png'),
(5, 'Botella Reutilizable', 'Botella de agua reutilizable y ecológica', 47000.00, 'image/5.png'),
(6, 'Caja Ecológica', 'Caja para almacenamiento hecha de materiales reciclados', 65000.00, 'image/6.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas`
--

CREATE TABLE `respuestas` (
  `id` int(11) NOT NULL,
  `q1` varchar(255) NOT NULL,
  `q2` varchar(255) NOT NULL,
  `q3` varchar(255) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas`
--

INSERT INTO `respuestas` (`id`, `q1`, `q2`, `q3`, `fecha`) VALUES
(1, 'Muy satisfecho', 'Poco satisfecho', 'Satisfecho', '2024-09-12 19:39:39'),
(2, 'Muy satisfecho', 'Poco satisfecho', 'Muy satisfecho', '2024-09-12 19:43:49'),
(3, 'Muy satisfecho', 'Muy satisfecho', 'Muy satisfecho', '2024-09-12 19:49:20'),
(4, 'Muy satisfecho', 'Muy satisfecho', 'Poco satisfecho', '2024-09-12 20:10:46'),
(5, 'Muy satisfecho', 'Muy satisfecho', 'Muy satisfecho', '2024-09-19 15:29:43'),
(6, 'Poco satisfecho', 'Satisfecho', 'Satisfecho', '2024-09-19 16:11:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `cedula`, `nombre`, `fecha_nacimiento`, `email`, `password`, `fecha_registro`) VALUES
(1, '52700889', 'Marina Preciado', '1999-06-02', 'marina88@hotmail.com', '$2y$10$omZkaBdbHWbL.4oFD/QwS.Ds7n5tyr1X5Dg2UCGDvyGVX6wMvrDT2', '2024-09-11 20:28:10'),
(2, '55888999', 'Mirna Cepeda', '1998-05-08', 'mir88@hotmail.com', '$2y$10$0nybjiBXZzZBCt0P67pU4en.3sFyLgQ9EuX57pztmtBLpPjkD2tPG', '2024-09-11 20:35:13'),
(3, '55888998', 'Maria Fernandez', '1998-05-04', 'maria80@hotmail.com', '$2y$10$dnFY.WKVkiTWF8MsS9hYOOVxIwiJ2QNvocQ/L29J7RWBok0iUSgKq', '2024-09-11 21:46:06'),
(4, '52700881', 'Maria Moreno', '2003-02-05', 'maria@hotmail.com', '$2y$10$NKdkOXkSxK8Sg2jlb6.cl.nMe9meEumcmP/X5/n6fOjdEBB1IaLwG', '2024-09-11 22:04:55'),
(5, '55888997', 'Paola  Perea', '2004-09-05', 'paola@hotmail.com', '$2y$10$8TyCQlvftd1GaynrdOggKOzfxFibdssccBMnRPiCewrnZ3ZPe6Rey', '2024-09-11 22:16:49'),
(6, '55888992', 'Paula Lopez', '1998-03-02', 'paula@hotmail.com', '$2y$10$Adwo1O5Z7icmDUOyb4uCJ.F3vBPMTq2Jy.Gcl5cKKwjB7615amSHm', '2024-09-11 22:41:42'),
(7, '85195661', 'Liliana Pereira', '1998-05-01', 'lilia80@hotmail.com', '$2y$10$BPj4kgyI5/ZtJqcF5XM2yORzXkQ2HoQnoOa6v/CBqZ9TpzBgVbYYu', '2024-09-11 23:24:25'),
(9, '54888999', 'Milena Garrido', '1998-05-01', 'mile80@hotmail.com', '$2y$10$KSbaXiaR5lgfbU4VTioi8OltZ8c7q6XGFdR/f3iCmPL9C31t0jSci', '2024-09-11 23:33:20'),
(10, '53888991', 'Marina Lopez', '2001-08-01', 'mari2001@hotmail.com', '$2y$10$3rEz6Tzr7OWPXL38D8VPd.7UfF0jMQ/xelTOTyejEBzv4BXlxI6i2', '2024-09-12 18:42:44'),
(12, '52888333', 'Valentina Miranda', '1998-09-08', 'vale80@hotmail.com', '$2y$10$SlGqHQ7kHoS2.Mdq6uBpr.eXBcImj/AGg0Z/DFcBf7U3Qy9Csgug2', '2024-09-19 14:31:46');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `login1`
--
ALTER TABLE `login1`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `login1`
--
ALTER TABLE `login1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
