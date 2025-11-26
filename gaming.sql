-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Ноя 20 2025 г., 14:48
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `gaming`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bank`
--

CREATE TABLE `bank` (
  `id` int(11) NOT NULL,
  `id_reward` int(11) NOT NULL,
  `total` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `bank`
--

INSERT INTO `bank` (`id`, `id_reward`, `total`) VALUES
(14, 19, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `complete_tasks`
--

CREATE TABLE `complete_tasks` (
  `id` int(11) NOT NULL,
  `id_period` int(11) NOT NULL,
  `id_task` int(11) NOT NULL,
  `date_complete` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `complete_tasks`
--

INSERT INTO `complete_tasks` (`id`, `id_period`, `id_task`, `date_complete`) VALUES
(40, 13, 26, '2025-11-18'),
(42, 13, 28, '2025-11-19'),
(43, 13, 37, '2025-11-19'),
(44, 13, 26, '2025-11-19'),
(45, 13, 30, '2025-11-20');

-- --------------------------------------------------------

--
-- Структура таблицы `levels`
--

CREATE TABLE `levels` (
  `id` int(11) NOT NULL,
  `id_reward` int(11) NOT NULL,
  `status` enum('inprogress','complete') DEFAULT 'inprogress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `levels`
--

INSERT INTO `levels` (`id`, `id_reward`, `status`) VALUES
(1, 19, 'complete'),
(2, 21, 'inprogress'),
(3, 20, 'inprogress'),
(4, 19, 'inprogress'),
(5, 2, 'inprogress'),
(6, 20, 'inprogress'),
(7, 19, 'inprogress'),
(8, 21, 'inprogress'),
(9, 20, 'inprogress'),
(10, 22, 'inprogress'),
(11, 19, 'inprogress'),
(12, 21, 'inprogress'),
(13, 20, 'inprogress'),
(14, 19, 'inprogress'),
(15, 2, 'inprogress'),
(16, 20, 'inprogress'),
(17, 19, 'inprogress'),
(18, 21, 'inprogress'),
(19, 20, 'inprogress'),
(20, 22, 'inprogress'),
(21, 19, 'inprogress'),
(22, 21, 'inprogress'),
(23, 20, 'inprogress'),
(24, 19, 'inprogress'),
(25, 2, 'inprogress'),
(26, 20, 'inprogress'),
(27, 19, 'inprogress'),
(28, 21, 'inprogress'),
(29, 20, 'inprogress'),
(30, 22, 'inprogress');

-- --------------------------------------------------------

--
-- Структура таблицы `period`
--

CREATE TABLE `period` (
  `id` int(11) NOT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `period`
--

INSERT INTO `period` (`id`, `date_start`, `date_end`) VALUES
(13, '2025-11-17', '2025-12-07');

-- --------------------------------------------------------

--
-- Структура таблицы `rewards`
--

CREATE TABLE `rewards` (
  `id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `text` text DEFAULT NULL,
  `img` varchar(500) DEFAULT NULL,
  `status` enum('active','delete') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `rewards`
--

INSERT INTO `rewards` (`id`, `type`, `text`, `img`, `status`) VALUES
(2, 'Мора', '150 рублей на руки или в копилочку', 'Мора.png', 'active'),
(19, 'Пирожное', 'Со спокойной душой скушать самое калорийное пирожное', 'Пирожное.png', 'active'),
(20, 'Кофе', 'Без угрызений выпить чашечку кофе из кофейни', 'Кофе.png', 'active'),
(21, 'Купон на пропуск', 'Отметить ежедневное задание выполненным просто так', 'Купон на пропуск.png', 'active'),
(22, 'Много моры', '500 рублей на руки или в копилочку', 'Много моры.png', 'active');

-- --------------------------------------------------------

--
-- Структура таблицы `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `text` text DEFAULT NULL,
  `img` varchar(500) DEFAULT NULL,
  `category` enum('daily','weekly','event') DEFAULT NULL,
  `date_end` date DEFAULT NULL,
  `status` enum('active','delete') DEFAULT 'active',
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Дамп данных таблицы `tasks`
--

INSERT INTO `tasks` (`id`, `name`, `text`, `img`, `category`, `date_end`, `status`, `points`) VALUES
(26, 'Вокруг света', 'Пройти 6000 шагов в день', 'daily.png', 'daily', '2095-12-31', 'active', 50),
(27, 'С чистого лица', 'Использовать скиноклир', 'daily.png', 'daily', '2095-12-31', 'active', 80),
(28, 'Мылись свинки', 'Уход за спиной', 'daily.png', 'daily', '2095-12-31', 'active', 120),
(29, 'Строка за строкой', 'Чтение 10 минут', 'daily.png', 'daily', '2095-12-31', 'active', 40),
(30, 'Красная или синяя?', 'Принимать таблетки по расписанию', 'daily.png', 'daily', '2095-12-31', 'active', 70),
(31, 'Баланс элементов', 'Считать калории', 'daily.png', 'daily', '2095-12-31', 'active', 140),
(32, 'Гармония пространства', 'Поддерживать порядок в доме', 'weekly.png', 'weekly', '2095-12-31', 'active', 900),
(33, 'Марафонец', '5 тренировок в неделю', 'weekly.png', 'weekly', '2095-12-31', 'active', 800),
(34, 'Полная корзина', 'Закуп продуктов по меню на неделю', 'weekly.png', 'weekly', '2095-12-31', 'active', 200),
(35, 'Финансовая сессия', 'Подведение итогов бюджета', 'weekly.png', 'weekly', '2095-12-31', 'active', 350),
(36, 'Большое путешествие', 'Пройти 70 000 шагов за неделю', 'weekly.png', 'weekly', '2095-12-31', 'active', 650),
(37, 'Подготовка', '3 этапа в pet-пректе', 'weekly.png', 'weekly', '2095-12-31', 'active', 1500),
(38, 'Копейка мору бережет', 'Отложить 1000 рублей', 'weekly.png', 'weekly', '2095-12-31', 'active', 600),
(39, 'На приём', 'Допосещать врачей (маммолог, кровь, эндокринолог)', 'event.png', 'event', '2025-12-31', 'active', 1500),
(40, 'Огонь уюта', 'Сварить свечу', 'event.png', 'event', '2025-12-31', 'active', 1200),
(41, 'Королева релакса', 'Устроить себе спа-день', 'event.png', 'event', '2025-12-31', 'active', 500),
(42, 'Педагогический отсчёт', 'Проверить работы студентов по ОСиС', 'event.png', 'event', '2025-11-23', 'active', 1000),
(43, 'Сбор падаванов', 'Зарегистрировать студентов на практики', 'event.png', 'event', '2025-11-20', 'active', 1800);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bank`
--
ALTER TABLE `bank`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_reward` (`id_reward`);

--
-- Индексы таблицы `complete_tasks`
--
ALTER TABLE `complete_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_period` (`id_period`),
  ADD KEY `id_task` (`id_task`);

--
-- Индексы таблицы `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_reward` (`id_reward`);

--
-- Индексы таблицы `period`
--
ALTER TABLE `period`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bank`
--
ALTER TABLE `bank`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `complete_tasks`
--
ALTER TABLE `complete_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT для таблицы `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT для таблицы `period`
--
ALTER TABLE `period`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `bank`
--
ALTER TABLE `bank`
  ADD CONSTRAINT `bank_ibfk_1` FOREIGN KEY (`id_reward`) REFERENCES `rewards` (`id`);

--
-- Ограничения внешнего ключа таблицы `complete_tasks`
--
ALTER TABLE `complete_tasks`
  ADD CONSTRAINT `complete_tasks_ibfk_1` FOREIGN KEY (`id_period`) REFERENCES `period` (`id`),
  ADD CONSTRAINT `complete_tasks_ibfk_2` FOREIGN KEY (`id_task`) REFERENCES `tasks` (`id`);

--
-- Ограничения внешнего ключа таблицы `levels`
--
ALTER TABLE `levels`
  ADD CONSTRAINT `levels_ibfk_1` FOREIGN KEY (`id_reward`) REFERENCES `rewards` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
