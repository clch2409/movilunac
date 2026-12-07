-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema movilunac
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema movilunac
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `movilunac` DEFAULT CHARACTER SET utf8 ;
USE `movilunac` ;

-- -----------------------------------------------------
-- Table `movilunac`.`rol`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`rol` (
  `idRol` INT NOT NULL AUTO_INCREMENT,
  `nombreRol` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`idRol`),
  UNIQUE INDEX `nombreRol_UNIQUE` (`nombreRol` ASC) VISIBLE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`usuario`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`usuario` (
  `idUsuario` INT NOT NULL AUTO_INCREMENT,
  `nombreUsuario` VARCHAR(100) NOT NULL,
  `contrasena` VARCHAR(255) NOT NULL,
  `idrol` INT NOT NULL,
  PRIMARY KEY (`idUsuario`),
  UNIQUE INDEX `nombreUsuario_UNIQUE` (`nombreUsuario` ASC) VISIBLE,
  INDEX `idrol_idx` (`idrol` ASC) VISIBLE,
  CONSTRAINT `idRol`
    FOREIGN KEY (`idrol`)
    REFERENCES `movilunac`.`rol` (`idRol`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB
COMMENT = '\n';


-- -----------------------------------------------------
-- Table `movilunac`.`cliente`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`cliente` (
  `idcliente` INT NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apPaterno` VARCHAR(50) NOT NULL,
  `apMaterno` VARCHAR(50) NULL,
  `dni` CHAR(8) NOT NULL,
  `telefono` CHAR(9) NOT NULL,
  `fechaRegistro` DATE NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `idUsuario` INT NOT NULL,
  PRIMARY KEY (`idcliente`),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE,
  UNIQUE INDEX `dni_UNIQUE` (`dni` ASC) VISIBLE,
  INDEX `idUsuario_idx` (`idUsuario` ASC) VISIBLE,
  CONSTRAINT `idUsuarioCliente`
    FOREIGN KEY (`idUsuario`)
    REFERENCES `movilunac`.`usuario` (`idUsuario`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`sede`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`sede` (
  `idSede` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `ciudad` VARCHAR(80) NOT NULL,
  `direccion` VARCHAR(150) NOT NULL,
  `telefono` CHAR(9) NOT NULL,
  `latidud` DECIMAL(10,7) NOT NULL,
  `longitud` DECIMAL(10,7) NOT NULL,
  `estado` ENUM('activa', 'inactiva') NOT NULL,
  PRIMARY KEY (`idSede`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`vendedor`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`vendedor` (
  `idVendedor` INT NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apPaterno` VARCHAR(50) NOT NULL,
  `apMaterno` VARCHAR(50) NULL,
  `dni` CHAR(8) NOT NULL,
  `telefono` CHAR(9) NOT NULL,
  `fechaContratacion` DATE NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `idUsuario` INT NOT NULL,
  `idSede` INT NOT NULL,
  PRIMARY KEY (`idVendedor`),
  UNIQUE INDEX `dni_UNIQUE` (`dni` ASC) VISIBLE,
  UNIQUE INDEX `telefono_UNIQUE` (`telefono` ASC) VISIBLE,
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE,
  INDEX `idUsuario_idx` (`idUsuario` ASC) VISIBLE,
  INDEX `idSede_idx` (`idSede` ASC) VISIBLE,
  CONSTRAINT `idUsuarioVendedor`
    FOREIGN KEY (`idUsuario`)
    REFERENCES `movilunac`.`usuario` (`idUsuario`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idSedeVendedor`
    FOREIGN KEY (`idSede`)
    REFERENCES `movilunac`.`sede` (`idSede`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`ruta`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`ruta` (
  `idRuta` INT NOT NULL AUTO_INCREMENT,
  `idSedeOrigen` INT NOT NULL,
  `idSedeDestino` INT NOT NULL,
  `distanciaKm` DECIMAL(6,1) NOT NULL,
  `duracionMin` INT NOT NULL,
  `precioBase` DECIMAL(8,2) NOT NULL,
  `estado` ENUM('activa', 'inactiva') NULL,
  PRIMARY KEY (`idRuta`),
  INDEX `idSedeOrigin_idx` (`idSedeOrigen` ASC) VISIBLE,
  INDEX `idSedeDestino_idx` (`idSedeDestino` ASC) VISIBLE,
  CONSTRAINT `idSedeOrigen`
    FOREIGN KEY (`idSedeOrigen`)
    REFERENCES `movilunac`.`sede` (`idSede`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idSedeDestino`
    FOREIGN KEY (`idSedeDestino`)
    REFERENCES `movilunac`.`sede` (`idSede`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`bus`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`bus` (
  `idBus` INT NOT NULL AUTO_INCREMENT,
  `placa` VARCHAR(10) NOT NULL,
  `marca` VARCHAR(50) NOT NULL,
  `modelo` VARCHAR(50) NOT NULL,
  `tipo` ENUM('normal', 'ejecutivo') NOT NULL,
  `capacidad` INT NOT NULL,
  `idSede` INT NOT NULL,
  `estado` ENUM('disponible', 'en_viaje', 'mantenimiento') NOT NULL,
  PRIMARY KEY (`idBus`),
  UNIQUE INDEX `placa_UNIQUE` (`placa` ASC) VISIBLE,
  INDEX `idSede_idx` (`idSede` ASC) VISIBLE,
  CONSTRAINT `idSedeBus`
    FOREIGN KEY (`idSede`)
    REFERENCES `movilunac`.`sede` (`idSede`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`asiento`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`asiento` (
  `idAsiento` INT NOT NULL AUTO_INCREMENT,
  `idBus` INT NOT NULL,
  `numero` INT NOT NULL,
  PRIMARY KEY (`idAsiento`),
  INDEX `idBus_idx` (`idBus` ASC) VISIBLE,
  CONSTRAINT `idBusAsiento`
    FOREIGN KEY (`idBus`)
    REFERENCES `movilunac`.`bus` (`idBus`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`conductor`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`conductor` (
  `idConductor` INT NOT NULL AUTO_INCREMENT,
  `nombres` VARCHAR(100) NOT NULL,
  `apPaterno` VARCHAR(50) NOT NULL,
  `apMaterno` VARCHAR(45) NULL,
  `dni` CHAR(8) NOT NULL,
  `fechaContratacion` DATETIME NOT NULL,
  `licencia` VARCHAR(10) NOT NULL,
  `fechaVencimientoLicencia` DATE NOT NULL,
  `telefono` CHAR(9) NOT NULL,
  `idSede` INT NOT NULL,
  `estado` ENUM('disponible', 'en_viaje', 'inactivo') NOT NULL DEFAULT 'disponible',
  `conductorcol` VARCHAR(45) NULL,
  PRIMARY KEY (`idConductor`),
  UNIQUE INDEX `brevete_UNIQUE` (`licencia` ASC) VISIBLE,
  INDEX `idSede_idx` (`idSede` ASC) VISIBLE,
  CONSTRAINT `idSedeConductor`
    FOREIGN KEY (`idSede`)
    REFERENCES `movilunac`.`sede` (`idSede`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`viaje`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`viaje` (
  `idViaje` INT NOT NULL AUTO_INCREMENT,
  `idRuta` INT NOT NULL,
  `idBus` INT NOT NULL,
  `fechaSalida` DATETIME NOT NULL,
  `fechaLlegadaEstimada` DATETIME NOT NULL,
  `precio` DECIMAL(8,2) NOT NULL,
  `estado` ENUM('programado', 'en_curso', 'finalizado', 'cancelado') NOT NULL,
  `idConductor` INT NOT NULL,
  PRIMARY KEY (`idViaje`),
  INDEX `idRuta_idx` (`idRuta` ASC) VISIBLE,
  INDEX `idBus_idx` (`idBus` ASC) VISIBLE,
  INDEX `idConductor_idx` (`idConductor` ASC) VISIBLE,
  CONSTRAINT `idRutaViaje`
    FOREIGN KEY (`idRuta`)
    REFERENCES `movilunac`.`ruta` (`idRuta`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idBusViaje`
    FOREIGN KEY (`idBus`)
    REFERENCES `movilunac`.`bus` (`idBus`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idConductorViaje`
    FOREIGN KEY (`idConductor`)
    REFERENCES `movilunac`.`conductor` (`idConductor`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`boleto`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`boleto` (
  `idBoleto` INT NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(30) NOT NULL,
  `idViaje` INT NOT NULL,
  `idCliente` INT NOT NULL,
  `idVendedor` INT NOT NULL,
  `idAsiento` INT NOT NULL,
  `numeroAsiento` TINYINT UNSIGNED NOT NULL,
  `precio` DECIMAL(8,2) NOT NULL,
  `estado` ENUM('vendido', 'anulado') NOT NULL,
  `fechaVenta` DATE NOT NULL,
  PRIMARY KEY (`idBoleto`),
  UNIQUE INDEX `codigo_UNIQUE` (`codigo` ASC) VISIBLE,
  INDEX `idViaje_idx` (`idViaje` ASC) VISIBLE,
  INDEX `idCliente_idx` (`idCliente` ASC) VISIBLE,
  INDEX `idVendedor_idx` (`idVendedor` ASC) VISIBLE,
  INDEX `idAsiento_idx` (`idAsiento` ASC) VISIBLE,
  CONSTRAINT `idViajeBoleto`
    FOREIGN KEY (`idViaje`)
    REFERENCES `movilunac`.`viaje` (`idViaje`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idClienteBoleto`
    FOREIGN KEY (`idCliente`)
    REFERENCES `movilunac`.`cliente` (`idcliente`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idVendedorBoleto`
    FOREIGN KEY (`idVendedor`)
    REFERENCES `movilunac`.`vendedor` (`idVendedor`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE,
  CONSTRAINT `idAsientoBoleto`
    FOREIGN KEY (`idAsiento`)
    REFERENCES `movilunac`.`asiento` (`idAsiento`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `movilunac`.`pago`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `movilunac`.`pago` (
  `idPago` INT NOT NULL AUTO_INCREMENT,
  `idBoleto` INT NOT NULL,
  `metodo` ENUM('efectivo', 'tarjeta', 'transferencia') NOT NULL,
  `monto` DECIMAL(10,2) NOT NULL,
  `estado` ENUM('pagado', 'anulado') NOT NULL,
  `fechaPago` DATE NOT NULL,
  PRIMARY KEY (`idPago`),
  INDEX `idBoletoPago_idx` (`idBoleto` ASC) VISIBLE,
  CONSTRAINT `idBoletoPago`
    FOREIGN KEY (`idBoleto`)
    REFERENCES `movilunac`.`boleto` (`idBoleto`)
    ON DELETE NO ACTION
    ON UPDATE CASCADE)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
