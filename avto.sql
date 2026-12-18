CREATE DATABASE IF NOT EXISTS `avto`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `avto`;

CREATE TABLE IF NOT EXISTS `auto` (
  `key`   VARCHAR(16)  NOT NULL PRIMARY KEY,
  `marka` VARCHAR(50)  NOT NULL,
  `year`  DATE         NOT NULL,
  `color` VARCHAR(30)  NOT NULL,
  `cost`  INT          NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `supplier` (
  `id`      INT AUTO_INCREMENT PRIMARY KEY,
  `name`    VARCHAR(100) NOT NULL,
  `city`    VARCHAR(60)  NOT NULL,
  `phone`   VARCHAR(30)  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `auto_parts` (
  `id`      INT AUTO_INCREMENT PRIMARY KEY,
  `title`   VARCHAR(100) NOT NULL,
  `article` VARCHAR(50)  NOT NULL,
  `price`   DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `supply` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `supplier_id` INT NOT NULL,
  `part_id`     INT NOT NULL,
  `qty`         INT NOT NULL,
  `supply_date` DATE NOT NULL,
  CONSTRAINT `fk_supply_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `supplier`(`id`),
  CONSTRAINT `fk_supply_part`     FOREIGN KEY (`part_id`)     REFERENCES `auto_parts`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES
  ('A1', 'audi', '0000-00-00', 'red',    70000),
  ('A2', 'ford', '0000-00-00', 'black',  50000),
  ('A3', 'ford', '0000-00-00', 'blue',  150000),
  ('A4', 'reno', '0000-00-00', 'yellow',100000),
  ('A5', 'kia',  '0000-00-00', 'black', 160000);