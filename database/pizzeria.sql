-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2026 a las 21:32:39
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
-- Base de datos: `pizzeria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(2, 'Alitas'),
(4, 'Otros'),
(1, 'Pizzas'),
(3, 'Refrescos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones`
--

CREATE TABLE `opciones` (
  `id` int(11) NOT NULL,
  `grupo_id` int(11) NOT NULL,
  `nombre` varchar(60) NOT NULL,
  `precio_extra` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `opciones`
--

INSERT INTO `opciones` (`id`, `grupo_id`, `nombre`, `precio_extra`) VALUES
(1, 1, 'Chico', 0.00),
(2, 2, 'Chico', 0.00),
(3, 3, 'Chico', 0.00),
(4, 1, 'Mediano', 10.00),
(5, 2, 'Mediano', 10.00),
(6, 3, 'Mediano', 10.00),
(7, 1, 'Grande', 20.00),
(8, 2, 'Grande', 20.00),
(9, 3, 'Grande', 20.00),
(20, 6, 'Aderezo ranch', 10.00),
(21, 6, 'Apio y zanahoria', 10.00),
(25, 9, 'BBQ', 0.00),
(28, 9, 'Búfalo', 0.00),
(31, 9, 'Mango habanero', 0.00),
(32, 10, 'Aderezo ranch', 10.00),
(33, 10, 'Apio y zanahoria', 10.00),
(34, 11, 'BBQ', 5.00),
(35, 11, 'Búfalo', 5.00),
(36, 11, 'Mango habanero', 5.00),
(37, 12, 'Aderezo ranch', 10.00),
(38, 12, 'Apio y zanahoria', 10.00),
(39, 13, 'BBQ', 5.00),
(40, 13, 'Búfalo', 5.00),
(41, 13, 'Mango habanero', 5.00),
(42, 14, 'Aderezo ranch', 10.00),
(43, 14, 'Apio y zanahoria', 10.00),
(44, 15, 'BBQ', 5.00),
(45, 15, 'Búfalo', 5.00),
(46, 15, 'Mango habanero', 5.00),
(50, 17, 'Chico', 0.00),
(51, 17, 'Mediano', 10.00),
(52, 17, 'Grande', 20.00),
(57, 20, 'Aderezo ranch', 10.00),
(58, 21, 'BBQ', 5.00),
(59, 21, 'Búfalo', 5.00),
(60, 21, 'Mango habanero', 5.00),
(61, 22, 'Coca-Cola', 0.00),
(62, 22, 'Sprite', 0.00),
(63, 22, 'Fanta', 0.00),
(64, 22, 'Naranja', 0.00),
(65, 22, 'Sidral Mundet', 0.00),
(66, 23, 'Limon', 0.00),
(67, 23, 'Durazno', 0.00),
(68, 24, 'Limonada', 0.00),
(69, 24, 'Jamaica', 0.00),
(70, 24, 'Horchata', 0.00),
(71, 24, 'Naranjada', 0.00),
(72, 25, 'Natural', 0.00),
(73, 25, 'Mineral', 5.00),
(74, 26, 'Chico', 0.00),
(75, 26, 'Mediano', 10.00),
(76, 26, 'Grande', 20.00),
(77, 27, 'Chico', 0.00),
(78, 27, 'Mediano', 10.00),
(79, 27, 'Grande', 25.00),
(80, 28, 'Aderezo ranch', 10.00),
(81, 29, 'BBQ', 5.00),
(82, 29, 'Búfalo', 5.00),
(83, 29, 'Mango habanero', 5.00),
(84, 30, 'Chico', 0.00),
(85, 30, 'Mediano', 10.00),
(86, 30, 'Grande', 20.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opcion_grupos`
--

CREATE TABLE `opcion_grupos` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre` varchar(40) NOT NULL,
  `tipo` enum('unica','multiple') NOT NULL DEFAULT 'unica',
  `obligatorio` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `opcion_grupos`
--

INSERT INTO `opcion_grupos` (`id`, `producto_id`, `nombre`, `tipo`, `obligatorio`) VALUES
(1, 1, 'Tamaño', 'unica', 1),
(2, 2, 'Tamaño', 'unica', 1),
(3, 4, 'Tamaño', 'unica', 1),
(6, 6, 'Extras', 'multiple', 0),
(9, 6, 'Salsa', 'unica', 1),
(10, 12, 'Extras', 'unica', 0),
(11, 12, 'Salsa', 'unica', 1),
(12, 13, 'Extras', 'multiple', 0),
(13, 13, 'Salsa', 'unica', 1),
(14, 3, 'Extras', 'multiple', 0),
(15, 3, 'Salsa', 'unica', 1),
(17, 10, 'Tamaño', 'unica', 1),
(20, 15, 'Extras', 'unica', 0),
(21, 15, 'Salsa', 'unica', 1),
(22, 18, 'Bebida', 'unica', 1),
(23, 19, 'Sabor', 'unica', 1),
(24, 22, 'Sabor', 'unica', 1),
(25, 22, 'Preferencia', 'unica', 1),
(26, 9, 'Tamaño', 'unica', 1),
(27, 11, 'Tamaño', 'unica', 1),
(28, 14, 'Extras', 'unica', 0),
(29, 14, 'Salsa', 'unica', 1),
(30, 8, 'Tamaño', 'unica', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(200) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `existencia` int(11) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `existencia`, `activo`, `creado_en`) VALUES
(1, 1, 'Pizza Pepperoni', 'Queso mozzarella y pepperoni', 149.85, 6, 1, '2026-11-14 23:58:37'),
(2, 3, 'Pizza loca', 'Jamón y piña', 150.00, 19, 0, '2026-11-14 23:58:37'),
(3, 2, 'Orden de alitas (12piezas)', 'Ideales para compartir', 150.00, 15, 1, '2026-11-14 23:58:37'),
(4, 3, 'Refresco de cola', 'Botella individual', 25.00, 49, 1, '2026-11-14 23:58:37'),
(5, 1, 'pizza mexicana', NULL, 200.00, 12, 0, '2026-11-15 00:14:25'),
(6, 2, 'pizza grabde', 'pizza monchosa', 230.00, 3, 0, '2026-11-15 00:15:01'),
(7, 1, 'prueba', 'prueba', 123.00, 5, 0, '2026-11-22 06:13:04'),
(8, 1, 'Hawaina Tradicional', 'Salsa de tomate, queso mozzarela fundido y doble porcion de pepperoni crjiente', 150.00, 8, 1, '2026-12-01 13:43:03'),
(9, 1, 'Mexicana', 'Salsa de tomate, queso mozzarela, chorizo, carne molida, jalapeños, cebolla morada y aguacate', 160.00, 7, 1, '2026-12-01 13:45:52'),
(10, 1, 'Cuatro Quesos', 'Ombinacion cremosa de quezo mozzarela, parmesano, provolone y queso cheddar', 170.00, 0, 1, '2026-12-01 13:47:38'),
(11, 1, 'Pastor Especial', 'Carne al pastor marinada, piña asada, cebolla y cilantro fresco', 180.00, 11, 1, '2026-12-01 13:49:07'),
(12, 2, 'Orden de alitas (6piezas)', 'Alitas crugientes', 110.00, 9, 1, '2026-12-01 13:50:56'),
(13, 2, 'Orden alitas (24piezas)', 'Paquete grupal', 210.00, 15, 1, '2026-12-01 13:56:37'),
(14, 2, 'Boneless 250g', 'Trozos de pechuga 100% Natural', 135.00, 19, 1, '2026-12-01 14:00:40'),
(15, 2, 'Boneless 500g', 'Porcion grande', 220.00, 13, 1, '2026-12-01 14:01:37'),
(16, 3, 'Coca-Cola original 600ml', 'Bien Fria', 28.00, 28, 1, '2026-12-01 14:03:36'),
(17, 3, 'Coca-Cola Sin Azucar 600ml', 'Bien fria', 28.00, 21, 1, '2026-12-01 14:04:50'),
(18, 3, 'Refresco Familiar 2lt', 'Para compartir', 52.00, 23, 1, '2026-12-01 14:09:40'),
(19, 3, 'Té Helado 600ml', NULL, 30.00, 25, 1, '2026-12-01 14:10:27'),
(20, 3, 'Agua Mineral Peñafiel 600ml', 'Sabor Naranja', 25.00, 15, 1, '2026-12-01 14:11:31'),
(21, 3, 'Agua Natural 600ml', NULL, 20.00, 32, 1, '2026-12-01 14:12:16'),
(22, 3, 'Agua Natural 1L', 'Preparada al momento', 45.00, 26, 1, '2026-12-01 14:12:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `correo` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password_hash`, `rol`, `activo`, `creado_en`) VALUES
(1, 'Administrador', 'admin@pizzeria.com', '$2y$10$7lhmGUlRreHlEgqXVckSP.WyL01YuW4RYeKB4PYOwRttoZl8r8Lmy', 'admin', 1, '2026-11-14 23:41:02'),
(2, 'Cajero', 'cajero@pizzeria.com', '$2y$10$G3AQCgtnof96SPoR3sPJTufQEq4tKqcMMYqQp7pK7oOtbrAlpsi.O', 'usuario', 1, '2026-11-14 23:41:02');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `tipo` enum('local','domicilio') NOT NULL,
  `estado` enum('abierta','pagada','cancelada') NOT NULL DEFAULT 'abierta',
  `etiqueta` varchar(60) DEFAULT NULL,
  `cliente_nombre` varchar(80) DEFAULT NULL,
  `cliente_telefono` varchar(30) DEFAULT NULL,
  `direccion` varchar(250) DEFAULT NULL,
  `costo_envio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `metodo_pago` enum('efectivo','tarjeta','transferencia') DEFAULT NULL,
  `pago_con` decimal(10,2) DEFAULT NULL,
  `cambio` decimal(10,2) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `creado_en` datetime DEFAULT current_timestamp(),
  `pagado_en` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `tipo`, `estado`, `etiqueta`, `cliente_nombre`, `cliente_telefono`, `direccion`, `costo_envio`, `subtotal`, `total`, `metodo_pago`, `pago_con`, `cambio`, `usuario_id`, `creado_en`, `pagado_en`) VALUES
(1, 'local', 'pagada', NULL, NULL, NULL, NULL, 0.00, 220.00, 220.00, 'tarjeta', 220.00, 0.00, 2, '2026-11-22 00:09:20', '2026-11-22 00:10:04'),
(2, 'domicilio', 'pagada', NULL, 'israel', '997 977  2504', 'calle 27 x 26 y 28', 10.00, 2208.05, 2218.05, 'efectivo', 3000.00, 781.95, 2, '2026-11-22 00:10:08', '2026-11-22 00:11:18'),
(3, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 690.00, 690.00, NULL, NULL, NULL, 2, '2026-11-22 00:11:43', NULL),
(4, 'local', 'cancelada', 'israel', NULL, NULL, NULL, 0.00, 680.00, 680.00, NULL, NULL, NULL, 2, '2026-11-22 00:11:54', NULL),
(5, 'local', 'cancelada', 'israel', NULL, NULL, NULL, 0.00, 369.00, 369.00, NULL, NULL, NULL, 2, '2026-11-22 00:13:22', NULL),
(6, 'domicilio', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-22 00:14:23', NULL),
(7, 'local', 'pagada', 'Brendita', NULL, NULL, NULL, 0.00, 140.00, 140.00, 'efectivo', 160.00, 20.00, 2, '2026-11-29 18:55:25', '2026-11-29 18:59:07'),
(8, 'domicilio', 'pagada', NULL, 'Fuchu', '9979772504', 'Calle 27 x 26 y 29', 10.00, 169.85, 179.85, 'efectivo', 200.00, 20.15, 2, '2026-11-29 18:56:43', '2026-11-29 18:58:12'),
(9, 'domicilio', 'cancelada', NULL, 'Gus', NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-29 18:58:37', NULL),
(10, 'domicilio', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 17:56:01', NULL),
(11, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 17:56:18', NULL),
(12, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 17:57:12', NULL),
(13, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 17:58:19', NULL),
(14, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 200.00, 200.00, NULL, NULL, NULL, 2, '2026-11-30 17:59:18', NULL),
(15, 'local', 'pagada', 'Cliente', NULL, NULL, NULL, 0.00, 215.00, 215.00, 'efectivo', 500.00, 285.00, 2, '2026-11-30 17:59:27', '2026-11-30 18:00:41'),
(16, 'domicilio', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 17:59:52', NULL),
(17, 'domicilio', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 18:01:20', NULL),
(18, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-11-30 23:46:00', NULL),
(19, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-01 08:25:16', NULL),
(20, 'local', 'pagada', 'Jeyson', NULL, NULL, NULL, 0.00, 679.00, 679.00, 'efectivo', 700.00, 21.00, 2, '2026-12-01 10:03:55', '2026-12-01 10:08:58'),
(21, 'domicilio', 'pagada', NULL, 'Carlos', '9973628954', 'Calle 24 x 34 y 56 col centro', 10.00, 235.00, 245.00, 'efectivo', 250.00, 5.00, 2, '2026-12-01 10:06:30', '2026-12-01 10:08:26'),
(22, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-01 10:07:51', NULL),
(23, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-01 11:13:30', NULL),
(24, 'local', 'pagada', 'Josmar', NULL, NULL, NULL, 0.00, 230.00, 230.00, 'efectivo', 250.00, 20.00, 2, '2026-12-01 11:16:01', '2026-12-01 11:17:12'),
(25, 'domicilio', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-01 11:16:39', NULL),
(26, 'domicilio', 'pagada', NULL, 'Manuel', '9979658536', '42 x 41 y 42', 10.00, 218.00, 228.00, 'efectivo', 250.00, 22.00, 2, '2026-12-01 11:39:14', '2026-12-01 11:40:56'),
(27, 'local', 'cancelada', 'Joel', NULL, NULL, NULL, 0.00, 769.00, 769.00, NULL, NULL, NULL, 2, '2026-12-01 11:53:32', NULL),
(28, 'domicilio', 'pagada', NULL, 'Manuel', '9975866574', 'Calle 23 x 24 y 56 col morelos', 10.00, 358.00, 368.00, 'efectivo', 400.00, 32.00, 2, '2026-12-01 11:55:55', '2026-12-01 11:57:32'),
(29, 'local', 'cancelada', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-01 12:04:31', NULL),
(30, 'local', 'abierta', NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, NULL, 2, '2026-12-15 12:34:29', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_detalle`
--

CREATE TABLE `venta_detalle` (
  `id` int(11) NOT NULL,
  `venta_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `opciones` text DEFAULT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `venta_detalle`
--

INSERT INTO `venta_detalle` (`id`, `venta_id`, `producto_id`, `nombre`, `opciones`, `precio_unitario`, `cantidad`, `subtotal`) VALUES
(1, 1, 5, 'pizza mexicana', '[{\"grupo\":\"Extras\",\"nombre\":\"Aderezo ranch\",\"precio\":10},{\"grupo\":\"Extras\",\"nombre\":\"Apio y zanahoria\",\"precio\":10},{\"grupo\":\"Salsa\",\"nombre\":\"BBQ\",\"precio\":0}]', 220.00, 1, 220.00),
(2, 2, 1, 'Pizza Pepperoni', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 169.85, 13, 2208.05),
(3, 3, 6, 'pizza grabde', '[{\"grupo\":\"Salsa\",\"nombre\":\"BBQ\",\"precio\":0}]', 230.00, 3, 690.00),
(4, 4, 2, 'Pizza loca', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 170.00, 4, 680.00),
(6, 5, 7, 'prueba', '[]', 123.00, 3, 369.00),
(7, 7, 3, 'Alitas BBQ', '[{\"grupo\":\"Extras\",\"nombre\":\"Aderezo ranch\",\"precio\":10},{\"grupo\":\"Extras\",\"nombre\":\"Apio y zanahoria\",\"precio\":10},{\"grupo\":\"Salsa\",\"nombre\":\"BBQ\",\"precio\":0}]', 140.00, 1, 140.00),
(9, 8, 1, 'Pizza Pepperoni', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 169.85, 1, 169.85),
(10, 14, 5, 'pizza mexicana', '[]', 200.00, 1, 200.00),
(11, 15, 2, 'Pizza loca', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 170.00, 1, 170.00),
(12, 15, 4, 'Refresco de cola', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 45.00, 1, 45.00),
(13, 20, 8, 'Hawaina Tradicional', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 170.00, 2, 340.00),
(14, 20, 18, 'Refresco Familiar 2lt', '[{\"grupo\":\"Bebida\",\"nombre\":\"Coca-Cola\",\"precio\":0}]', 52.00, 1, 52.00),
(15, 20, 18, 'Refresco Familiar 2lt', '[{\"grupo\":\"Bebida\",\"nombre\":\"Sidral Mundet\",\"precio\":0}]', 52.00, 1, 52.00),
(16, 20, 13, 'Orden alitas (24piezas)', '[{\"grupo\":\"Extras\",\"nombre\":\"Aderezo ranch\",\"precio\":10},{\"grupo\":\"Extras\",\"nombre\":\"Apio y zanahoria\",\"precio\":10},{\"grupo\":\"Salsa\",\"nombre\":\"BBQ\",\"precio\":5}]', 235.00, 1, 235.00),
(17, 21, 10, 'Cuatro Quesos', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 190.00, 1, 190.00),
(18, 21, 22, 'Agua Natural 1L', '[{\"grupo\":\"Sabor\",\"nombre\":\"Naranjada\",\"precio\":0},{\"grupo\":\"Preferencia\",\"nombre\":\"Natural\",\"precio\":0}]', 45.00, 1, 45.00),
(19, 24, 9, 'Mexicana', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 180.00, 1, 180.00),
(20, 24, 22, 'Agua Natural 1L', '[{\"grupo\":\"Sabor\",\"nombre\":\"Jamaica\",\"precio\":0},{\"grupo\":\"Preferencia\",\"nombre\":\"Mineral\",\"precio\":5}]', 50.00, 1, 50.00),
(21, 26, 10, 'Cuatro Quesos', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 190.00, 1, 190.00),
(22, 26, 16, 'Coca-Cola original 600ml', '[]', 28.00, 1, 28.00),
(23, 27, 9, 'Mexicana', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 180.00, 2, 360.00),
(24, 27, 13, 'Orden alitas (24piezas)', '[{\"grupo\":\"Extras\",\"nombre\":\"Aderezo ranch\",\"precio\":10},{\"grupo\":\"Extras\",\"nombre\":\"Apio y zanahoria\",\"precio\":10},{\"grupo\":\"Salsa\",\"nombre\":\"Búfalo\",\"precio\":5}]', 235.00, 1, 235.00),
(25, 27, 18, 'Refresco Familiar 2lt', '[{\"grupo\":\"Bebida\",\"nombre\":\"Coca-Cola\",\"precio\":0}]', 52.00, 2, 104.00),
(26, 27, 21, 'Agua Natural 600ml', '[]', 20.00, 1, 20.00),
(27, 27, 22, 'Agua Natural 1L', '[{\"grupo\":\"Sabor\",\"nombre\":\"Naranjada\",\"precio\":0},{\"grupo\":\"Preferencia\",\"nombre\":\"Mineral\",\"precio\":5}]', 50.00, 1, 50.00),
(28, 28, 14, 'Boneless 250g', '[{\"grupo\":\"Extras\",\"nombre\":\"Aderezo ranch\",\"precio\":10},{\"grupo\":\"Salsa\",\"nombre\":\"BBQ\",\"precio\":5}]', 150.00, 1, 150.00),
(29, 28, 9, 'Mexicana', '[{\"grupo\":\"Tamaño\",\"nombre\":\"Grande\",\"precio\":20}]', 180.00, 1, 180.00),
(30, 28, 16, 'Coca-Cola original 600ml', '[]', 28.00, 1, 28.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `opciones`
--
ALTER TABLE `opciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grupo_id` (`grupo_id`);

--
-- Indices de la tabla `opcion_grupos`
--
ALTER TABLE `opcion_grupos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_id` (`venta_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `opciones`
--
ALTER TABLE `opciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT de la tabla `opcion_grupos`
--
ALTER TABLE `opcion_grupos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `opciones`
--
ALTER TABLE `opciones`
  ADD CONSTRAINT `opciones_ibfk_1` FOREIGN KEY (`grupo_id`) REFERENCES `opcion_grupos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `opcion_grupos`
--
ALTER TABLE `opcion_grupos`
  ADD CONSTRAINT `opcion_grupos_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  ADD CONSTRAINT `venta_detalle_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venta_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
