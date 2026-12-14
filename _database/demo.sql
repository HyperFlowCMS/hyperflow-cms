-- phpMyAdmin SQL Dump
-- version 5.2.1-1.el8
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Дек 14 2026 г., 00:37
-- Версия сервера: 5.7.44-48
-- Версия PHP: 8.2.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `u2306995_demo`
--

-- --------------------------------------------------------

--
-- Структура таблицы `db_conf`
--

CREATE TABLE `db_conf` (
  `id` int(11) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `insta` varchar(255) NOT NULL,
  `you` varchar(255) NOT NULL,
  `start` int(11) NOT NULL DEFAULT '0',
  `jir` int(11) NOT NULL,
  `resul` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `db_conf`
--

INSERT INTO `db_conf` (`id`, `mail`, `insta`, `you`, `start`, `jir`, `resul`) VALUES
(1, 'test@gmail.com', '', '', 1741168800, 0, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `db_gallery`
--

CREATE TABLE `db_gallery` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `date` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `db_gallery`
--

INSERT INTO `db_gallery` (`id`, `image`, `title`, `date`) VALUES
(1, '/img/moduls/user.webp', 'Личный кабинет пользователя', 1741168205),
(2, '/img/moduls/tarifs.jpg', 'Тарифы и подписки', 1741168258),
(3, '/img/moduls/pacet2.webp', 'Пакет развития проекта', 1741168293),
(4, '/img/moduls/insert.jpg', 'Модуль пополнения баланса', 1741168328);

-- --------------------------------------------------------

--
-- Структура таблицы `db_news`
--

CREATE TABLE `db_news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `full_text` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `date` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `db_news`
--

INSERT INTO `db_news` (`id`, `title`, `full_text`, `image`, `date`) VALUES
(1, 'Поддержка PHP 8.5 и обновление SEO-ядра', 'Демонстрационная сборка HyperFlow CMS полностью адаптирована под PHP 8.5.\n\nВ ядро добавлены динамическая генерация sitemap.xml, корректный robots.txt, микроразметка JSON-LD (WebPage и BreadcrumbList), теги Open Graph и Twitter Cards. Всё работает из коробки на обычном виртуальном хостинге.', '/img/news/versia1.jpg', 1741164323),
(2, 'Ускорение загрузки и новый дизайн демо-сборки', 'Обновлён внешний вид демонстрационного сайта HyperFlow CMS: минималистичный интерфейс на Bootstrap 5.3, фирменные акценты, поддержка светлой и тёмной темы, Gzip-сжатие и кэширование статики в .htaccess.\n\nКод шаблонов остался максимально простым и понятным для быстрой доработки под любой проект.', '/img/news/fastspeed.jpg', 1741077923),
(3, 'Простое управление контентом без лишних зависимостей', 'В HyperFlow CMS встроена лёгкая админ-панель для управления новостями, прайс-листом, галереей и поступающими заявками.\n\nВсе страницы рендерятся на сервере через PDO — это обеспечивает высокую скорость работы и 100% видимость контента для поисковых систем.', '/img/news/versia1.jpg', 1740991523);

-- --------------------------------------------------------

--
-- Структура таблицы `db_orders`
--

CREATE TABLE `db_orders` (
  `id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `package_title` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `order_date` int(11) NOT NULL,
  `status` tinyint(4) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `db_orders`
--

INSERT INTO `db_orders` (`id`, `package_id`, `package_title`, `name`, `email`, `order_date`, `status`) VALUES
(1, 3, 'Сопровождение 90 дней', 'Алиса', 'alyalebedeva@bk.ru', 1741157458, 0);

-- --------------------------------------------------------

--
-- Структура таблицы `db_prices`
--

CREATE TABLE `db_prices` (
  `id` int(11) NOT NULL,
  `title` varchar(400) NOT NULL,
  `price` int(11) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `db_prices`
--

INSERT INTO `db_prices` (`id`, `title`, `price`, `description`, `icon`) VALUES
(1, 'Стартовый сайт', 15000, 'Сайт-визитка или лендинг\nАдаптивная вёрстка\nБазовая SEO-настройка\nЗапуск на вашем хостинге', 'fas fa-star'),
(2, 'Бизнес-проект', 35000, 'Многостраничный сайт или каталог\nУдобная админ-панель HyperFlow\nФормы заявок и уведомления\nТехническая SEO-оптимизация', 'fas fa-rocket'),
(3, 'Индивидуальная разработка', 60000, 'Личный кабинет и роли пользователей\nПодключение онлайн-оплаты\nИнтеграция с внешними API\nСопровождение и развитие', 'fas fa-building');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `db_conf`
--
ALTER TABLE `db_conf`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `db_gallery`
--
ALTER TABLE `db_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `db_news`
--
ALTER TABLE `db_news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `db_orders`
--
ALTER TABLE `db_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `package_id` (`package_id`);

--
-- Индексы таблицы `db_prices`
--
ALTER TABLE `db_prices`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `db_conf`
--
ALTER TABLE `db_conf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `db_gallery`
--
ALTER TABLE `db_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `db_news`
--
ALTER TABLE `db_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `db_orders`
--
ALTER TABLE `db_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `db_prices`
--
ALTER TABLE `db_prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `db_orders`
--
ALTER TABLE `db_orders`
  ADD CONSTRAINT `db_orders_ibfk_1` FOREIGN KEY (`package_id`) REFERENCES `db_prices` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
