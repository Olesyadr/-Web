-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 16 2026 г., 23:40
-- Версия сервера: 8.0.24
-- Версия PHP: 7.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `atelle_db`
--
CREATE DATABASE IF NOT EXISTS `atelle_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `atelle_db`;

-- --------------------------------------------------------

--
-- Структура таблицы `temp_cart`
--

CREATE TABLE `temp_cart` (
  `id` int NOT NULL,
  `услуга` varchar(255) NOT NULL,
  `количество` int NOT NULL,
  `цена` decimal(10,2) NOT NULL,
  `сессия` varchar(255) DEFAULT NULL,
  `дата_добавления` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MEMORY DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `клиенты`
--

CREATE TABLE `клиенты` (
  `id` int UNSIGNED NOT NULL,
  `логин` varchar(50) NOT NULL,
  `пароль` varchar(255) NOT NULL,
  `имя` varchar(100) NOT NULL,
  `фамилия` varchar(100) NOT NULL,
  `телефон` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `адрес` text,
  `дата_регистрации` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Таблица клиентов ателье';

--
-- Дамп данных таблицы `клиенты`
--

INSERT INTO `клиенты` (`id`, `логин`, `пароль`, `имя`, `фамилия`, `телефон`, `email`, `адрес`, `дата_регистрации`) VALUES
(2, 'sob123', '$2y$10$UOCqEmnBSZcT3LiyL882wuz1v509jrpfJDmOnoRAm9MfUggiYtsVm', 'Василиса', 'Складская', '+7890000009', 'skladskay@mail.com', '', '2026-03-29 18:45:40'),
(3, 'sb1234', '$2y$10$WN3hdiwsUE3abp2QgHvEE.e25Rc7Nnty/.P6Drb09OMUzXopSix.i', 'Катерина', 'Складская', '+7890000000', 'skld23@mail.com', '', '2026-03-31 15:36:46'),
(5, 'sob1237', '$2y$10$6c3taObkQFSqxfVSejFiVeZv3h37HhHj57ST9FMCuR0NLt3uF8LsK', 'Василиса', 'Тест', '+7890000032', 'skladskay1@mail.com', NULL, '2026-04-07 16:15:13'),
(6, 'sob1236', '$2y$10$YpjIUi0Y0Q9NqgDDACRjAeRBRryl1NvS2oD6bNj3KJLhwp6HiJ33.', 'Тест', 'Тест', '+7890000025', 'skladskay6@mail.com', NULL, '2026-04-07 16:17:21');

-- --------------------------------------------------------

--
-- Структура таблицы `заказы`
--

CREATE TABLE `заказы` (
  `id` int UNSIGNED NOT NULL,
  `клиент_id` int UNSIGNED NOT NULL,
  `сотрудник_id` int UNSIGNED DEFAULT NULL,
  `дата_заказа` datetime DEFAULT CURRENT_TIMESTAMP,
  `срок_выполнения` date DEFAULT NULL COMMENT 'Дата, когда заказ должен быть готов',
  `статус` enum('новый','в работе','готов','выдан') DEFAULT 'новый',
  `общая_сумма` decimal(10,2) DEFAULT NULL,
  `комментарий` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Заказы клиентов';

--
-- Дамп данных таблицы `заказы`
--

INSERT INTO `заказы` (`id`, `клиент_id`, `сотрудник_id`, `дата_заказа`, `срок_выполнения`, `статус`, `общая_сумма`, `комментарий`) VALUES
(1, 2, NULL, '2026-03-30 19:45:45', NULL, 'новый', '12000.00', ''),
(2, 2, NULL, '2026-03-31 15:34:11', NULL, 'новый', '10000.00', ''),
(3, 2, NULL, '2026-04-02 14:51:24', NULL, 'в работе', '6200.00', '');

-- --------------------------------------------------------

--
-- Структура таблицы `новости`
--

CREATE TABLE `новости` (
  `id` int NOT NULL,
  `заголовок` varchar(150) NOT NULL,
  `текст` text NOT NULL,
  `дата_публикации` datetime DEFAULT CURRENT_TIMESTAMP,
  `картинка` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `новости`
--

INSERT INTO `новости` (`id`, `заголовок`, `текст`, `дата_публикации`, `картинка`) VALUES
(1, 'Открытие весенней коллекции', 'Мы начали пошив легких платьев и костюмов.', '2026-03-03 12:00:00', NULL),
(2, 'Скидка 10% на ремонт одежды', '', '2026-03-10 13:00:00', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `состав_заказа`
--

CREATE TABLE `состав_заказа` (
  `id` int UNSIGNED NOT NULL,
  `заказ_id` int UNSIGNED NOT NULL,
  `услуга_id` int UNSIGNED NOT NULL,
  `ткань_id` int UNSIGNED DEFAULT NULL,
  `количество` int DEFAULT '1' COMMENT 'Количество одинаковых услуг',
  `метров_ткани` decimal(10,2) DEFAULT NULL COMMENT 'Сколько метров ткани нужно',
  `цена_в_заказе` decimal(10,2) NOT NULL COMMENT 'Цена на момент оформления'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Детали заказа';

--
-- Дамп данных таблицы `состав_заказа`
--

INSERT INTO `состав_заказа` (`id`, `заказ_id`, `услуга_id`, `ткань_id`, `количество`, `метров_ткани`, `цена_в_заказе`) VALUES
(1, 1, 2, 1, 1, NULL, '12000.00'),
(2, 2, 1, 2, 1, NULL, '8500.00'),
(3, 2, 4, 6, 1, NULL, '1500.00'),
(4, 3, 9, 4, 1, NULL, '1200.00'),
(5, 3, 5, 4, 1, NULL, '5000.00');

-- --------------------------------------------------------

--
-- Структура таблицы `сотрудники`
--

CREATE TABLE `сотрудники` (
  `id` int UNSIGNED NOT NULL,
  `имя` varchar(100) NOT NULL,
  `фамилия` varchar(100) NOT NULL,
  `должность` varchar(100) NOT NULL,
  `телефон` varchar(20) DEFAULT NULL,
  `дата_приема` date DEFAULT NULL,
  `зарплата` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Сотрудники ателье';

-- --------------------------------------------------------

--
-- Структура таблицы `услуги`
--

CREATE TABLE `услуги` (
  `id` int UNSIGNED NOT NULL,
  `название` varchar(200) NOT NULL,
  `описание` mediumtext,
  `фото` varchar(255) DEFAULT NULL,
  `цена` decimal(10,2) NOT NULL,
  `часы_выполнения` int DEFAULT NULL COMMENT 'Время выполнения в часах',
  `категория` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Услуги ателье';

--
-- Дамп данных таблицы `услуги`
--

INSERT INTO `услуги` (`id`, `название`, `описание`, `фото`, `цена`, `часы_выполнения`, `категория`) VALUES
(1, 'Пошив вечернего платья', 'Индивидуальный пошив вечернего платья любой сложности. Работа с шелком, кружевом, декор.', 'uploads/dress1.jpg', '8500.00', 12, 'Пошив'),
(2, 'Пошив делового костюма', 'Классический женский или мужской костюм. Пиджак + брюки или юбка.', 'uploads/costume.jpg', '12000.00', 16, 'Пошив'),
(3, 'Пошив свадебного платья', 'Эксклюзивное свадебное платье по вашему эскизу. Примерки, подгонка.', 'uploads/dress2.jpg', '25000.00', 30, 'Пошив'),
(4, 'Ремонт одежды', 'Укорочение брюк, ушив по фигуре, замена молнии, ремонт подкладки.', NULL, '1500.00', 2, 'Ремонт'),
(5, 'Реставрация винтажной одежды', 'Восстановление старых вещей, замена фурнитуры, укрепление ткани.', NULL, '5000.00', 6, 'Реставрация'),
(6, 'Пошив пальто', 'Классическое пальто или тренчкот. Выбор ткани, фурнитуры.', 'uploads/coat.jpg', '18000.00', 20, 'Пошив'),
(7, 'Пошив юбки', 'Юбка карандаш, солнце-клеш, плиссе. Любая длина и фасон.', 'uploads/skirt.jpg', '3510.00', 5, 'Пошив'),
(8, 'Химчистка одежды', 'Профессиональная химчистка деликатных тканей. Пятновыведение.', NULL, '2010.00', 2, 'Ремонт'),
(9, 'Подгонка по фигуре', 'Подгонка готового изделия по фигуре. Ушив, укорачивание.', NULL, '1220.00', 1, 'Ремонт'),
(10, 'Консультация дизайнера', 'Помощь в выборе фасона, ткани, фурнитуры. Создание эскиза.', NULL, '1020.00', 1, 'Консультация');

-- --------------------------------------------------------

--
-- Структура таблицы `ткани`
--

CREATE TABLE `ткани` (
  `id` int UNSIGNED NOT NULL,
  `название` varchar(200) NOT NULL,
  `цвет` varchar(50) DEFAULT NULL,
  `состав` varchar(200) DEFAULT NULL COMMENT 'Состав ткани',
  `цена_за_метр` decimal(10,2) NOT NULL,
  `остаток_метров` decimal(10,2) DEFAULT '0.00' COMMENT 'Остаток на складе'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Ткани в наличии';

--
-- Дамп данных таблицы `ткани`
--

INSERT INTO `ткани` (`id`, `название`, `цвет`, `состав`, `цена_за_метр`, `остаток_метров`) VALUES
(1, 'Шерсть костюмная', 'Тёмно-синий', '80% шерсть, 20% полиэстер', '1200.00', '50.50'),
(2, 'Шёлк натуральный', 'Бордовый', '100% шёлк', '2500.00', '25.00'),
(3, 'Хлопок плотный', 'Белый', '100% хлопок', '450.00', '100.00'),
(4, 'Бархат', 'Чёрный', '95% вискоза, 5% эластан', '1800.00', '30.00'),
(5, 'Лён натуральный', 'Бежевый', '100% лён', '850.00', '45.50'),
(6, 'Атлас', 'Золотистый', '100% полиэстер', '650.00', '60.00'),
(7, 'Кашемир', 'Серый', '70% кашемир, 30% шерсть', '3500.00', '15.00'),
(8, 'Джинсовая ткань', 'Синий', '98% хлопок, 2% эластан', '750.00', '80.00'),
(9, 'Шифон', 'Розовый', '100% полиэстер', '550.00', '40.00'),
(10, 'Подкладочная ткань', 'Чёрный', '100% ацетат', '351.00', '120.00');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `temp_cart`
--
ALTER TABLE `temp_cart`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `клиенты`
--
ALTER TABLE `клиенты`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `логин` (`логин`);

--
-- Индексы таблицы `заказы`
--
ALTER TABLE `заказы`
  ADD PRIMARY KEY (`id`),
  ADD KEY `сотрудник_id` (`сотрудник_id`),
  ADD KEY `fk_orders_clients` (`клиент_id`);

--
-- Индексы таблицы `новости`
--
ALTER TABLE `новости`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `состав_заказа`
--
ALTER TABLE `состав_заказа`
  ADD PRIMARY KEY (`id`),
  ADD KEY `заказ_id` (`заказ_id`),
  ADD KEY `услуга_id` (`услуга_id`),
  ADD KEY `ткань_id` (`ткань_id`);

--
-- Индексы таблицы `сотрудники`
--
ALTER TABLE `сотрудники`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `услуги`
--
ALTER TABLE `услуги`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `ткани`
--
ALTER TABLE `ткани`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `temp_cart`
--
ALTER TABLE `temp_cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `клиенты`
--
ALTER TABLE `клиенты`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `заказы`
--
ALTER TABLE `заказы`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `новости`
--
ALTER TABLE `новости`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `состав_заказа`
--
ALTER TABLE `состав_заказа`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `сотрудники`
--
ALTER TABLE `сотрудники`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `услуги`
--
ALTER TABLE `услуги`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `ткани`
--
ALTER TABLE `ткани`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `заказы`
--
ALTER TABLE `заказы`
  ADD CONSTRAINT `fk_orders_clients` FOREIGN KEY (`клиент_id`) REFERENCES `клиенты` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `заказы_ibfk_2` FOREIGN KEY (`сотрудник_id`) REFERENCES `сотрудники` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `состав_заказа`
--
ALTER TABLE `состав_заказа`
  ADD CONSTRAINT `состав_заказа_ibfk_1` FOREIGN KEY (`заказ_id`) REFERENCES `заказы` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `состав_заказа_ibfk_2` FOREIGN KEY (`услуга_id`) REFERENCES `услуги` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `состав_заказа_ibfk_3` FOREIGN KEY (`ткань_id`) REFERENCES `ткани` (`id`) ON DELETE SET NULL;
--
-- База данных: `drozdova`
--
CREATE DATABASE IF NOT EXISTS `drozdova` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `drozdova`;
--
-- База данных: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Структура таблицы `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int NOT NULL,
  `dbase` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT '',
  `user` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int UNSIGNED NOT NULL,
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `column_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT '',
  `transformation_options` varchar(255) COLLATE utf8_bin NOT NULL DEFAULT '',
  `input_transformation` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__designer_coords`
--

CREATE TABLE `pma__designer_coords` (
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `x` int DEFAULT NULL,
  `y` int DEFAULT NULL,
  `v` tinyint DEFAULT NULL,
  `h` tinyint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Table coordinates for Designer';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `db` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `table` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL,
  `sqlquery` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `page_nr` int UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

--
-- Дамп данных таблицы `pma__pdf_pages`
--

INSERT INTO `pma__pdf_pages` (`db_name`, `page_nr`, `page_descr`) VALUES
('atelle_db', 1, 'Схема');

-- --------------------------------------------------------

--
-- Структура таблицы `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) COLLATE utf8_bin NOT NULL,
  `tables` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Дамп данных таблицы `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"atelle_db\",\"table\":\"\\u043a\\u043b\\u0438\\u0435\\u043d\\u0442\\u044b\"},{\"db\":\"atelle_db\",\"table\":\"\\u043d\\u043e\\u0432\\u043e\\u0441\\u0442\\u0438\"},{\"db\":\"atelle_db\",\"table\":\"\\u0437\\u0430\\u043a\\u0430\\u0437\\u044b\"},{\"db\":\"atelle_db\",\"table\":\"\\u0443\\u0441\\u043b\\u0443\\u0433\\u0438\"},{\"db\":\"atelle_db\",\"table\":\"\\u0441\\u043e\\u0441\\u0442\\u0430\\u0432_\\u0437\\u0430\\u043a\\u0430\\u0437\\u0430\"},{\"db\":\"atelle_db\",\"table\":\"temp_cart\"},{\"db\":\"atelle_db\",\"table\":\"\\u0442\\u043a\\u0430\\u043d\\u0438\"},{\"db\":\"atelle_db\",\"table\":\"\\u0441\\u043e\\u0442\\u0440\\u0443\\u0434\\u043d\\u0438\\u043a\\u0438\"},{\"db\":\"information_schema\",\"table\":\"KEY_COLUMN_USAGE\"},{\"db\":\"phpmyadmin\",\"table\":\"pma__designer_coords\"}]');

-- --------------------------------------------------------

--
-- Структура таблицы `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `master_table` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `master_field` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `foreign_db` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `foreign_table` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `foreign_field` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `pdf_page_number` int NOT NULL DEFAULT '0',
  `x` float UNSIGNED NOT NULL DEFAULT '0',
  `y` float UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

--
-- Дамп данных таблицы `pma__table_coords`
--

INSERT INTO `pma__table_coords` (`db_name`, `table_name`, `pdf_page_number`, `x`, `y`) VALUES
('atelle_db', 'temp_cart', 1, 0, 1),
('atelle_db', 'заказы', 1, 326, 260),
('atelle_db', 'клиенты', 1, 46, 39),
('atelle_db', 'состав_заказа', 1, 426, 0),
('atelle_db', 'сотрудники', 1, 68, 271),
('atelle_db', 'ткани', 1, 735, 187),
('atelle_db', 'услуги', 1, 741, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT '',
  `display_field` varchar(64) COLLATE utf8_bin NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) COLLATE utf8_bin NOT NULL,
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL,
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL,
  `prefs` text COLLATE utf8_bin NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

--
-- Дамп данных таблицы `pma__table_uiprefs`
--

INSERT INTO `pma__table_uiprefs` (`username`, `db_name`, `table_name`, `prefs`, `last_update`) VALUES
('root', 'atelle_db', 'услуги', '{\"sorted_col\":\"`\\u0443\\u0441\\u043b\\u0443\\u0433\\u0438`.`\\u043a\\u0430\\u0442\\u0435\\u0433\\u043e\\u0440\\u0438\\u044f` ASC\"}', '2026-03-29 15:52:19');

-- --------------------------------------------------------

--
-- Структура таблицы `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) COLLATE utf8_bin NOT NULL,
  `table_name` varchar(64) COLLATE utf8_bin NOT NULL,
  `version` int UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text COLLATE utf8_bin NOT NULL,
  `schema_sql` text COLLATE utf8_bin,
  `data_sql` longtext COLLATE utf8_bin,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') COLLATE utf8_bin DEFAULT NULL,
  `tracking_active` int UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Структура таблицы `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) COLLATE utf8_bin NOT NULL,
  `timevalue` timestamp NOT NULL,
  `config_data` text COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Дамп данных таблицы `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2026-06-16 20:39:48', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"ru\"}');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Индексы таблицы `pma__designer_coords`
--
ALTER TABLE `pma__designer_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Индексы таблицы `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Индексы таблицы `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Индексы таблицы `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Индексы таблицы `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Индексы таблицы `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Индексы таблицы `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Индексы таблицы `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Индексы таблицы `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Индексы таблицы `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
