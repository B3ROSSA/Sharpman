-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Май 01 2024 г., 00:20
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
(1, 0, 1, 'пуртов', 'евгений', 'сергеевич', 'berossa@list.ru', '+7 (111)-111-11-11', 'bf58ed35d81845bf6965d80bbbfb7a6b', '6630c0ae65a50.jpeg'),
(2, 0, 1, 'усольцев', 'борис', 'евгеньевич', 'vermsar@gmail.com', '+7 (333)-333-33-33', 'e6053eb8d35e02ae40beeeacef203c1a', '662e81f26922e.jpeg'),
(3, 1, 3, '', 'Администратор', NULL, 'admin@mail.ru', '+7 (777)-777-77-77', 'e020590f0e18cd6053d7ae0e0a507609', '6630ccba02b95.jpeg');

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user_statuses`
--
ALTER TABLE `user_statuses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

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
