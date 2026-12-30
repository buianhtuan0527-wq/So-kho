SET NAMES utf8mb4;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `accounts` (
  `AccountID` int(11) NOT NULL AUTO_INCREMENT,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `PhoneNumber` varchar(10) NOT NULL,
  `Sex` varchar(20) DEFAULT NULL,
  `DateOfBirth` date DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `CreateAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`AccountID`),
  UNIQUE KEY `UserName` (`UserName`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `accounts` (`AccountID`, `UserName`, `Password`, `Name`, `PhoneNumber`, `Sex`, `DateOfBirth`, `Address`, `CreateAt`) VALUES
(5, 'tuan111033', '$2y$12$gjEJj5ZOo5zop0Tpx4p2D.nHfcUXHHDYRiefylNVMoP4Iw1AhbyLy', 'Tuấn Bùi Anh', '0366187054', 'Nam', '2005-05-27', 'Hải Phòng', '2026-12-28 00:00:00'),
(6, 'admin', '$2y$12$IAfWX0QCherCQ1lg.eroB.GQoWKNUMB13X3qgld2Lzx4gjOJJI7E6', 'Tuấn Bùi Anh', '0366187054', 'Nam', '2026-12-05', 'Hải Phòng', '2026-12-30 00:00:00');

CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL AUTO_INCREMENT,
  `AccountID` int(11) NOT NULL,
  `ProductName` varchar(150) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `ImportPrice` decimal(18,0) DEFAULT 0 CHECK (`ImportPrice` >= 0),
  `Quantity` int(11) NOT NULL DEFAULT 0 CHECK (`Quantity` >= 0),
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ProductID`),
  KEY `AccountID` (`AccountID`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`AccountID`) REFERENCES `accounts` (`AccountID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stockmovements` (
  `MovementID` int(11) NOT NULL AUTO_INCREMENT,
  `ProductID` int(11) NOT NULL,
  `MovementType` enum('IN','OUT') NOT NULL,
  `Quantity` int(11) NOT NULL CHECK (`Quantity` > 0),
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`MovementID`),
  KEY `ProductID` (`ProductID`),
  CONSTRAINT `stockmovements_ibfk_1` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `accounts` AUTO_INCREMENT=7;
ALTER TABLE `products` AUTO_INCREMENT=3;

COMMIT;