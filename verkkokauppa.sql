-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Май 22 2026 г., 12:12
-- Версия сервера: 10.4.25-MariaDB
-- Версия PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `verkkokauppa`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `session` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `cart`
--

INSERT INTO `cart` (`id`, `order_id`, `session`) VALUES
(1, 0, 'd8a715f4267de4a42bf4e51d2d20ba'),
(2, 0, '4f773726dbf4cc3ddc7a8ca03b4778'),
(3, 0, 'eaca79158c4b0fcd7a8e2aaafe25e9'),
(4, 0, 'a578e9fe5d0cf9f6c9e8162f1265da'),
(5, 0, 'bcfeab987ab57458f16b80e5a6b78f'),
(6, 0, 'ae9a2389ddd58149b41c3809105c01'),
(7, 0, 'cc60740977a7266c2dfab69e226c69'),
(8, 0, '4fb351a2e5d9aa29d76dcf89fef557'),
(9, 0, '9a985cff62d93888c6349f55bf7d43'),
(10, 0, '2e8b9e30124afec8714c33580b7610'),
(11, 0, '0bbdc237cb934c6913ecb1bc874c17'),
(12, 11, '2c84960321c87283cb10eb7acb3d97'),
(13, 12, '21ced5b4b1d458258c8b5ca774ce94'),
(14, 14, 'a9acd74716349dc8df8789f13a0edb'),
(15, 13, '0c48c35e9f1f149f8b7fd953e614fd'),
(16, 0, 'e116552b40cc8e568cb1179841c242'),
(17, 0, '760da93f8f81007b6e78198e4ff2a3'),
(18, 0, '40eee61d9c2c2170001d5d8ca73b52'),
(19, 15, '5844c90d36bd63dc37a2dff044f85b'),
(20, 0, 'f92f3739543a32bf468fea243fc490');

-- --------------------------------------------------------

--
-- Структура таблицы `cart_item`
--

CREATE TABLE `cart_item` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `cart_item`
--

INSERT INTO `cart_item` (`id`, `cart_id`, `product_id`, `amount`) VALUES
(1, 0, 1, 1),
(11, 1, 2, 2),
(12, 2, 1, 1),
(13, 3, 1, 1),
(14, 4, 1, 1),
(15, 5, 4, 1),
(16, 5, 5, 2),
(17, 5, 14, 4),
(19, 7, 1, 1),
(20, 7, 2, 1),
(21, 10, 2, 1),
(22, 11, 2, 1),
(23, 12, 4, 1),
(24, 13, 1, 1),
(25, 15, 15, 1),
(26, 14, 28, 1),
(27, 19, 2, 1);

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Liha'),
(2, 'Kala'),
(3, 'Viljatuotteet'),
(4, 'Marjat'),
(5, 'Juustot'),
(6, 'Muut tuotteet');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `session` varchar(30) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `datetime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `session`, `name`, `email`, `phone`, `datetime`) VALUES
(1, 'd8a715f4267de4a42bf4e51d2d20ba', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-15 12:32:21'),
(2, '4f773726dbf4cc3ddc7a8ca03b4778', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-18 09:32:54'),
(3, 'eaca79158c4b0fcd7a8e2aaafe25e9', '', '', '', '2026-05-18 10:00:43'),
(4, 'a578e9fe5d0cf9f6c9e8162f1265da', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-18 11:52:02'),
(5, 'bcfeab987ab57458f16b80e5a6b78f', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-18 11:52:29'),
(6, '1ba2aed02c425eefb39fd68765b2d6', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-20 09:47:49'),
(7, 'cc60740977a7266c2dfab69e226c69', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-20 09:57:10'),
(8, '2e8b9e30124afec8714c33580b7610', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 10:12:09'),
(9, '36dddab7e75069065f07d02ef715a2', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 10:12:29'),
(10, '0bbdc237cb934c6913ecb1bc874c17', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 10:13:06'),
(11, '2c84960321c87283cb10eb7acb3d97', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 11:49:22'),
(12, '21ced5b4b1d458258c8b5ca774ce94', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 11:49:34'),
(13, '0c48c35e9f1f149f8b7fd953e614fd', 'manraz', 'gregory.razuvaev@yandex.ru', '234567890', '2026-05-22 11:55:51'),
(14, 'a9acd74716349dc8df8789f13a0edb', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 12:06:53'),
(15, '5844c90d36bd63dc37a2dff044f85b', 'Grigorii Razuvaev', 'gregory.razuvaev@yandex.ru', '+358451764422', '2026-05-22 12:07:49');

-- --------------------------------------------------------

--
-- Структура таблицы `producers`
--

CREATE TABLE `producers` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `producers`
--

INSERT INTO `producers` (`id`, `name`) VALUES
(1, 'Ellun kanat'),
(2, 'Luomuvilja Oy'),
(3, 'Sysimetsän hunajatila'),
(4, 'Vipeltäjäfarmi'),
(5, 'Valajan tuottajat'),
(6, 'Jannen mehustamo'),
(7, 'Rapalanmäen kala Oy'),
(8, 'Alkuviljan tila Ky'),
(9, 'Metsälläkävijät Osuuskunta'),
(10, 'Munkkilan mäkijuusto');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `producer_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `stock` int(11) NOT NULL,
  `unit` varchar(5) NOT NULL,
  `prize` decimal(10,2) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `producer_id`, `category_id`, `name`, `stock`, `unit`, `prize`, `description`) VALUES
(1, 5, 2, 'Rotunaudan sisäfilee', 15, 'kg', '52.00', 'Sydänmaan Highlander luomulihasta sisäfilee, n. 800g. Kilohinta.'),
(2, 5, 1, 'Rotukarjan paistisuikaleet', 13, 'kg', '46.00', 'Rotukarjan ulkofileestä tehty paistisuikale. Paketissa 1kg.'),
(3, 1, 1, 'Kalkkunan ohut schnitzel ', 57, 'kg', '4.90', 'Ohueksi moukaroidut kalkkunaleike 4kpl ja 320g paketti'),
(4, 1, 1, 'Luomu broileri', 25, 'kg', '15.50', 'Kokonainen n. 1.4kg luomubroileri'),
(5, 7, 2, 'KalaWursti', 17, 'kpl', '7.20', 'Suomalaisestä järvikalasta tuotettu makkara 240g paketti'),
(6, 7, 2, 'Kuhafilee', 28, 'kpl', '8.20', 'Kuhaa fileenä 300g paketti\r\n'),
(7, 7, 2, 'Silakkapihvi', 41, 'kpl', '5.10', 'Valmiiksi tehdyt silakkapihvit 4kpl ja 280g paketti'),
(8, 7, 2, 'Järkälesärki yrttimaustettuna', 15, 'kpl', '4.50', 'Yrttimaustettua särkeä rapsiöljyssä 250g/200g purkeissa'),
(9, 2, 3, 'Hienojauhettu Luomu \"00\" spelttijauho', 70, 'kpl', '4.00', 'Spelttijauhoa jauhettuna pizzajauhojen karkeudella 1kg'),
(10, 2, 3, 'Luomu kaurajauhoja', 45, 'kpl', '2.40', 'Gluteenittomia luomu kaurajauhoja 1kg'),
(11, 2, 3, 'Gluteeniton vehnäjauho', 67, 'kpl', '3.70', 'Yleisvehnäjauho leivontaan ja piirakoihin 1kg '),
(12, 8, 3, 'Suomalaista alkuviljaa \"kamut\"', 51, 'kpl', '3.70', 'Vatsaystävällistä jalostamatonta \"Kamut\" alkuviljaa 1kg'),
(13, 6, 4, 'Tyrnijauho', 51, 'kpl', '2.50', 'Superruokana puuroon tai jugurttiin hienoksi jauhettu tyrni 50g paketti'),
(14, 6, 6, 'Tuorepuristettu omenamehu', 31, 'kpl', '8.50', 'Tuorepuristettu mehu Lobo omenasta 3 litran hanapakkauksissa'),
(15, 9, 6, 'Metsämustikkamehu', 31, 'kpl', '11.70', 'Mustikkamehua 3 litran hanapakkauksissa'),
(16, 9, 6, 'Puolukkamehu', 30, 'kpl', '10.30', 'Puolukkamehua 3 litran hanapakkauksissa'),
(17, 5, 5, 'Valajan Brie', 50, 'kpl', '6.20', 'Ranskalaistyyppinen brie -juusto 150g kiekoissa'),
(18, 5, 5, 'Valajan Gouda', 36, 'kpl', '4.00', 'Hollantilaistyylinen mieto Gouda 250g pakkauksissa'),
(19, 10, 5, 'Luostarijuusto', 10, 'kpl', '4.00', 'Vanhan ajan kotijuustoa muistuttava tuote 200g paketti'),
(20, 10, 5, 'Munkkijuusto', 40, 'kpl', '8.80', 'Suomalainen kermajuusto 500g pakkauksissa'),
(21, 4, 6, 'Kuivatut ja suolatut heinäsirkat', 27, 'kpl', '2.40', 'Suomessa kasvatettujen heinäsirkkojen 50g herkkupussi '),
(22, 4, 6, 'Heinäsirkkasipsit', 5, 'kpl', '2.50', 'Rasvassa paistetut ja suolatut heinäsirkat 75g pussi'),
(23, 3, 6, 'Kukkaishunaja', 40, 'kpl', '5.20', 'Keski-Suomalainen keskikesän kukkaishunaja 350g paketti'),
(24, 3, 6, 'Luomu hunaja', 28, 'kpl', '4.80', 'Kiteeltä kerätty Luomu hunajan 350g'),
(25, 1, 1, 'Hunajamarinoitu rintafilee', 45, 'kg', '17.60', 'n. 700g pakkauksessa 5-6kpl hunajamarinoituja kanan rintafileitä. Kilohinta.'),
(26, 2, 3, 'Vehnäjauho', 27, 'kpl', '4.20', 'Leivontaan erittäin hyvin soveltuva, laadukas vehnäjauho 1kg paketissa'),
(27, 3, 6, 'Kesäkukkahunaja', 50, 'kpl', '4.70', 'Juokseva kesäkukkaishunaja, 500g'),
(28, 4, 6, 'Paistetut heinäsirkat', 70, 'kpl', '3.80', 'Voissa paistetut heinäsirjat, 500g uudelleenavattavassa rasiassa'),
(29, 5, 5, 'Valajan Turunmaa', 25, 'kpl', '8.90', 'Kevyt, mutta vivahdeikas kermajuusto 500g pakkauksessa'),
(30, 6, 6, 'Mansikkamehu', 47, 'kpl', '11.50', 'Todella maukas mansikkamehu 3l hanapakkauksessa'),
(31, 7, 2, 'Lasimestarin silli', 25, 'kpl', '8.30', 'Todella maukasta lasimestarin silliä 700g purkissa'),
(32, 8, 3, 'Spelttijauho', 40, 'kpl', '9.20', 'Gluteiinitinon spelttijauho 1kg paketissa'),
(33, 8, 3, 'Tattarijauho, luomu', 30, 'kg', '4.20', 'Sopii rieskojen, leipästen, piirakoiden, torttujen, kakkujen ja muiden leivonnaisten leivontaan.'),
(34, 9, 1, 'Hirvenpaisti', 20, 'kg', '17.20', 'Raakakypsytetty hirvenpaisti n. 800g paloina. Kilohinta'),
(35, 10, 5, 'Gouda', 32, 'kpl', '7.20', 'Mieto, pitkään kypsennetty gouda 500g paketissa');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `email`, `password`, `role`) VALUES
(1, 'manraz', 'gregory.razuvaev@yandex.ru', '1234', 0),
(4, 'manraz1', 'y', '$2y$10$kBRC2Q1WAv/jGLVeiuLPk.7eNgoSYgVyIcS4hinPpKTqZ0ScxBi/K', 0),
(5, 'manman', 'asdfghjklqwertybb@gmail.com', '$2y$10$Tf77geWBqyGwwvnBt6/dJe0uqYaMriwQ2B3DhFiHHj.w6oBU8.Cqa', 0);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT для таблицы `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
