-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3308
-- Время создания: Июн 28 2026 г., 16:14
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `royal_suit`
--

-- --------------------------------------------------------

--
-- Структура таблицы `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(120) DEFAULT NULL,
  `city` varchar(120) NOT NULL,
  `street` varchar(190) NOT NULL,
  `house` varchar(40) NOT NULL,
  `apartment` varchar(40) DEFAULT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id_category` int(11) NOT NULL,
  `name_category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id_category`, `name_category`) VALUES
(1, 'Мужские костюмы'),
(2, 'Женские костюмы'),
(3, 'Карнавальные костюмы');

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id_favorite` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `id_feedback` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `feedback`
--

INSERT INTO `feedback` (`id_feedback`, `id_user`, `username`, `email`, `message_text`) VALUES
(1, 2, 'Дмитрий', 'kuleshov@mail.ru', 'Нужна примерка.'),
(2, NULL, 'Анна', 'anna@list.ru', 'Есть исторические костюмы?'),
(3, 3, 'Артур', 'gerlach@gmail.com', 'Все отлично!');

-- --------------------------------------------------------

--
-- Структура таблицы `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(40) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status_order` varchar(20) NOT NULL DEFAULT 'Новая'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id_order`, `id_user`, `created_at`, `status_order`) VALUES
(1, 2, '2026-06-14 17:10:19', 'В обработке'),
(2, 3, '2026-06-14 17:10:19', 'Новая'),
(3, 2, '2026-06-14 17:10:19', 'Завершена');

-- --------------------------------------------------------

--
-- Структура таблицы `order_details`
--

CREATE TABLE `order_details` (
  `id_detail` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `id_suit` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_details`
--

INSERT INTO `order_details` (`id_detail`, `id_order`, `id_suit`, `start_date`, `end_date`) VALUES
(1, 1, 1, '2026-06-15', '2026-06-17'),
(2, 2, 2, '2026-06-20', '2026-06-22'),
(3, 3, 3, '2026-06-01', '2026-06-02');

-- --------------------------------------------------------

--
-- Структура таблицы `suits`
--

CREATE TABLE `suits` (
  `id_suit` int(11) NOT NULL,
  `name_suit` varchar(100) NOT NULL,
  `description_suit` text DEFAULT NULL,
  `id_category` int(11) NOT NULL,
  `price_rental` decimal(10,2) NOT NULL,
  `image_suit` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `suits`
--

INSERT INTO `suits` (`id_suit`, `name_suit`, `description_suit`, `id_category`, `price_rental`, `image_suit`) VALUES
(1, 'Премиальный Смокинг', 'Классический черный смокинг.', 1, 7500.00, 'smoking.jpg'),
(2, 'Вечернее Платье \"Роял\"', 'Изящное бархатное платье.', 2, 9000.00, 'royal_dress.jpg'),
(3, 'Костюм Графа Дракулы', 'Тематический наряд.', 3, 4500.00, 'dracula.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `suit_sizes`
--

CREATE TABLE `suit_sizes` (
  `id_size` int(11) NOT NULL,
  `id_suit` int(11) NOT NULL,
  `size_value` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `suit_sizes`
--

INSERT INTO `suit_sizes` (`id_size`, `id_suit`, `size_value`) VALUES
(1, 1, '50'),
(2, 1, '52'),
(3, 2, 'S'),
(4, 2, 'M'),
(5, 3, 'L');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `login_user` varchar(50) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `password_user` varchar(255) NOT NULL,
  `role_user` varchar(20) NOT NULL DEFAULT 'Пользователь'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `first_name`, `last_name`, `login_user`, `phone`, `password_user`, `role_user`) VALUES
(1, 'admin', NULL, 'admin@royalsuit.ru', NULL, '$2y$10$hxfbHBicwooz8BHfwExsrOVdESpBSHUUnp/kPy7VhSKa4RHNBIZti', 'Администратор'),
(2, 'kuleshov', NULL, 'kuleshov@mail.ru', NULL, '$2y$10$z1ck1VO7oj2khZr8RIqQIeGufLhKabjCDXYPn7YvfAF4U9p9G9wpi', 'Пользователь'),
(3, 'gerlach', NULL, 'gerlach@gmail.com', NULL, 'user2', 'Пользователь');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_active_orders`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_active_orders` (
`id_order` int(11)
,`login_user` varchar(50)
,`created_at` datetime
,`status_order` varchar(20)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_catalog_details`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_catalog_details` (
`id_suit` int(11)
,`name_suit` varchar(100)
,`name_category` varchar(50)
,`price_rental` decimal(10,2)
,`description_suit` text
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_category_stats`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_category_stats` (
`name_category` varchar(50)
,`total_suits` bigint(21)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_registered_feedback`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_registered_feedback` (
`id_feedback` int(11)
,`login_user` varchar(50)
,`username` varchar(50)
,`email` varchar(100)
,`message_text` text
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_rental_report`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_rental_report` (
`id_detail` int(11)
,`login_user` varchar(50)
,`name_suit` varchar(100)
,`start_date` date
,`end_date` date
,`price_rental` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Структура для представления `view_active_orders`
--
DROP TABLE IF EXISTS `view_active_orders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_active_orders`  AS SELECT `o`.`id_order` AS `id_order`, `u`.`login_user` AS `login_user`, `o`.`created_at` AS `created_at`, `o`.`status_order` AS `status_order` FROM (`orders` `o` join `users` `u` on(`o`.`id_user` = `u`.`id_user`)) WHERE `o`.`status_order` <> 'Завершена' ;

-- --------------------------------------------------------

--
-- Структура для представления `view_catalog_details`
--
DROP TABLE IF EXISTS `view_catalog_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_catalog_details`  AS SELECT `s`.`id_suit` AS `id_suit`, `s`.`name_suit` AS `name_suit`, `c`.`name_category` AS `name_category`, `s`.`price_rental` AS `price_rental`, `s`.`description_suit` AS `description_suit` FROM (`suits` `s` join `categories` `c` on(`s`.`id_category` = `c`.`id_category`)) ;

-- --------------------------------------------------------

--
-- Структура для представления `view_category_stats`
--
DROP TABLE IF EXISTS `view_category_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_category_stats`  AS SELECT `c`.`name_category` AS `name_category`, count(`s`.`id_suit`) AS `total_suits` FROM (`categories` `c` left join `suits` `s` on(`c`.`id_category` = `s`.`id_category`)) GROUP BY `c`.`id_category` ;

-- --------------------------------------------------------

--
-- Структура для представления `view_registered_feedback`
--
DROP TABLE IF EXISTS `view_registered_feedback`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_registered_feedback`  AS SELECT `f`.`id_feedback` AS `id_feedback`, `u`.`login_user` AS `login_user`, `f`.`username` AS `username`, `f`.`email` AS `email`, `f`.`message_text` AS `message_text` FROM (`feedback` `f` join `users` `u` on(`f`.`id_user` = `u`.`id_user`)) ;

-- --------------------------------------------------------

--
-- Структура для представления `view_rental_report`
--
DROP TABLE IF EXISTS `view_rental_report`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_rental_report`  AS SELECT `od`.`id_detail` AS `id_detail`, `u`.`login_user` AS `login_user`, `s`.`name_suit` AS `name_suit`, `od`.`start_date` AS `start_date`, `od`.`end_date` AS `end_date`, `s`.`price_rental` AS `price_rental` FROM (((`order_details` `od` join `orders` `o` on(`od`.`id_order` = `o`.`id_order`)) join `users` `u` on(`o`.`id_user` = `u`.`id_user`)) join `suits` `s` on(`od`.`id_suit` = `s`.`id_suit`)) ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_addresses_user_id` (`user_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_category`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id_favorite`),
  ADD UNIQUE KEY `uq_favorites_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_favorites_user_id` (`user_id`),
  ADD KEY `idx_favorites_product_id` (`product_id`);

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id_feedback`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notifications_user_id` (`user_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `id_suit` (`id_suit`);

--
-- Индексы таблицы `suits`
--
ALTER TABLE `suits`
  ADD PRIMARY KEY (`id_suit`),
  ADD KEY `id_category` (`id_category`);

--
-- Индексы таблицы `suit_sizes`
--
ALTER TABLE `suit_sizes`
  ADD PRIMARY KEY (`id_size`),
  ADD KEY `id_suit` (`id_suit`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `login_user` (`login_user`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id_category` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id_favorite` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id_feedback` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `suits`
--
ALTER TABLE `suits`
  MODIFY `id_suit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `suit_sizes`
--
ALTER TABLE `suit_sizes`
  MODIFY `id_size` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `fk_addresses_user_existing` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `fk_favorites_suit_existing` FOREIGN KEY (`product_id`) REFERENCES `suits` (`id_suit`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favorites_user_existing` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user_existing` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`id_suit`) REFERENCES `suits` (`id_suit`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `suits`
--
ALTER TABLE `suits`
  ADD CONSTRAINT `suits_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `suit_sizes`
--
ALTER TABLE `suit_sizes`
  ADD CONSTRAINT `suit_sizes_ibfk_1` FOREIGN KEY (`id_suit`) REFERENCES `suits` (`id_suit`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
