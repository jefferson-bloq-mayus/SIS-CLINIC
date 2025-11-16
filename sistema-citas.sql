-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.43 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.12.0.7122
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para sistema-citas
CREATE DATABASE IF NOT EXISTS `sistema-citas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `sistema-citas`;

-- Volcando estructura para tabla sistema-citas.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `aid` int NOT NULL AUTO_INCREMENT,
  `aemail` varchar(100) DEFAULT NULL,
  `apassword` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`aid`),
  UNIQUE KEY `aemail` (`aemail`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.admin: ~1 rows (aproximadamente)
INSERT INTO `admin` (`aid`, `aemail`, `apassword`) VALUES
	(1, 'admin@demo.com', 'admin123');

-- Volcando estructura para tabla sistema-citas.appointment
CREATE TABLE IF NOT EXISTS `appointment` (
  `appoid` int NOT NULL AUTO_INCREMENT,
  `pid` int DEFAULT NULL,
  `apponum` int DEFAULT NULL,
  `scheduleid` int DEFAULT NULL,
  `appodate` date DEFAULT NULL,
  PRIMARY KEY (`appoid`),
  KEY `pid` (`pid`),
  KEY `scheduleid` (`scheduleid`),
  CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`pid`) REFERENCES `patient` (`pid`),
  CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`scheduleid`) REFERENCES `schedule` (`scheduleid`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.appointment: ~4 rows (aproximadamente)
INSERT INTO `appointment` (`appoid`, `pid`, `apponum`, `scheduleid`, `appodate`) VALUES
	(1, 1, 1, 1, '2025-11-12'),
	(23, 2, NULL, 8, '2025-11-14'),
	(25, 2, NULL, 5, '2025-11-14'),
	(26, 2, NULL, 6, '2025-11-14');

-- Volcando estructura para tabla sistema-citas.doctor
CREATE TABLE IF NOT EXISTS `doctor` (
  `docid` int NOT NULL AUTO_INCREMENT,
  `docemail` varchar(100) DEFAULT NULL,
  `docname` varchar(100) DEFAULT NULL,
  `docpassword` varchar(100) DEFAULT NULL,
  `docnic` varchar(20) DEFAULT NULL,
  `doctel` varchar(20) DEFAULT NULL,
  `specialties` int DEFAULT NULL,
  PRIMARY KEY (`docid`),
  UNIQUE KEY `docemail` (`docemail`),
  KEY `specialties` (`specialties`),
  CONSTRAINT `doctor_ibfk_1` FOREIGN KEY (`specialties`) REFERENCES `specialties` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.doctor: ~3 rows (aproximadamente)
INSERT INTO `doctor` (`docid`, `docemail`, `docname`, `docpassword`, `docnic`, `doctel`, `specialties`) VALUES
	(1, 'doctor@demo.com', 'Dra. María Salud', 'doctor123', '12345678', '999111222', 1),
	(2, 'albertodoc@gmail.com', 'jesus alberto', '12345', '78954621', '958745623', 2),
	(3, 'Elespuru@gmail.com', 'Ramiro Augusto Elespuru Vargas', '12345', '75698546', '985632547', 19);

-- Volcando estructura para tabla sistema-citas.patient
CREATE TABLE IF NOT EXISTS `patient` (
  `pid` int NOT NULL AUTO_INCREMENT,
  `pemail` varchar(100) DEFAULT NULL,
  `pname` varchar(100) DEFAULT NULL,
  `ppassword` varchar(100) DEFAULT NULL,
  `paddress` varchar(255) DEFAULT NULL,
  `pnic` varchar(20) DEFAULT NULL,
  `pdob` date DEFAULT NULL,
  `ptel` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`pid`),
  UNIQUE KEY `pemail` (`pemail`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.patient: ~2 rows (aproximadamente)
INSERT INTO `patient` (`pid`, `pemail`, `pname`, `ppassword`, `paddress`, `pnic`, `pdob`, `ptel`) VALUES
	(1, 'paciente@demo.com', 'Carlos Pérez', 'paciente123', 'Av. Principal 123', '87654321', '1990-01-01', '999222333'),
	(2, 'jeffersoncayani@gmail.com', 'Jefferson Cayani', '12345', 'Las Flores A 17 (Terminal)', '72654504', '2000-06-14', '921755166');

-- Volcando estructura para tabla sistema-citas.schedule
CREATE TABLE IF NOT EXISTS `schedule` (
  `scheduleid` int NOT NULL AUTO_INCREMENT,
  `docid` int DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `scheduledate` date DEFAULT NULL,
  `scheduletime` time DEFAULT NULL,
  `nop` int DEFAULT NULL,
  PRIMARY KEY (`scheduleid`),
  KEY `docid` (`docid`),
  CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`docid`) REFERENCES `doctor` (`docid`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.schedule: ~7 rows (aproximadamente)
INSERT INTO `schedule` (`scheduleid`, `docid`, `title`, `scheduledate`, `scheduletime`, `nop`) VALUES
	(1, 1, 'Consulta General', '2025-11-13', '09:00:00', 5),
	(4, 3, 'pediatria', '2025-11-17', '08:00:00', 5),
	(5, 2, 'cardiologia', '2025-11-14', '09:00:00', 1),
	(6, 1, 'Medicina General', '2025-11-15', '08:00:00', 1),
	(7, 1, 'Medicina General', '2025-11-15', '10:00:00', 1),
	(8, 1, 'consulta general', '2025-11-15', '09:00:00', 1),
	(9, 3, 'pediatria', '2025-11-15', '09:30:00', 1);

-- Volcando estructura para tabla sistema-citas.specialties
CREATE TABLE IF NOT EXISTS `specialties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sname` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.specialties: ~22 rows (aproximadamente)
INSERT INTO `specialties` (`id`, `sname`) VALUES
	(1, 'Medicina General'),
	(2, 'Cardiología'),
	(3, 'Anestesiología'),
	(4, 'Dermatología'),
	(5, 'Endocrinología'),
	(6, 'Gastroenterología'),
	(7, 'Geriatría'),
	(8, 'Ginecología y Obstetricia'),
	(9, 'Medicina de Emergencia'),
	(10, 'Medicina Familiar'),
	(11, 'Medicina Interna'),
	(12, 'Medicina Nuclear'),
	(13, 'Medicina Deportiva'),
	(14, 'Nefrología'),
	(15, 'Neumología'),
	(16, 'Neurología'),
	(17, 'Oftalmología'),
	(18, 'Oncología'),
	(19, 'Pediatría'),
	(20, 'Psiquiatría'),
	(21, 'Ortopedia'),
	(22, 'Otorrinolaringología');

-- Volcando estructura para tabla sistema-citas.webuser
CREATE TABLE IF NOT EXISTS `webuser` (
  `email` varchar(100) NOT NULL,
  `usertype` char(1) NOT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla sistema-citas.webuser: ~6 rows (aproximadamente)
INSERT INTO `webuser` (`email`, `usertype`) VALUES
	('admin@demo.com', 'a'),
	('albertodoc@gmail.com', 'd'),
	('doctor@demo.com', 'd'),
	('Elespuru@gmail.com', 'd'),
	('jeffersoncayani@gmail.com', 'p'),
	('paciente@demo.com', 'p');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
