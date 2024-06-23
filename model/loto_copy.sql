-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-06-2024 a las 01:41:59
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
-- Base de datos: `loto_system`
--

CREATE DATABASE  IF NOT EXISTS `loto_system` ;
USE `loto_system`;


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `idEstado` int(11) NOT NULL,
  `estado` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`idEstado`, `estado`) VALUES
(1, 'Activo'),
(2, 'Inactivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadoEnvio`
--

CREATE TABLE `estadoEnvio` (
  `idEstadoEnvio` int(11) NOT NULL,
  `estadoEnvio` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `estadoEnvio`
--

INSERT INTO `estadoEnvio` (`idEstadoEnvio`, `estadoEnvio`) VALUES
(1, 'Cancelado'),
(2, 'Enviado'),
(3, 'Entregado'),
(4, 'Por enviar');


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `genero`
--

CREATE TABLE `genero` (
  `idGenero` int(11) NOT NULL,
  `genero` varchar(45) NOT NULL,
  `abreviacion` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `genero`
--

INSERT INTO `genero` (`idGenero`, `genero`, `abreviacion`) VALUES
(1, 'Femenino', 'F'),
(2, 'Masculino', 'M'),
(3, 'Otro', 'O');


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoCompra`
--

CREATE TABLE `tipoCompra` (
  `idTipoCompra` int(11) NOT NULL,
  `tipoCompra` varchar(10) NOT NULL,
  `abreviacion` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tipoCompra`
--

INSERT INTO `tipoCompra` (`idTipoCompra`, `tipoCompra`, `abreviacion`) VALUES
(1, 'Virtual', 'V'),
(2, 'Física', 'F');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoDoc`
--

CREATE TABLE `tipoDoc` (
  `idTipoDoc` int(11) NOT NULL,
  `tipoDoc` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tipoDoc`
--

INSERT INTO `tipoDoc` (`idTipoDoc`, `tipoDoc`) VALUES
(1, 'Cédula de Ciudadanía'),
(2, 'Cédula de Extranjería'),
(3, 'NIT'),
(4, 'Pasaporte'),
(5, 'Tarjeta de identidad');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoPersona`
--

CREATE TABLE `tipoPersona` (
  `idTipoPersona` int(11) NOT NULL,
  `tipoPersona` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tipoPersona`
--

INSERT INTO `tipoPersona` (`idTipoPersona`, `tipoPersona`) VALUES
(1, 'Natural'),
(2, 'Juridica');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoUsuario`
--

CREATE TABLE `tipoUsuario` (
  `idTipoUsuario` int(11) NOT NULL,
  `tipoUsuario` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tipoUsuario`
--

INSERT INTO `tipoUsuario` (`idTipoUsuario`, `tipoUsuario`) VALUES
(1, 'Corporativo'),
(2, 'Cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipoVia`
--

CREATE TABLE `tipoVia` (
  `idTipoVia` int(11) NOT NULL,
  `tipoVia` varchar(25) NOT NULL,
  `abreviacion` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tipoVia`
--

INSERT INTO `tipoVia` (`idTipoVia`, `tipoVia`, `abreviacion`) VALUES
(1, 'Avenida', 'AV'),
(2, 'Autopista', 'Au'),
(3, 'Calle', 'Cl'),
(4, 'Carrera', 'Cr'),
(5, 'Diagonal', 'Dg'),
(6, 'Manzana', 'Mz'),
(7, 'Transversal', 'Tr');


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudad`
--

CREATE TABLE `ciudad` (
  `idCiudad` int(11) NOT NULL,
  `ciudad` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `ciudad`
--

INSERT INTO `ciudad` (`idCiudad`, `ciudad`) VALUES
(1, 'Bogotá'),


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `barrio`
--

CREATE TABLE `barrio` (
  `idBarrio` int(11) NOT NULL,
  `barrio` varchar(45) NOT NULL,
  `idCiudad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `barrio`
--

INSERT INTO `barrio` (`idBarrio`, `barrio`, `idCiudad`) VALUES
(1, 'Antonio Nariño', 1),
(2, 'Barrios Unidos', 1),
(3, 'Bosa', 1),
(4, 'Candelaria', 1),
(5, 'Chapinero', 1);
(6, 'Ciudad Bolivar', 1),
(7, 'Engativa', 1),
(8, 'Fontibon', 1),
(9, 'Kennedy', 1),
(10, 'Los Martires', 1);
(11, 'Puente Aranda', 1),
(12, 'Rafael Uribe Uribe', 1),
(13, 'San Cristobal', 1),
(14, 'Santa Fe', 1),
(15, 'Suba', 1);
(16, 'Sumapaz', 1),
(17, 'Teusaquillo', 1),
(18, 'Tunjuelito', 1),
(19, 'Usaquen', 1),
(20, 'Usme', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `idCargo` int(11) NOT NULL,
  `cargo` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`idCargo`, `cargo`) VALUES
(1, 'Administrador'),
(2, 'Cajero'),
(3, 'Operador Logístico');


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `complemento`
--

CREATE TABLE `complemento` (
  `idComplemento` int(11) NOT NULL,
  `complemento` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `complemento`
--

INSERT INTO `complemento` (`idComplemento`, `complemento`) VALUES
(1, 'Apartamento'),
(2, 'Bodega'),
(3, 'Casa'),
(4, 'Oficina');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` int(11) NOT NULL,
  `categoria` varchar(45) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `idEstado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`idCategoria`, `categoria`, `imagen`, `idEstado`) VALUES
(1, 'Aceites', '/loto/assets/images/categorias/Aceites.jpg', 1),
(2, 'Almohadas', '/loto/assets/images/categorias/Almohadas.jpg', 1),
(3, 'Difusores', '/loto/assets/images/categorias/Difusores.jpg', 1),
(4, 'Jabones', '/loto/assets/images/categorias/Jabones.jpg', 1),
(5, 'Velas', '/loto/assets/images/categorias/Velas.jpg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `persona`
--

CREATE TABLE `persona` (
  `idPersona` int(11) NOT NULL,
  `idTipoDoc` int(11) NOT NULL,
  `docPersona` bigint(20) NOT NULL,
  `idTipoPersona` int(11) NOT NULL,
  `primNombre` varchar(25) NOT NULL,
  `secNombre` varchar(25) DEFAULT NULL,
  `primApellido` varchar(25) NOT NULL,
  `secApellido` varchar(25) NOT NULL,
  `celular` varchar(20) NOT NULL,
  `idGenero` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `persona`
--

INSERT INTO `persona` (`idPersona`, `idTipoDoc`, `docPersona`, `idTipoPersona`, `primNombre`, `secNombre`, `primApellido`, `secApellido`, `celular`, `idGenero`) VALUES
(1, 3, 123456789, 2, 'Sistema', '', 'Loto', '', '3010006060', 3),
(2, 1, 987654321, 1, 'Cliente', '', 'Mostrador', '', '3010006061', 2),
(3, 1, 1234567890, 1, 'Esteban', 'Leonardo', 'Cárdenas', '', '3010006062', 2),
(4, 1, 2345678901, 1, 'Edwin', 'Asmed', 'Tejada', '', '3010006063', 2),
(5, 1, 3456789012, 1, 'Juan', 'Felipe', 'Moreno', '', '3010006064', 2),
(6, 1, 4567890123, 1, 'Cristian', 'Andres', 'Moreno', 'Garces', '3010006065', 2);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direccion`
--

CREATE TABLE `direccion` (
  `idDireccion` int(11) NOT NULL,
  `idPersona` int(11) NOT NULL,
  `idTipoViaPcpal` int(11) NOT NULL,
  `numViaPcpal` varchar(10) NOT NULL,
  `idTipoViaSec` int(11) NOT NULL,
  `numViaSec` varchar(10) NOT NULL,
  `numCasa` varchar(10) NOT NULL,
  `idComplemento` int(11) NOT NULL,
  `idBarrio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `direccion`
--

INSERT INTO `direccion` (`idDireccion`, `idPersona`, `idTipoViaPcpal`, `numViaPcpal`, `idTipoViaSec`, `numViaSec`, `numCasa`, `idComplemento`, `idBarrio`) VALUES
(1, 1, 4, '13', 3, '65', '10', 4, 5),
(2, 2, 3, '13', 4, '65', '10', 1, 5),
(3, 3, 5, '56 A Bis', 4, '84A', '10 SUR', 1, 9),
(4, 4, 7, '50', 3, '69B', '28 SUR', 1, 6),
(5, 5, 4, '53B', 3, '134F', '13', 1, 15),
(6, 6, 1, '72 b bis', 1, '27', '57', 1, 1);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen`
--

CREATE TABLE `almacen` (
  `idAlmacen` int(11) NOT NULL,
  `almacen` varchar(25) NOT NULL,
  `idDireccion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `almacen`
--

INSERT INTO `almacen` (`idAlmacen`, `almacen`, `idDireccion`) VALUES
(1, 'Almacen Principal', 1);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `idProducto` int(11) NOT NULL,
  `producto` varchar(45) NOT NULL,
  `valorProducto` double NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `cantProducto` int(11) NOT NULL,
  `idAlmacen` int(11) NOT NULL,
  `idCategoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`idProducto`, `producto`, `valorProducto`, `imagen`, `cantProducto`, `idAlmacen`, `idCategoria`) VALUES
(1, 'Almohada De Cuello', 25000, '/loto/assets/images/productos/Almohada de cuello.jpg', 20, 1, 2),
(2, 'Difusor ultrasónico', 110000, '/loto/assets/images/productos/Difusor ultrasónico.jpg', 18, 1, 3),
(3, 'Espuma de baño', 40000, '/loto/assets/images/productos/Espuma de baño.jpg', 40, 1, 4),
(4, 'Jabón Artesanal Romero Menta', 18000, '/loto/assets/images/productos/Jabón Artesanal Romero Menta.jpg', 45, 1, 4),
(5, 'Aceite esencial de naranja', 10000, '/loto/assets/images/productos/Aceite escencial de naranja.jpg', 15, 1, 1);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `idCliente` int(11) NOT NULL,
  `idPersona` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`idCliente`, `idPersona`) VALUES
(1, 2),
(2, 6);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `idCliente` int(11) NOT NULL,
  `idProducto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `idEmpleado` int(11) NOT NULL,
  `idPersona` int(11) NOT NULL,
  `idCargo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`idEmpleado`, `idPersona`, `idCargo`) VALUES
(1, 1, 1),
(2, 4, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `envio`
--

CREATE TABLE `envio` (
  `idEnvio` int(11) NOT NULL,
  `idEstadoEnvio` int(11) NOT NULL,
  `fechaEnvio` datetime NOT NULL,
  `fechaActualizacion` datetime NOT NULL,
  `fechaEntrega` datetime NOT NULL,
  `idDireccion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `envio`
--

INSERT INTO `envio` (`idEnvio`, `idEstadoEnvio`, `fechaEnvio`, `fechaActualizacion`, `fechaEntrega`, `idDireccion`) VALUES
(1, 6, '2024-05-30 08:00:00', '2024-05-30 08:00:00', '2024-06-01 08:00:00', 2),
(2, 6, '2024-05-30 08:00:00', '2024-05-30 08:00:00', '2024-06-01 08:00:00', 3);





-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura`
--

CREATE TABLE `factura` (
  `idFactura` int(11) NOT NULL,
  `totalProductos` int(11) NOT NULL,
  `totalFactura` double NOT NULL,
  `fechaFactura` datetime NOT NULL,
  `idEnvio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `factura`
--

INSERT INTO `factura` (`idFactura`, `totalProductos`, `totalFactura`, `fechaFactura`, `idEnvio`) VALUES
(1, 10, 40000, '2024-05-29 20:40:00', 1),
(2, 1, 110000, '2024-05-29 20:50:00', 2),
(4, 2, 50000, '2024-06-19 17:55:00', 1);



-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra`
--

CREATE TABLE `compra` (
  `idCompra` int(11) NOT NULL,
  `fechaCompra` datetime NOT NULL,
  `idProducto` int(11) NOT NULL,
  `cantProducto` int(11) NOT NULL,
  `idTipoCompra` int(11) NOT NULL,
  `idCliente` int(11) NOT NULL,
  `idEmpleado` int(11) NOT NULL,
  `idFactura` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `compra`
--

INSERT INTO `compra` (`idCompra`, `fechaCompra`, `idProducto`, `cantProducto`, `idTipoCompra`, `idCliente`, `idEmpleado`, `idFactura`) VALUES
(1, '2024-05-29 20:40:00', 6, 6, 1, 2, 1, 1),
(2, '2024-05-29 20:40:00', 3, 1, 1, 2, 1, 1),
(3, '2024-05-29 20:50:00', 2, 1, 1, 2, 1, 2),
(4, '2024-06-19 17:55:00', 1, 2, 2, 1, 2|, 4);



-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `idRol` int(11) NOT NULL,
  `rol` varchar(25) NOT NULL,
  `idTipoUsuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`idRol`, `rol`, `idTipoUsuario`) VALUES
(1, 'Administrador', 1),
(2, 'Cajero', 1),
(3, 'Operador Logística', 1),
(4, 'Cliente', 2);


-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idUsuario` int(11) NOT NULL,
  `idPersona` int(11) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `usuario` varchar(14) NOT NULL,
  `contrasena` varchar(60) NOT NULL,
  `fechaCreacion` datetime NOT NULL,
  `fechaModificacion` datetime NOT NULL,
  `idRol` int(11) NOT NULL,
  `idEstado` int(11) NOT NULL,
  `idTipoUsuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `idPersona`, `correo`, `usuario`, `contrasena`, `fechaCreacion`, `fechaModificacion`, `idRol`, `idEstado`, `idTipoUsuario`) VALUES
(1, 1, 'compra.virtual@lotosystem.com', 'Compra Virtual', '$2a$12$AsfL4/Ro0YFJo0UlM5woWuHM6TTbOjRPp5ZfXNc3VnCXFeWJ5M5wK', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 1, 1, 1),
(2, 2, 'cliente.local@lotosystem.com', 'Venta Física', '$2a$12$yQwQLHcwJrmroJUZIC52puD6yYpLXaXwGloQW003vJmqM4EfaB6He', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 4, 1, 2),
(3, 3, 'amdin@lotosystem.com', 'Admin', '$2a$12$YlAaCqNYo7QTdU4J3Lpky.ZyaK5HHS5KiKIPQ2v4JTzWYN6YJ9ip.', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 1, 1, 1),
(4, 4, 'cajero@lotosystem.com', 'Cajero', '$2a$12$EjUOR9MUNp4sePeJhe.cxOkkdZ7ADGgkpCFL4tAut2L0cdwM6u2x2', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 2, 1, 1),
(5, 5, 'operador.logistico@lotosystem.com', 'Operador', '$2a$12$K27Y0yJHEOiKxqmabDJaZuEeeWH6FadEiao5ciqGRJauOG9Zaa2C.', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 3, 1, 1),
(6, 6, 'cliente@gmail.com', 'Cliente', '$2a$12$ENo0oRnNhGuZuQBVrMr.GuY56iFigsFLz23emFycJgvc67NQLQWqm', '2024-04-06 23:48:00', '2024-04-06 23:48:00', 4, 1, 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD PRIMARY KEY (`idAlmacen`),
  ADD KEY `fk_almacen_direccion_idx` (`idDireccion`);

--
-- Indices de la tabla `barrio`
--
ALTER TABLE `barrio`
  ADD PRIMARY KEY (`idBarrio`),
  ADD KEY `fk_barrio_ciudad1_idx` (`idCiudad`);

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`idCargo`);

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD KEY `fk_Carrito_Cliente1_idx` (`idCliente`),
  ADD KEY `fk_Carrito_Producto1_idx` (`idProducto`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idCategoria`),
  ADD KEY `fk_Categoria_Estado1_idx` (`idEstado`);

--
-- Indices de la tabla `ciudad`
--
ALTER TABLE `ciudad`
  ADD PRIMARY KEY (`idCiudad`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`idCliente`),
  ADD KEY `fk_Cliente_Persona1_idx` (`idPersona`);

--
-- Indices de la tabla `complemento`
--
ALTER TABLE `complemento`
  ADD PRIMARY KEY (`idComplemento`);

--
-- Indices de la tabla `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`idCompra`),
  ADD KEY `fk_Compras_Producto1_idx` (`idProducto`),
  ADD KEY `fk_Compras_TipoCompra1_idx` (`idTipoCompra`),
  ADD KEY `fk_Compras_Empleado1_idx` (`idEmpleado`),
  ADD KEY `fk_Compra_Factura1_idx` (`idFactura`),
  ADD KEY `fk_Compra_Cliente1_idx` (`idCliente`);

--
-- Indices de la tabla `direccion`
--
ALTER TABLE `direccion`
  ADD PRIMARY KEY (`idDireccion`),
  ADD KEY `fk_direccion_tipoVia1_idx` (`idTipoViaPcpal`),
  ADD KEY `fk_direccion_tipoVia2_idx` (`idTipoViaSec`),
  ADD KEY `fk_direccion_complemento1_idx` (`idComplemento`),
  ADD KEY `fk_direccion_barrio1_idx` (`idBarrio`),
  ADD KEY `fk_direccion_Persona1_idx` (`idPersona`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`idEmpleado`),
  ADD KEY `fk_Empleado_Persona1_idx` (`idPersona`),
  ADD KEY `fk_Empleado_Cargo1_idx` (`idCargo`);

--
-- Indices de la tabla `envio`
--
ALTER TABLE `envio`
  ADD PRIMARY KEY (`idEnvio`),
  ADD KEY `fk_Envio_EstadoEnvio1_idx` (`idEstadoEnvio`),
  ADD KEY `fk_Envio_Direccion1_idx` (`idDireccion`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`idEstado`);

--
-- Indices de la tabla `estadoEnvio`
--
ALTER TABLE `estadoEnvio`
  ADD PRIMARY KEY (`idEstadoEnvio`);

--
-- Indices de la tabla `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`idFactura`),
  ADD KEY `fk_Factura_Envio1_idx` (`idEnvio`);

--
-- Indices de la tabla `genero`
--
ALTER TABLE `genero`
  ADD PRIMARY KEY (`idGenero`);

--
-- Indices de la tabla `persona`
--
ALTER TABLE `persona`
  ADD PRIMARY KEY (`idPersona`),
  ADD UNIQUE KEY `idPersona_UNIQUE` (`docPersona`),
  ADD KEY `fk_persona_tipoDoc1_idx` (`idTipoDoc`),
  ADD KEY `fk_persona_tipoPersona1_idx` (`idTipoPersona`),
  ADD KEY `fk_persona_genero1_idx` (`idGenero`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`idProducto`),
  ADD KEY `fk_Producto_Almacen1_idx` (`idAlmacen`),
  ADD KEY `fk_Producto_Categoria1_idx` (`idCategoria`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`idRol`),
  ADD KEY `fk_rol_tipoUsuario1_idx` (`idTipoUsuario`);

--
-- Indices de la tabla `tipoCompra`
--
ALTER TABLE `tipoCompra`
  ADD PRIMARY KEY (`idTipoCompra`);

--
-- Indices de la tabla `tipoDoc`
--
ALTER TABLE `tipoDoc`
  ADD PRIMARY KEY (`idTipoDoc`);

--
-- Indices de la tabla `tipoPersona`
--
ALTER TABLE `tipoPersona`
  ADD PRIMARY KEY (`idTipoPersona`);

--
-- Indices de la tabla `tipoUsuario`
--
ALTER TABLE `tipoUsuario`
  ADD PRIMARY KEY (`idTipoUsuario`);

--
-- Indices de la tabla `tipoVia`
--
ALTER TABLE `tipoVia`
  ADD PRIMARY KEY (`idTipoVia`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD KEY `fk_Usuario_Persona1_idx` (`idPersona`),
  ADD KEY `fk_Usuario_Rol1_idx` (`idRol`),
  ADD KEY `fk_Usuario_Estado1_idx` (`idEstado`),
  ADD KEY `fk_usuario_tipoUsuario1_idx` (`idTipoUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacen`
--
ALTER TABLE `almacen`
  MODIFY `idAlmacen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `barrio`
--
ALTER TABLE `barrio`
  MODIFY `idBarrio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `idCargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `idCategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ciudad`
--
ALTER TABLE `ciudad`
  MODIFY `idCiudad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `idCliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `complemento`
--
ALTER TABLE `complemento`
  MODIFY `idComplemento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `compra`
--
ALTER TABLE `compra`
  MODIFY `idCompra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `direccion`
--
ALTER TABLE `direccion`
  MODIFY `idDireccion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `idEmpleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `envio`
--
ALTER TABLE `envio`
  MODIFY `idEnvio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `idEstado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estadoEnvio`
--
ALTER TABLE `estadoEnvio`
  MODIFY `idEstadoEnvio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `idFactura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `genero`
--
ALTER TABLE `genero`
  MODIFY `idGenero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `persona`
--
ALTER TABLE `persona`
  MODIFY `idPersona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `idProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `idRol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipoCompra`
--
ALTER TABLE `tipoCompra`
  MODIFY `idTipoCompra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipoDoc`
--
ALTER TABLE `tipoDoc`
  MODIFY `idTipoDoc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tipoPersona`
--
ALTER TABLE `tipoPersona`
  MODIFY `idTipoPersona` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipoUsuario`
--
ALTER TABLE `tipoUsuario`
  MODIFY `idTipoUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipoVia`
--
ALTER TABLE `tipoVia`
  MODIFY `idTipoVia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD CONSTRAINT `fk_almacen_direccion` FOREIGN KEY (`idDireccion`) REFERENCES `direccion` (`idDireccion`);

--
-- Filtros para la tabla `barrio`
--
ALTER TABLE `barrio`
  ADD CONSTRAINT `fk_barrio_ciudad1` FOREIGN KEY (`idCiudad`) REFERENCES `ciudad` (`idCiudad`);

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `fk_Carrito_Cliente1` FOREIGN KEY (`idCliente`) REFERENCES `cliente` (`idCliente`),
  ADD CONSTRAINT `fk_Carrito_Producto1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`);

--
-- Filtros para la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD CONSTRAINT `fk_Categoria_Estado1` FOREIGN KEY (`idEstado`) REFERENCES `estado` (`idEstado`);

--
-- Filtros para la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `fk_Cliente_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`);

--
-- Filtros para la tabla `compra`
--
ALTER TABLE `compra`
  ADD CONSTRAINT `fk_Compra_Cliente1` FOREIGN KEY (`idCliente`) REFERENCES `cliente` (`idCliente`),
  ADD CONSTRAINT `fk_Compra_Factura1` FOREIGN KEY (`idFactura`) REFERENCES `factura` (`idFactura`),
  ADD CONSTRAINT `fk_Compras_Empleado1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`),
  ADD CONSTRAINT `fk_Compras_Producto1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`),
  ADD CONSTRAINT `fk_Compras_TipoCompra1` FOREIGN KEY (`idTipoCompra`) REFERENCES `tipoCompra` (`idTipoCompra`);

--
-- Filtros para la tabla `direccion`
--
ALTER TABLE `direccion`
  ADD CONSTRAINT `fk_direccion_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`),
  ADD CONSTRAINT `fk_direccion_barrio1` FOREIGN KEY (`idBarrio`) REFERENCES `barrio` (`idBarrio`),
  ADD CONSTRAINT `fk_direccion_complemento1` FOREIGN KEY (`idComplemento`) REFERENCES `complemento` (`idComplemento`),
  ADD CONSTRAINT `fk_direccion_tipoVia1` FOREIGN KEY (`idTipoViaPcpal`) REFERENCES `tipoVia` (`idTipoVia`),
  ADD CONSTRAINT `fk_direccion_tipoVia2` FOREIGN KEY (`idTipoViaSec`) REFERENCES `tipoVia` (`idTipoVia`);

--
-- Filtros para la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD CONSTRAINT `fk_Empleado_Cargo1` FOREIGN KEY (`idCargo`) REFERENCES `cargo` (`idCargo`),
  ADD CONSTRAINT `fk_Empleado_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`);

--
-- Filtros para la tabla `envio`
--
ALTER TABLE `envio`
  ADD CONSTRAINT `fk_Envio_Direccion1` FOREIGN KEY (`idDireccion`) REFERENCES `direccion` (`idDireccion`),
  ADD CONSTRAINT `fk_Envio_EstadoEnvio1` FOREIGN KEY (`idEstadoEnvio`) REFERENCES `estadoEnvio` (`idEstadoEnvio`);

--
-- Filtros para la tabla `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `fk_Factura_Envio1` FOREIGN KEY (`idEnvio`) REFERENCES `envio` (`idEnvio`);

--
-- Filtros para la tabla `persona`
--
ALTER TABLE `persona`
  ADD CONSTRAINT `fk_persona_genero1` FOREIGN KEY (`idGenero`) REFERENCES `genero` (`idGenero`),
  ADD CONSTRAINT `fk_persona_tipoDoc1` FOREIGN KEY (`idTipoDoc`) REFERENCES `tipoDoc` (`idTipoDoc`),
  ADD CONSTRAINT `fk_persona_tipoPersona1` FOREIGN KEY (`idTipoPersona`) REFERENCES `tipoPersona` (`idTipoPersona`);

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `fk_Producto_Almacen1` FOREIGN KEY (`idAlmacen`) REFERENCES `almacen` (`idAlmacen`),
  ADD CONSTRAINT `fk_Producto_Categoria1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`);

--
-- Filtros para la tabla `rol`
--
ALTER TABLE `rol`
  ADD CONSTRAINT `fk_rol_tipoUsuario1` FOREIGN KEY (`idTipoUsuario`) REFERENCES `tipoUsuario` (`idTipoUsuario`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_Usuario_Estado1` FOREIGN KEY (`idEstado`) REFERENCES `estado` (`idEstado`),
  ADD CONSTRAINT `fk_Usuario_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`),
  ADD CONSTRAINT `fk_Usuario_Rol1` FOREIGN KEY (`idRol`) REFERENCES `rol` (`idRol`),
  ADD CONSTRAINT `fk_usuario_tipoUsuario1` FOREIGN KEY (`idTipoUsuario`) REFERENCES `tipoUsuario` (`idTipoUsuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
