CREATE DATABASE IF NOT EXISTS `goods_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `goods_db`;

CREATE TABLE IF NOT EXISTS `categories` (
  `catid`   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `catname` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `goods` (
  `goodsid`     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `namemodel`   VARCHAR(150) NOT NULL,
  `catid`       INT UNSIGNED NOT NULL,
  `Image`       VARCHAR(255) NOT NULL DEFAULT '',
  `price`       FLOAT        NOT NULL DEFAULT 0,
  `description` TEXT         NULL,
  CONSTRAINT `fk_goods_category`
    FOREIGN KEY (`catid`) REFERENCES `categories` (`catid`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `categories` (`catid`, `catname`) VALUES
  (1, 'Механічні годинники'),
  (2, 'Кварцові годинники'),
  (3, 'Спортивні та дайверські'),
  (4, 'Смарт-годинники'),
  (5, 'Аксесуари та ремінці');

INSERT IGNORE INTO `goods` (`goodsid`, `namemodel`, `catid`, `Image`, `price`, `description`) VALUES
  (1,  'Tissot Le Locle Automatic',   1, '13.jpg',    695.00,  'Класичний механічний годинник з автопідзаводом.'),
  (2,  'Orient Bambino V4',           1, 'upload/orient-bambino.jpg',     245.00,  'Механіка зі шкіряним ремінцем та купольним склом.'),
  (3,  'Seiko Presage Cocktail Time', 1, 'upload/seiko-presage.jpg',      430.00,  'Японський калібр із фактурним циферблатом.'),

  (4,  'Citizen Eco-Drive Classic',   2, 'upload/citizen-ecodrive.jpg',   280.00,  'Сонячне живлення без заміни батареї.'),
  (5,  'Longines Conquest Quartz',    2, 'upload/longines-conquest.jpg',  980.00,  'Тонкий корпус та сапфірове скло.'),
  (6,  'Tissot PR 100 Chronograph',   2, 'upload/tissot-pr100.jpg',       410.00,  'Кварцовий хронограф із тахіметром.'),

  (7,  'Casio G-Shock GA-2100',       3, 'upload/gshock-ga2100.jpg',      150.00,  'Ударостійкий корпус Carbon Core Guard.'),
  (8,  'Seiko Prospex Diver',         3, 'upload/seiko-prospex.jpg',      560.00,  'Водозахист 200 м для занурень.'),
  (9,  'Citizen Promaster Marine',    3, 'upload/citizen-promaster.jpg',  390.00,  'Люмінесцентні мітки та односпрямований безель.'),

  (10, 'Apple Watch Series 10',       4, 'upload/apple-watch-s10.jpg',    429.00,  'OLED-дисплей, датчики здоров’я та GPS.'),
  (11, 'Garmin Fenix 8',              4, 'upload/garmin-fenix-8.jpg',     999.00,  'Навігація, мультиспорт та автономність до тижнів.'),
  (12, 'Samsung Galaxy Watch Ultra',  4, 'upload/galaxy-watch-ultra.jpg', 649.00,  'Титановий корпус та розширена аналітика.'),

  (13, 'Шкіряний ремінець 20 мм',     5, 'upload/strap-leather-20.jpg',    45.00,  'Натуральна шкіра з швидкознімними шпильками.'),
  (14, 'Сталевий браслет Міланське', 5, 'upload/strap-milanese.jpg',      65.00,  'Плетений браслет з нержавіючої сталі.'),
  (15, 'Шкатулка для 6 годинників',   5, 'upload/watch-box-6.jpg',         85.00,  'Органайзер з оксамитовою підкладкою.');