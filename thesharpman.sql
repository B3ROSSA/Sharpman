-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 03 2024 г., 16:54
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `thesharpman`
--

-- --------------------------------------------------------

--
-- Структура таблицы `appointments`
--

CREATE TABLE `appointments` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `schedule_id` int NOT NULL,
  `service_id` int DEFAULT NULL,
  `time` time NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `barber_id` int DEFAULT NULL,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_phone` varchar(18) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `schedule_id`, `service_id`, `time`, `status`, `barber_id`, `client_name`, `client_phone`) VALUES
(298449, 1, 17, 16, '10:00:00', 1, 4, NULL, NULL),
(298450, NULL, 17, NULL, '11:00:00', 0, NULL, NULL, NULL),
(298451, NULL, 17, NULL, '12:00:00', 0, NULL, NULL, NULL),
(298452, NULL, 17, NULL, '13:00:00', 0, NULL, NULL, NULL),
(298453, NULL, 17, NULL, '14:00:00', 0, NULL, NULL, NULL),
(298454, NULL, 17, NULL, '15:00:00', 0, NULL, NULL, NULL),
(298455, NULL, 17, NULL, '16:00:00', 0, NULL, NULL, NULL),
(298456, NULL, 17, NULL, '17:00:00', 0, NULL, NULL, NULL),
(298457, NULL, 17, NULL, '18:00:00', 0, NULL, NULL, NULL),
(298458, NULL, 17, NULL, '19:00:00', 0, NULL, NULL, NULL),
(298459, NULL, 17, NULL, '20:00:00', 0, NULL, NULL, NULL),
(298460, NULL, 18, NULL, '10:00:00', 0, NULL, NULL, NULL),
(298461, NULL, 18, NULL, '11:00:00', 0, NULL, NULL, NULL),
(298462, NULL, 18, NULL, '12:00:00', 0, NULL, NULL, NULL),
(298463, NULL, 18, NULL, '13:00:00', 0, NULL, NULL, NULL),
(298464, NULL, 18, NULL, '14:00:00', 0, NULL, NULL, NULL),
(298465, NULL, 18, NULL, '15:00:00', 0, NULL, NULL, NULL),
(298466, NULL, 18, NULL, '16:00:00', 0, NULL, NULL, NULL),
(298467, NULL, 18, NULL, '17:00:00', 0, NULL, NULL, NULL),
(298468, NULL, 18, NULL, '18:00:00', 0, NULL, NULL, NULL),
(298469, NULL, 18, NULL, '19:00:00', 0, NULL, NULL, NULL),
(298470, NULL, 18, NULL, '20:00:00', 0, NULL, NULL, NULL),
(298471, NULL, 19, NULL, '10:00:00', 0, NULL, NULL, NULL),
(298472, NULL, 19, NULL, '11:00:00', 0, NULL, NULL, NULL),
(298473, NULL, 19, NULL, '12:00:00', 0, NULL, NULL, NULL),
(298474, NULL, 19, NULL, '13:00:00', 0, NULL, NULL, NULL),
(298475, NULL, 19, NULL, '14:00:00', 0, NULL, NULL, NULL),
(298476, NULL, 19, NULL, '15:00:00', 0, NULL, NULL, NULL),
(298477, NULL, 19, NULL, '16:00:00', 0, NULL, NULL, NULL),
(298478, NULL, 19, NULL, '17:00:00', 0, NULL, NULL, NULL),
(298479, NULL, 19, NULL, '18:00:00', 0, NULL, NULL, NULL),
(298480, NULL, 19, NULL, '19:00:00', 0, NULL, NULL, NULL),
(298481, NULL, 19, NULL, '20:00:00', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `appointments_barbers`
--

CREATE TABLE `appointments_barbers` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `appointments_barbers`
--

INSERT INTO `appointments_barbers` (`id`, `user_id`, `full_name`) VALUES
(4, 2, 'борис усольцев'),
(5, 4, 'иван злобин');

-- --------------------------------------------------------

--
-- Структура таблицы `appointments_dates`
--

CREATE TABLE `appointments_dates` (
  `id` int NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `appointments_dates`
--

INSERT INTO `appointments_dates` (`id`, `date`) VALUES
(38, '2024-05-03'),
(39, '2024-05-04'),
(40, '2024-05-05'),
(41, '2024-05-06'),
(42, '2024-05-07'),
(43, '2024-05-08'),
(44, '2024-05-09'),
(45, '2024-05-10'),
(46, '2024-05-11'),
(47, '2024-05-12'),
(48, '2024-05-13'),
(49, '2024-05-14'),
(50, '2024-05-15'),
(51, '2024-05-16'),
(52, '2024-05-17'),
(53, '2024-05-18'),
(54, '2024-05-19'),
(55, '2024-05-20'),
(56, '2024-05-21'),
(57, '2024-05-22'),
(58, '2024-05-23'),
(59, '2024-05-24'),
(60, '2024-05-25'),
(61, '2024-05-26'),
(62, '2024-05-27'),
(63, '2024-05-28'),
(64, '2024-05-29'),
(65, '2024-05-30'),
(66, '2024-05-31'),
(67, '2024-06-01');

-- --------------------------------------------------------

--
-- Структура таблицы `appointments_schedule`
--

CREATE TABLE `appointments_schedule` (
  `id` int NOT NULL,
  `barber_id` int NOT NULL,
  `date_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `appointments_schedule`
--

INSERT INTO `appointments_schedule` (`id`, `barber_id`, `date_id`) VALUES
(17, 4, 39),
(18, 5, 44),
(19, 5, 47);

-- --------------------------------------------------------

--
-- Структура таблицы `barbers`
--

CREATE TABLE `barbers` (
  `id` int NOT NULL,
  `barber_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barber_description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `barber_img` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `barbers`
--

INSERT INTO `barbers` (`id`, `barber_name`, `barber_description`, `barber_img`) VALUES
(1, 'Иван Злобин', 'Опытный барбер с 10 летним стажем, специализируется на классических мужских стрижках и бритье бритвой. Внимателен к деталям и всегда стремится к идеальному результату.', 'b1.jpg'),
(2, 'Даниил Калинин', 'Творческий барбер с уникальным стилем и видением моды. Владеет техникой стрижки под настроение и всегда готов предложить Вам нестандартные решения.', 'b2.jpg'),
(3, 'Дмитрий Соколов', 'Мастер бородатого и усатого стиля, обладает умением создавать индивидуальные образы для каждого клиента. Отличается высокой точностью и профессионализмом.', 'b3.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`) VALUES
(1, 'berossa@list.ru');

-- --------------------------------------------------------

--
-- Структура таблицы `services`
--

CREATE TABLE `services` (
  `id` int NOT NULL,
  `service_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_category` int NOT NULL,
  `service_price` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `services`
--

INSERT INTO `services` (`id`, `service_name`, `service_category`, `service_price`) VALUES
(1, 'Стрижка мужская', 1, '1400'),
(2, 'Стрижка детская (до 12 лет)', 1, '700'),
(3, 'Стрижка под машинку', 1, '700'),
(4, 'Бритьё королевское', 1, '1100'),
(5, 'Бритьё головы по-королевски', 1, '1100'),
(6, 'Оформление бороды', 1, '700'),
(7, 'Камуфляж седины (голова)', 2, '1000-2000'),
(8, 'Камуфляж седины (борода)', 2, '600'),
(9, 'Мытьё и укладка', 2, '400'),
(10, 'BLACK MASK (Чёрная маска)', 2, '600'),
(11, 'Бритьё головы по-королевски', 2, '1100'),
(12, 'Оформление бровей', 2, '500'),
(13, 'Друг + Друг', 3, '2000'),
(14, 'Папа + Сын', 3, '1700'),
(15, 'Стрижка + Оформление бороды', 3, '1700'),
(16, 'Стрижка + королевское бритьё', 3, '1800');

-- --------------------------------------------------------

--
-- Структура таблицы `services_categories`
--

CREATE TABLE `services_categories` (
  `id` int NOT NULL,
  `services_category_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `services_categories`
--

INSERT INTO `services_categories` (`id`, `services_category_name`) VALUES
(1, 'основные'),
(2, 'ДополнительныЕ'),
(3, 'Комплексные');

-- --------------------------------------------------------

--
-- Структура таблицы `stocks`
--

CREATE TABLE `stocks` (
  `id` int NOT NULL,
  `stock_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_description` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_img` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `stocks`
--

INSERT INTO `stocks` (`id`, `stock_title`, `stock_description`, `stock_img`) VALUES
(1, 'Подарочный сертификат', 'Бессрочные подарочные сертификаты, номинал которых можно потратить на услуги. Сертификаты можно приобрести у менеджера в нашем барбершопе. Важно: скидки и акции не суммируются, при оплате сертификатом скидки не действуют.', 'sertificate.png'),
(2, 'Абонементы на услуги', 'Бессрочные абонементы на определенные услуги и определённое количество посещений, которые действуют только в филиале продажи и помогают сэкономить денежные средства.', 'tickets.png'),
(3, 'Приведи друга', 'Вместе - выгоднее! :) Приводите к нам друга, который ранее не был у нас, и получайте бесплатную стрижку. Важно: скидки и акции не суммируются, друг должен быть в филиале впервые и визиты на обе стрижки должны быть в один день.', 'add__friends.png');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `isAdmin` int NOT NULL DEFAULT '0',
  `user_status` int NOT NULL DEFAULT '1',
  `surname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patronymic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `isAdmin`, `user_status`, `surname`, `name`, `patronymic`, `email`, `phone`, `password`, `avatar`) VALUES
(1, 0, 1, 'пуртов', 'евгений', 'сергеевич', 'berossa@list.ru', '+7 (111)-111-11-11', '4297f44b13955235245b2497399d7a93', '6630c0ae65a50.jpeg'),
(2, 0, 2, 'усольцев', 'борис', 'евгеньевич', 'vermsar@gmail.com', '+7 (333)-333-33-33', 'e6053eb8d35e02ae40beeeacef203c1a', '662e81f26922e.jpeg'),
(3, 1, 3, '', 'Администратор', NULL, 'admin@mail.ru', '+7 (777)-777-77-77', 'e020590f0e18cd6053d7ae0e0a507609', '6630ccba02b95.jpeg'),
(4, 0, 2, 'злобин', 'иван', NULL, 'brbr@mail.ru', '+7 (111)-111-11-11', '51f1d86e0ac1c4e106cfcfbabfa7e269', 'default.png');

-- --------------------------------------------------------

--
-- Структура таблицы `user_statuses`
--

CREATE TABLE `user_statuses` (
  `id` int NOT NULL,
  `user__status__name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `user_statuses`
--

INSERT INTO `user_statuses` (`id`, `user__status__name`) VALUES
(1, 'Пользователь'),
(2, 'Барбер'),
(3, 'Администратор'),
(4, 'новый страус');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `schedule_id` (`schedule_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `barber_id` (`barber_id`);

--
-- Индексы таблицы `appointments_barbers`
--
ALTER TABLE `appointments_barbers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `appointments_dates`
--
ALTER TABLE `appointments_dates`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `appointments_schedule`
--
ALTER TABLE `appointments_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barber_id` (`barber_id`),
  ADD KEY `date_id` (`date_id`);

--
-- Индексы таблицы `barbers`
--
ALTER TABLE `barbers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_category` (`service_category`);

--
-- Индексы таблицы `services_categories`
--
ALTER TABLE `services_categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_status` (`user_status`);

--
-- Индексы таблицы `user_statuses`
--
ALTER TABLE `user_statuses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=298482;

--
-- AUTO_INCREMENT для таблицы `appointments_barbers`
--
ALTER TABLE `appointments_barbers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `appointments_dates`
--
ALTER TABLE `appointments_dates`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT для таблицы `appointments_schedule`
--
ALTER TABLE `appointments_schedule`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблицы `barbers`
--
ALTER TABLE `barbers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `services_categories`
--
ALTER TABLE `services_categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `user_statuses`
--
ALTER TABLE `user_statuses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `appointments_schedule` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_5` FOREIGN KEY (`barber_id`) REFERENCES `appointments_barbers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `appointments_barbers`
--
ALTER TABLE `appointments_barbers`
  ADD CONSTRAINT `appointments_barbers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `appointments_schedule`
--
ALTER TABLE `appointments_schedule`
  ADD CONSTRAINT `appointments_schedule_ibfk_2` FOREIGN KEY (`date_id`) REFERENCES `appointments_dates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointments_schedule_ibfk_3` FOREIGN KEY (`barber_id`) REFERENCES `appointments_barbers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`service_category`) REFERENCES `services_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`user_status`) REFERENCES `user_statuses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
