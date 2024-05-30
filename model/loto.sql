CREATE DATABASE  IF NOT EXISTS `loto_system` ;
USE `loto_system`;

--
-- Table structure for table `estado`
--

DROP TABLE IF EXISTS `estado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estado` (
  `idEstado` int NOT NULL AUTO_INCREMENT,
  `estado` varchar(45) NOT NULL,
  PRIMARY KEY (`idEstado`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estado`
--

LOCK TABLES `estado` WRITE;
/*!40000 ALTER TABLE `estado` DISABLE KEYS */;
INSERT INTO `estado` VALUES (1,'Activo'),(2,'Inactivo');
/*!40000 ALTER TABLE `estado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadoenvio`
--

DROP TABLE IF EXISTS `estadoEnvio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadoEnvio` (
  `idEstadoEnvio` int NOT NULL AUTO_INCREMENT,
  `estadoEnvio` varchar(25) NOT NULL,
  PRIMARY KEY (`idEstadoEnvio`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadoenvio`
--

LOCK TABLES `estadoEnvio` WRITE;
/*!40000 ALTER TABLE `estadoenvio` DISABLE KEYS */;
INSERT INTO `estadoEnvio` VALUES (1,'Cancelado'),(2,'Enviado'),(3,'Entregado'),(4,'Por enviar');
/*!40000 ALTER TABLE `estadoenvio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `genero`
--

DROP TABLE IF EXISTS `genero`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `genero` (
  `idGenero` int NOT NULL AUTO_INCREMENT,
  `genero` varchar(45) NOT NULL,
  `abreviacion` char(1) NOT NULL,
  PRIMARY KEY (`idGenero`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `genero`
--

LOCK TABLES `genero` WRITE;
/*!40000 ALTER TABLE `genero` DISABLE KEYS */;
INSERT INTO `genero` VALUES (1,'Femenino','F'),(2,'Masculino','M'),(3,'Otro','O');
/*!40000 ALTER TABLE `genero` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipocompra`
--

DROP TABLE IF EXISTS `tipoCompra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipoCompra` (
  `idTipoCompra` int NOT NULL AUTO_INCREMENT,
  `tipoCompra` varchar(10) NOT NULL,
  `abreviacion` char(1) NOT NULL,
  PRIMARY KEY (`idTipoCompra`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipocompra`
--

LOCK TABLES `tipoCompra` WRITE;
/*!40000 ALTER TABLE `tipocompra` DISABLE KEYS */;
INSERT INTO `tipoCompra` VALUES (1,'Virtual','V'),(2,'Física','F');
/*!40000 ALTER TABLE `tipocompra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipodoc`
--

DROP TABLE IF EXISTS `tipoDoc`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipoDoc` (
  `idTipoDoc` int NOT NULL AUTO_INCREMENT,
  `tipoDoc` varchar(45) NOT NULL,
  PRIMARY KEY (`idTipoDoc`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipodoc`
--

LOCK TABLES `tipoDoc` WRITE;
/*!40000 ALTER TABLE `tipodoc` DISABLE KEYS */;
INSERT INTO `tipoDoc` VALUES (1,'Cédula de Ciudadanía'),(2,'Cédula de Extranjería'),(3,'NIT'),(4,'Pasaporte'),(5,'Tarjeta de identidad');
/*!40000 ALTER TABLE `tipodoc` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipopersona`
--

DROP TABLE IF EXISTS `tipoPersona`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipoPersona` (
  `idTipoPersona` int NOT NULL AUTO_INCREMENT,
  `tipoPersona` varchar(15) NOT NULL,
  PRIMARY KEY (`idTipoPersona`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipopersona`
--

LOCK TABLES `tipoPersona` WRITE;
/*!40000 ALTER TABLE `tipopersona` DISABLE KEYS */;
INSERT INTO `tipoPersona` VALUES (1,'Natural'),(2,'Juridica');
/*!40000 ALTER TABLE `tipopersona` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipousuario`
--

DROP TABLE IF EXISTS `tipoUsuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipoUsuario` (
  `idTipoUsuario` int NOT NULL AUTO_INCREMENT,
  `tipoUsuario` varchar(15) NOT NULL,
  PRIMARY KEY (`idTipoUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipousuario`
--

LOCK TABLES `tipoUsuario` WRITE;
/*!40000 ALTER TABLE `tipousuario` DISABLE KEYS */;
INSERT INTO `tipoUsuario` VALUES (1,'Corporativo'),(2,'Cliente');
/*!40000 ALTER TABLE `tipousuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipovia`
--

DROP TABLE IF EXISTS `tipoVia`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipoVia` (
  `idTipoVia` int NOT NULL AUTO_INCREMENT,
  `tipoVia` varchar(25) NOT NULL,
  `abreviacion` varchar(5) NOT NULL,
  PRIMARY KEY (`idTipoVia`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipovia`
--

LOCK TABLES `tipoVia` WRITE;
/*!40000 ALTER TABLE `tipovia` DISABLE KEYS */;
INSERT INTO `tipoVia` VALUES (1,'Avenida','AV'),(2,'Autopista','Au'),(3,'Calle','Cl'),(4,'Carrera','Cr'),(5,'Diagonal','Dg'),(6,'Manzana','Mz'),(7,'Transversal','Tr'),(8,'Zapata Gay','ZG');
/*!40000 ALTER TABLE `tipovia` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `ciudad`
--

DROP TABLE IF EXISTS `ciudad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ciudad` (
  `idCiudad` int NOT NULL AUTO_INCREMENT,
  `ciudad` varchar(15) NOT NULL,
  PRIMARY KEY (`idCiudad`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ciudad`
--

LOCK TABLES `ciudad` WRITE;
/*!40000 ALTER TABLE `ciudad` DISABLE KEYS */;
INSERT INTO `ciudad` VALUES (1,'Barranquilla'),(2,'Bogotá'),(3,'Bucaramanga'),(4,'Cali'),(5,'Cartagena'),(6,'Cúcuta'),(7,'Ibagué'),(8,'Manizales'),(9,'Medellín'),(10,'Pereira');
/*!40000 ALTER TABLE `ciudad` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `barrio`
--

DROP TABLE IF EXISTS `barrio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barrio` (
  `idBarrio` int NOT NULL AUTO_INCREMENT,
  `barrio` varchar(45) NOT NULL,
  `idCiudad` int NOT NULL,
  PRIMARY KEY (`idBarrio`),
  KEY `fk_barrio_ciudad1_idx` (`idCiudad`),
  CONSTRAINT `fk_barrio_ciudad1` FOREIGN KEY (`idCiudad`) REFERENCES `ciudad` (`idCiudad`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barrio`
--

LOCK TABLES `barrio` WRITE;
/*!40000 ALTER TABLE `barrio` DISABLE KEYS */;
INSERT INTO `barrio` VALUES (1,'Chapinero',2),(2,'Fontibón',2),(3,'Suba',2),(4,'Teusaquillo',2),(5,'Usaquén',2);
/*!40000 ALTER TABLE `barrio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cargo`
--

DROP TABLE IF EXISTS `cargo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cargo` (
  `idCargo` int NOT NULL AUTO_INCREMENT,
  `cargo` varchar(25) NOT NULL,
  PRIMARY KEY (`idCargo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cargo`
--

LOCK TABLES `cargo` WRITE;
/*!40000 ALTER TABLE `cargo` DISABLE KEYS */;
INSERT INTO `cargo` VALUES (1,'Administrador'),(2,'Asesor'),(3,'Operador Logístico');
/*!40000 ALTER TABLE `cargo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complemento`
--

DROP TABLE IF EXISTS `complemento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complemento` (
  `idComplemento` int NOT NULL AUTO_INCREMENT,
  `complemento` varchar(25) NOT NULL,
  PRIMARY KEY (`idComplemento`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complemento`
--

LOCK TABLES `complemento` WRITE;
/*!40000 ALTER TABLE `complemento` DISABLE KEYS */;
INSERT INTO `complemento` VALUES (1,'Apartamento'),(2,'Bodega'),(3,'Casa'),(4,'Oficina');
/*!40000 ALTER TABLE `complemento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `idCategoria` int NOT NULL AUTO_INCREMENT,
  `categoria` varchar(45) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `idEstado` int NOT NULL,
  PRIMARY KEY (`idCategoria`),
  KEY `fk_Categoria_Estado1_idx` (`idEstado`),
  CONSTRAINT `fk_Categoria_Estado1` FOREIGN KEY (`idEstado`) REFERENCES `estado` (`idEstado`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (1,'Aceites','/loto/assets/images/categorias/Aceites.jpg',1),(2,'Almohadas','/loto/assets/images/categorias/Almohadas.jpg',1),(3,'Difusores','/loto/assets/images/categorias/Difusores.jpg',1),(4,'Jabones','/loto/assets/images/categorias/Jabones.jpg',1),(5,'Velas','/loto/assets/images/categorias/Velas.jpg',1);
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `persona`
--

DROP TABLE IF EXISTS `persona`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `persona` (
  `idPersona` int NOT NULL AUTO_INCREMENT,
  `idTipoDoc` int NOT NULL,
  `docPersona` bigint NOT NULL,
  `idTipoPersona` int NOT NULL,
  `primNombre` varchar(25) NOT NULL,
  `secNombre` varchar(25) DEFAULT NULL,
  `primApellido` varchar(25) NOT NULL,
  `secApellido` varchar(25) NOT NULL,
  `celular` varchar(20) NOT NULL,
  `idGenero` int NOT NULL,
  PRIMARY KEY (`idPersona`),
  UNIQUE KEY `idPersona_UNIQUE` (`docPersona`),
  KEY `fk_persona_tipoDoc1_idx` (`idTipoDoc`),
  KEY `fk_persona_tipoPersona1_idx` (`idTipoPersona`),
  KEY `fk_persona_genero1_idx` (`idGenero`),
  CONSTRAINT `fk_persona_genero1` FOREIGN KEY (`idGenero`) REFERENCES `genero` (`idGenero`),
  CONSTRAINT `fk_persona_tipoDoc1` FOREIGN KEY (`idTipoDoc`) REFERENCES `tipoDoc` (`idTipoDoc`),
  CONSTRAINT `fk_persona_tipoPersona1` FOREIGN KEY (`idTipoPersona`) REFERENCES `tipoPersona` (`idTipoPersona`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `persona`
--

LOCK TABLES `persona` WRITE;
/*!40000 ALTER TABLE `persona` DISABLE KEYS */;
INSERT INTO `persona` VALUES (1,3,123456789,2,'Loto','','','','3010006060',3),(2,1,1007399685,1,'Juan','Felipe','Moreno','Figueroa','3023325657',2),(3,1,1234567890,1,'Esteban','Leonardo','Cárdenas','','123456789',2),(5,1,2345678901,1,'Edwin','Asmed','Tejada','','123456789',2),(6,1,3456789012,1,'Ronal','Santiago','Morales','','123456789',2),(7,1,4567890123,1,'Cristian','Andres','Moreno','','123456789',2),(8,1,1004233933,1,'Esteban','','Moreno','Figueroa','3017280669',2);
/*!40000 ALTER TABLE `persona` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `direccion`
--

DROP TABLE IF EXISTS `direccion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `direccion` (
  `idDireccion` int NOT NULL AUTO_INCREMENT,
  `idPersona` int NOT NULL,
  `idTipoViaPcpal` int NOT NULL,
  `numViaPcpal` varchar(10) NOT NULL,
  `idTipoViaSec` int NOT NULL,
  `numViaSec` varchar(10) NOT NULL,
  `numCasa` varchar(10) NOT NULL,
  `idComplemento` int NOT NULL,
  `idBarrio` int NOT NULL,
  PRIMARY KEY (`idDireccion`),
  KEY `fk_direccion_tipoVia1_idx` (`idTipoViaPcpal`),
  KEY `fk_direccion_tipoVia2_idx` (`idTipoViaSec`),
  KEY `fk_direccion_complemento1_idx` (`idComplemento`),
  KEY `fk_direccion_barrio1_idx` (`idBarrio`),
  KEY `fk_direccion_Persona1_idx` (`idPersona`),
  CONSTRAINT `fk_direccion_barrio1` FOREIGN KEY (`idBarrio`) REFERENCES `barrio` (`idBarrio`),
  CONSTRAINT `fk_direccion_complemento1` FOREIGN KEY (`idComplemento`) REFERENCES `complemento` (`idComplemento`),
  CONSTRAINT `fk_direccion_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`),
  CONSTRAINT `fk_direccion_tipoVia1` FOREIGN KEY (`idTipoViaPcpal`) REFERENCES `tipoVia` (`idTipoVia`),
  CONSTRAINT `fk_direccion_tipoVia2` FOREIGN KEY (`idTipoViaSec`) REFERENCES `tipoVia` (`idTipoVia`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `direccion`
--

LOCK TABLES `direccion` WRITE;
/*!40000 ALTER TABLE `direccion` DISABLE KEYS */;
INSERT INTO `direccion` VALUES (1,1,4,'13',3,'65','10',4,1),(2,8,3,'53B',4,'134F','13',1,3),(3,7,2,'34',3,'33','45',1,3);
/*!40000 ALTER TABLE `direccion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `almacen`
--

DROP TABLE IF EXISTS `almacen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `almacen` (
  `idAlmacen` int NOT NULL AUTO_INCREMENT,
  `almacen` varchar(25) NOT NULL,
  `idDireccion` int NOT NULL,
  PRIMARY KEY (`idAlmacen`),
  KEY `fk_almacen_direccion_idx` (`idDireccion`),
  CONSTRAINT `fk_almacen_direccion` FOREIGN KEY (`idDireccion`) REFERENCES `direccion` (`idDireccion`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;


LOCK TABLES `almacen` WRITE;
INSERT INTO `almacen` VALUES (1,'Almacen Principal Chapine',1);
UNLOCK TABLES;


--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto` (
  `idProducto` int NOT NULL AUTO_INCREMENT,
  `producto` varchar(45) NOT NULL,
  `valorProducto` double NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `cantProducto` int NOT NULL,
  `idAlmacen` int NOT NULL,
  `idCategoria` int NOT NULL,
  PRIMARY KEY (`idProducto`),
  KEY `fk_Producto_Almacen1_idx` (`idAlmacen`),
  KEY `fk_Producto_Categoria1_idx` (`idCategoria`),
  CONSTRAINT `fk_Producto_Almacen1` FOREIGN KEY (`idAlmacen`) REFERENCES `almacen` (`idAlmacen`),
  CONSTRAINT `fk_Producto_Categoria1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES (1,'Almohada De Cuello',25000,'/loto/assets/images/productos/Almohada de cuello.jpg',20,1,2),(2,'Difusor ultrasónico',110000,'/loto/assets/images/productos/Difusor ultrasónico.jpg',18,1,3),(3,'Espuma de baño',40000,'/loto/assets/images/productos/Espuma de baño.jpg',40,1,4),(5,'Jabón Artesanal Romero Menta',18000,NULL,45,1,4),(6,'Aceite esencial de naranja',10000,'/loto/assets/images/productos/Aceite escencial de naranja.jpg',15,1,1);

/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cliente`
--

DROP TABLE IF EXISTS `cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cliente` (
  `idCliente` int NOT NULL AUTO_INCREMENT,
  `idPersona` int NOT NULL,
  PRIMARY KEY (`idCliente`),
  KEY `fk_Cliente_Persona1_idx` (`idPersona`),
  CONSTRAINT `fk_Cliente_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente`
--


LOCK TABLES `cliente` WRITE;
/*!40000 ALTER TABLE `cliente` DISABLE KEYS */;
INSERT INTO `cliente` VALUES (1,8),(2,7);
/*!40000 ALTER TABLE `cliente` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `carrito`
--

DROP TABLE IF EXISTS `carrito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrito` (
  `idCliente` int NOT NULL,
  `idProducto` int NOT NULL,
  `cantidad` int NOT NULL,
  KEY `fk_Carrito_Cliente1_idx` (`idCliente`),
  KEY `fk_Carrito_Producto1_idx` (`idProducto`),
  CONSTRAINT `fk_Carrito_Cliente1` FOREIGN KEY (`idCliente`) REFERENCES `cliente` (`idCliente`),
  CONSTRAINT `fk_Carrito_Producto1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrito`
--

LOCK TABLES `carrito` WRITE;
/*!40000 ALTER TABLE `carrito` DISABLE KEYS */;
/*!40000 ALTER TABLE `carrito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empleado`
--

DROP TABLE IF EXISTS `empleado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `empleado` (
  `idEmpleado` int NOT NULL AUTO_INCREMENT,
  `idPersona` int NOT NULL,
  `idCargo` int NOT NULL,
  PRIMARY KEY (`idEmpleado`),
  KEY `fk_Empleado_Persona1_idx` (`idPersona`),
  KEY `fk_Empleado_Cargo1_idx` (`idCargo`),
  CONSTRAINT `fk_Empleado_Cargo1` FOREIGN KEY (`idCargo`) REFERENCES `cargo` (`idCargo`),
  CONSTRAINT `fk_Empleado_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleado`
--

LOCK TABLES `empleado` WRITE;
/*!40000 ALTER TABLE `empleado` DISABLE KEYS */;
INSERT INTO `empleado` VALUES (1,1,1);
/*!40000 ALTER TABLE `empleado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `envio`
--

DROP TABLE IF EXISTS `envio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `envio` (
  `idEnvio` int NOT NULL AUTO_INCREMENT,
  `idEstadoEnvio` int NOT NULL,
  `fechaEnvio` datetime NOT NULL,
  `fechaActualizacion` datetime NOT NULL,
  `fechaEntrega` datetime NOT NULL,
  `idDireccion` int NOT NULL,
  PRIMARY KEY (`idEnvio`),
  KEY `fk_Envio_EstadoEnvio1_idx` (`idEstadoEnvio`),
  KEY `fk_Envio_Direccion1_idx` (`idDireccion`),
  CONSTRAINT `fk_Envio_Direccion1` FOREIGN KEY (`idDireccion`) REFERENCES `direccion` (`idDireccion`),
  CONSTRAINT `fk_Envio_EstadoEnvio1` FOREIGN KEY (`idEstadoEnvio`) REFERENCES `estadoEnvio` (`idEstadoEnvio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `envio`
--

LOCK TABLES `envio` WRITE;
/*!40000 ALTER TABLE `envio` DISABLE KEYS */;
INSERT INTO `envio` VALUES (1,4,'2024-05-30 08:00:00','2024-05-30 08:00:00','2024-06-01 08:00:00',2),(2,4,'2024-05-30 08:00:00','2024-05-30 08:00:00','2024-06-01 08:00:00',3);
/*!40000 ALTER TABLE `envio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `factura`
--

DROP TABLE IF EXISTS `factura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `factura` (
  `idFactura` int NOT NULL AUTO_INCREMENT,
  `totalProductos` int NOT NULL,
  `totalFactura` double NOT NULL,
  `fechaFactura` datetime NOT NULL,
  `idEnvio` int NOT NULL,
  PRIMARY KEY (`idFactura`),
  KEY `fk_Factura_Envio1_idx` (`idEnvio`),
  CONSTRAINT `fk_Factura_Envio1` FOREIGN KEY (`idEnvio`) REFERENCES `envio` (`idEnvio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `factura`
--

LOCK TABLES `factura` WRITE;
/*!40000 ALTER TABLE `factura` DISABLE KEYS */;
INSERT INTO `factura` VALUES (1,10,40000,'2024-05-29 20:40:00',1),(2,1,110000,'2024-05-29 20:50:00',2);
/*!40000 ALTER TABLE `factura` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `compra`
--

DROP TABLE IF EXISTS `compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compra` (
  `idCompra` int NOT NULL AUTO_INCREMENT,
  `fechaCompra` datetime NOT NULL,
  `idProducto` int NOT NULL,
  `cantProducto` int NOT NULL,
  `idTipoCompra` int NOT NULL,
  `idCliente` int NOT NULL,
  `idEmpleado` int NOT NULL,
  `idFactura` int NOT NULL,
  PRIMARY KEY (`idCompra`),
  KEY `fk_Compras_Producto1_idx` (`idProducto`),
  KEY `fk_Compras_TipoCompra1_idx` (`idTipoCompra`),
  KEY `fk_Compras_Empleado1_idx` (`idEmpleado`),
  KEY `fk_Compra_Factura1_idx` (`idFactura`),
  KEY `fk_Compra_Cliente1_idx` (`idCliente`),
  CONSTRAINT `fk_Compra_Cliente1` FOREIGN KEY (`idCliente`) REFERENCES `cliente` (`idCliente`),
  CONSTRAINT `fk_Compra_Factura1` FOREIGN KEY (`idFactura`) REFERENCES `factura` (`idFactura`),
  CONSTRAINT `fk_Compras_Empleado1` FOREIGN KEY (`idEmpleado`) REFERENCES `empleado` (`idEmpleado`),
  CONSTRAINT `fk_Compras_Producto1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`),
  CONSTRAINT `fk_Compras_TipoCompra1` FOREIGN KEY (`idTipoCompra`) REFERENCES `tipoCompra` (`idTipoCompra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;


--
-- Dumping data for table `compra`
--

LOCK TABLES `compra` WRITE;
/*!40000 ALTER TABLE `compra` DISABLE KEYS */;
INSERT INTO `compra` VALUES (6,'2024-05-29 20:40:00',6,6,1,1,1,1),(7,'2024-05-29 20:40:00',3,1,1,1,1,1),(8,'2024-05-29 20:50:00',2,1,1,2,1,2);
/*!40000 ALTER TABLE `compra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `idRol` int NOT NULL AUTO_INCREMENT,
  `rol` varchar(25) NOT NULL,
  `idTipoUsuario` int NOT NULL,
  PRIMARY KEY (`idRol`),
  KEY `fk_rol_tipoUsuario1_idx` (`idTipoUsuario`),
  CONSTRAINT `fk_rol_tipoUsuario1` FOREIGN KEY (`idTipoUsuario`) REFERENCES `tipoUsuario` (`idTipoUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (1,'Administrador Sistema',1),(2,'Asesor Tienda',1),(3,'Operador Logística',1),(4,'Cliente',2);
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;


--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `idPersona` int NOT NULL,
  `correo` varchar(50) NOT NULL,
  `usuario` varchar(14) NOT NULL,
  `contrasena` varchar(60) NOT NULL,
  `fechaCreacion` datetime NOT NULL,
  `fechaModificacion` datetime NOT NULL,
  `idRol` int NOT NULL,
  `idEstado` int NOT NULL,
  `idTipoUsuario` int NOT NULL,
  PRIMARY KEY (`idUsuario`),
  KEY `fk_Usuario_Persona1_idx` (`idPersona`),
  KEY `fk_Usuario_Rol1_idx` (`idRol`),
  KEY `fk_Usuario_Estado1_idx` (`idEstado`),
  KEY `fk_usuario_tipoUsuario1_idx` (`idTipoUsuario`),
  CONSTRAINT `fk_Usuario_Estado1` FOREIGN KEY (`idEstado`) REFERENCES `estado` (`idEstado`),
  CONSTRAINT `fk_Usuario_Persona1` FOREIGN KEY (`idPersona`) REFERENCES `persona` (`idPersona`),
  CONSTRAINT `fk_Usuario_Rol1` FOREIGN KEY (`idRol`) REFERENCES `rol` (`idRol`),
  CONSTRAINT `fk_usuario_tipoUsuario1` FOREIGN KEY (`idTipoUsuario`) REFERENCES `tipoUsuario` (`idTipoUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,1,'admin@sotosystem.com','loto','$2a$10$ESU4SZNQ2l62VANhF0tOMeXQ5ekB3DvPS7oZV3lrrG1Jc8qQRAom.','2024-04-06 23:48:00','2024-04-06 23:48:00',1,1,1),(2,2,'jnpipe0@gmail.com','Juan1603','$2a$12$wNx0NXppAk5AvkrnWCPAKOLj3O6cITqfjtY.gAmtOcWGYTwYolKJa','2024-04-06 23:48:00','2024-04-06 23:48:00',1,1,1),(3,3,'estebanC2109@gmail.com','estebanSML','$2a$10$GYmpQuDru/q7IkY.xeteZuKNzrzLe0Yd12VCzQkCvzjBI83l8w.mC','2024-04-06 23:48:00','2024-04-06 23:48:00',2,1,1),(4,5,'edwin.tejada1031@gmail.com','EdwinTS','$2a$10$mtu/MBXQASChVRtnPMuFB.G66z1Bv/B7Jbz1Q7ZPDQx7DpLDUqd/.','2024-04-06 23:48:00','2024-04-06 23:48:00',2,1,1),(5,6,'moralesantiago23@gmail.com','SantiagoM','$2a$10$K5IFUOVFOnILEkYu8QGs5eEMz2JZRDtzNzCI0jJ6DHfZ7OouDDLOS','2024-04-06 23:48:00','2024-04-06 23:48:00',3,1,1),(6,7,'kristianmorenog98@gmail.com','CristianMoreno','$2a$10$LdhV0dn3h5Kg59./Af8owOpYvyiEfquouIv1SeE2.XFKBb5nmUtDK','2024-04-06 23:48:00','2024-04-06 23:48:00',4,1,2),(7,8,'estebm711@gmail.com','Esteb716','$2y$10$THHcckoqeidvJDCKj4NLeue0fNt1qkG3W6Hx1sPcm4lq4z4xqPumO','2024-05-19 19:16:23','2024-05-29 01:08:39',4,1,2);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

