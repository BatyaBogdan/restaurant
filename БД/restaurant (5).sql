-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Мар 07 2026 г., 11:19
-- Версия сервера: 8.0.30
-- Версия PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `restaurant`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id_category` int NOT NULL,
  `category_name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id_category`, `category_name`) VALUES
(1, 'Закуска'),
(2, 'Первое блюдо'),
(3, 'Второе блюдо'),
(4, 'Десерт'),
(5, 'Напитки');

-- --------------------------------------------------------

--
-- Структура таблицы `dishes`
--

CREATE TABLE `dishes` (
  `id_dish` int NOT NULL,
  `id_category` int NOT NULL,
  `dish_name` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` int NOT NULL,
  `price` int NOT NULL,
  `technology` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `dish_image` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'img/no_photo.jpg',
  `dish_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `dishes`
--

INSERT INTO `dishes` (`id_dish`, `id_category`, `dish_name`, `description`, `weight`, `price`, `technology`, `dish_image`, `dish_created`) VALUES
(1, 1, 'Брускетта с томатами и базиликом', 'Хрустящий итальянский хлеб, обжаренный на гриле, с сочными томатами, свежим базиликом и ароматным чесноком', 180, 400, 'Хлеб нарезать ломтиками, обжарить на гриле до золотистого цвета. Томаты нарезать кубиками, смешать с измельченным чесноком, базиликом, солью и оливковым маслом. Выложить начинку на хлеб', 'img/1.png', '2026-03-05 10:00:00'),
(2, 1, 'Сельдь под шубой', 'Классический русский салат слоями: малосольная сельдь, отварной картофель, морковь, свекла и яйцо, заправленные майонезом. Украшена зеленью', 250, 450, 'Отварить овощи и яйца. Натереть на терке. Сельдь нарезать мелкими кубиками. Выкладывать слоями: сельдь, картофель, майонез, морковь, майонез, свекла, майонез, яйцо. Украсить зеленью', 'img/2.jpg', '2026-03-05 10:00:00'),
(3, 1, 'Жульен с грибами', 'Нежные шампиньоны, обжаренные с луком в сливочном соусе, запеченные под сырной корочкой. Подается в кокотнице', 200, 500, 'Грибы и лук нарезать, обжарить до готовности. Добавить муку, сливки, тушить до загустения. Выложить в кокотницы, посыпать тертым сыром, запекать в духовке до румяной корочки', 'img/3.jpg', '2026-03-05 10:00:00'),
(4, 2, 'Борщ с пампушками', 'Наваристый красный борщ на мясном бульоне с говядиной, свеклой, капустой и овощами. Подается со сметаной и чесночными пампушками', 350, 400, 'Сварить мясной бульон. Добавить нарезанную капусту, картофель. Свеклу и морковь пассеровать с томатной пастой, добавить в суп. Варить до готовности. Подавать со сметаной и пампушками', 'img/4.jpg', '2026-03-05 10:00:00'),
(5, 2, 'Крем-суп из тыквы', 'Нежный суп-пюре из запеченной тыквы с добавлением сливок и имбиря. Подается с тыквенными семечками и сливками', 300, 350, 'Тыкву запечь в духовке. Лук и чеснок обжарить. Смешать с тыквой, добавить бульон, сливки, имбирь, взбить блендером до однородности. Прогреть, подавать с семечками', 'img/5.jpg', '2026-03-05 10:00:00'),
(6, 2, 'Солянка мясная', 'Сытный суп на крепком мясном бульоне с тремя видами мяса, солеными огурцами, оливками и лимоном. Подается со сметаной', 350, 450, 'Сварить бульон из говядины. Нарезать соленые огурцы, лук, обжарить. Добавить в бульон нарезанное мясо (говядина, курица, колбаса), огурцы, оливки, томатную пасту. Варить 15 минут. Подавать с лимоном и сметаной', 'img/6.jpg', '2026-03-05 10:00:00'),
(7, 2, 'Лапша с курицей', 'Ароматный куриный бульон с яичной лапшой, кусочками куриного филе, морковью и зеленью', 320, 350, 'Сварить куриный бульон. Добавить нарезанную морковь, варить 10 минут. Добавить лапшу, варить до готовности. В конце добавить отварное куриное мясо и зелень', 'img/7.png', '2026-03-05 10:00:00'),
(8, 3, 'Стейк Рибай', 'Мраморная говядина, обжаренная на гриле до нужной степени прожарки. Подается с соусом на выбор и овощами гриль', 350, 1350, 'Мясо достать из холодильника за час до готовки. Обжарить на гриле по 2-3 минуты с каждой стороны. Довести до нужной прожарки в духовке. Дать отдохнуть 5-7 минут. Подавать с соусом', 'img/8.jpg', '2026-03-05 10:00:00'),
(9, 3, 'Куриное филе с грибным соусом', 'Нежное куриное филе, обжаренное до золотистой корочки, с кремовым грибным соусом. Подается с картофельным пюре', 280, 600, 'Куриное филе отбить, посолить, поперчить, обжарить на сковороде до готовности. Для соуса: обжарить грибы с луком, добавить сливки, тушить до загустения. Подавать с пюре, полив соусом', 'img/9.jpg', '2026-03-05 10:00:00'),
(10, 3, 'Свинина по-французски', 'Свиная медальон, запеченный под шубой из лука, грибов и сыра. Подается с запеченным картофелем', 300, 650, 'Свинину нарезать на медальоны, отбить, посолить, поперчить. Выложить на противень, сверху лук, грибы, залить майонезом, посыпать сыром. Запекать в духовке 25-30 минут', 'img/10.jpg', '2026-03-05 10:00:00'),
(11, 3, 'Плов с бараниной', 'Узбекский плов из рассыпчатого риса с сочной бараниной, морковью, луком и чесноком. Приправлен зирой и барбарисом', 400, 750, 'Мясо обжарить с луком до золотистого цвета. Добавить морковь соломкой, обжарить. Залить водой, тушить 40 минут. Добавить рис, залить водой, варить до выпаривания воды. Укутать, дать настояться 30 минут', 'img/11.jpg', '2026-03-05 10:00:00'),
(12, 3, 'Рыбное филе в кляре', 'Нежное филе трески в хрустящем кляре, обжаренное во фритюре. Подается с картофелем фри и соусом тартар', 280, 580, 'Филе рыбы нарезать порционно, посолить, поперчить. Приготовить кляр из яйца, муки и молока. Обмакнуть рыбу в кляр, обжарить во фритюре до золотистого цвета. Подавать с картофелем фри', 'img/12.jpg', '2026-03-05 10:00:00'),
(13, 4, 'Чизкейк Нью-Йорк', 'Классический американский чизкейк на песочной основе с нежной сливочной начинкой. Подается с ягодным соусом', 150, 400, 'Измельчить печенье, смешать с маслом, выложить в форму. Смешать сливочный сыр, сахар, яйца, сливки до однородности. Вылить на основу, запекать на водяной бане. Охладить, подавать с соусом', 'img/13.jpg', '2026-03-05 10:00:00'),
(14, 4, 'Медовик', 'Нежные медовые коржи, пропитанные сметанным кремом. Посыпан крошкой', 180, 350, 'Приготовить медовое тесто, раскатать коржи, выпекать. Смазать каждый корж сметанным кремом. Верх и бока посыпать крошкой. Дать пропитаться 4 часа', 'img/14.jpg', '2026-03-05 10:00:00'),
(15, 4, 'Шоколадный фондан', 'Горячий шоколадный кекс с жидкой начинкой. Подается с шариком ванильного мороженого', 120, 450, 'Растопить шоколад с маслом. Взбить яйца с сахаром, добавить шоколадную массу, муку. Разлить по формам, выпекать 10-12 минут при 200°C. Сердцевина должна остаться жидкой', 'img/15.png', '2026-03-05 10:00:00'),
(16, 5, 'Чай черный', 'Классический черный чай', 400, 150, 'Заварить чай, дать настояться 3-5 минут', 'img/15.jpg', '2026-03-05 10:00:00'),
(17, 5, 'Чай зеленый с жасмином', 'Нежный зеленый чай с ароматом жасмина', 400, 200, 'Заварить чай водой 80°C, настоять 2-3 минуты', 'img/16.png', '2026-03-05 10:00:00'),
(18, 5, 'Кофе американо', 'Эспрессо, разбавленный горячей водой', 300, 200, 'Приготовить эспрессо, добавить горячую воду', 'img/17.jpg', '2026-03-05 10:00:00'),
(19, 5, 'Морс клюквенный', 'Домашний морс из свежей клюквы с сахаром', 350, 200, 'Клюкву размять, залить водой, добавить сахар, довести до кипения, настоять, процедить', 'img/18.jpg', '2026-03-05 10:00:00'),
(20, 5, 'Лимонад домашний', 'Освежающий напиток из лимона, лайма и мяты с содовой', 350, 250, 'Смешать сок лимона и лайма с сахарным сиропом, добавить мяту, залить содовой, подавать со льдом', 'img/19.jpg', '2026-03-05 10:00:00');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id_order` int NOT NULL,
  `id_user` int NOT NULL,
  `id_officiant` int NOT NULL,
  `id_table` int NOT NULL,
  `id_reservation` int NOT NULL,
  `total` int NOT NULL,
  `order_created` datetime DEFAULT NULL,
  `order_closed` datetime DEFAULT NULL,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Новый заказ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id_order`, `id_user`, `id_officiant`, `id_table`, `id_reservation`, `total`, `order_created`, `order_closed`, `status`) VALUES
(4, 1, 2, 1, 5, 450, '2026-03-07 03:50:04', '2026-03-07 10:58:53', 'Завершен');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id_order_item` int NOT NULL,
  `id_order` int NOT NULL,
  `id_dish` int NOT NULL,
  `quantity` int NOT NULL,
  `status` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Новый заказ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id_order_item`, `id_order`, `id_dish`, `quantity`, `status`) VALUES
(5, 4, 6, 1, 'Приготовлено');

-- --------------------------------------------------------

--
-- Структура таблицы `payments`
--

CREATE TABLE `payments` (
  `id_payment` int NOT NULL,
  `id_order` int NOT NULL,
  `sum` int NOT NULL,
  `payment_type` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `payments`
--

INSERT INTO `payments` (`id_payment`, `id_order`, `sum`, `payment_type`, `payment_created`) VALUES
(3, 4, 450, 'Наличные', '2026-03-07 03:50:26');

-- --------------------------------------------------------

--
-- Структура таблицы `reservations`
--

CREATE TABLE `reservations` (
  `id_reservation` int NOT NULL,
  `id_user` int NOT NULL,
  `id_table` int NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guests_count` int NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_bron` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ожидание',
  `reservation_created` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reservations`
--

INSERT INTO `reservations` (`id_reservation`, `id_user`, `id_table`, `reservation_date`, `reservation_time`, `guests_count`, `comment`, `status_bron`, `reservation_created`) VALUES
(5, 1, 1, '2026-03-07', '03:49:00', 2, 'тест', 'Завершен', '2026-03-07 03:50:00'),
(6, 1, 6, '2026-03-07', '10:59:00', 2, 'тест', 'Ожидание', '2026-03-07 10:59:27');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `id_role` int NOT NULL,
  `role_name` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`id_role`, `role_name`) VALUES
(1, 'Клиент'),
(2, 'Официант'),
(3, 'Повар'),
(4, 'Шеф-повар'),
(5, 'Бухгалтер'),
(6, 'Директор');

-- --------------------------------------------------------

--
-- Структура таблицы `tables`
--

CREATE TABLE `tables` (
  `id_table` int NOT NULL,
  `number` int NOT NULL,
  `seats` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Свободен'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tables`
--

INSERT INTO `tables` (`id_table`, `number`, `seats`, `description`, `status`) VALUES
(1, 1, 2, 'Романтический столик у окна', 'Свободен'),
(2, 2, 4, 'Семейный столик', 'Свободен'),
(3, 3, 4, 'С диваном', 'Свободен'),
(4, 4, 8, 'Банкетный стол', 'Свободен'),
(5, 5, 2, 'Уютный уголок', 'Свободен'),
(6, 6, 2, 'Барная зона', 'Забронирован');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `first_name` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_role` int NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `first_name`, `email`, `login`, `password`, `id_role`) VALUES
(1, 'Богдан', 'bmaltsev777@gmail.com', 'bogdan', '123', 1),
(2, 'Илья', 'ilya@mail.ru', 'ilya', '123', 2),
(3, 'Глеб', 'gleb@mail.ru', 'gleb', '123', 3),
(4, 'Никита', 'nikita@mail.ru', 'nikita', '123', 4),
(5, 'Стас', 'stas@mail.ru', 'stas', '123', 5),
(6, 'Саша', 'sasha@mail.ru', 'sasha', '123', 6);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_category`);

--
-- Индексы таблицы `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`id_dish`),
  ADD KEY `id_category` (`id_category`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_reservation` (`id_reservation`),
  ADD KEY `id_table` (`id_table`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id_order_item`),
  ADD KEY `id_dish` (`id_dish`),
  ADD KEY `id_order` (`id_order`);

--
-- Индексы таблицы `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id_payment`),
  ADD KEY `id_order` (`id_order`);

--
-- Индексы таблицы `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id_reservation`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_table` (`id_table`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Индексы таблицы `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id_table`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id_category` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `dishes`
--
ALTER TABLE `dishes`
  MODIFY `id_dish` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id_order_item` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `payments`
--
ALTER TABLE `payments`
  MODIFY `id_payment` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id_reservation` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `tables`
--
ALTER TABLE `tables`
  MODIFY `id_table` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `dishes`
--
ALTER TABLE `dishes`
  ADD CONSTRAINT `dishes_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`);

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_reservation`) REFERENCES `reservations` (`id_reservation`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`id_table`) REFERENCES `tables` (`id_table`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`id_dish`) REFERENCES `dishes` (`id_dish`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`);

--
-- Ограничения внешнего ключа таблицы `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`);

--
-- Ограничения внешнего ключа таблицы `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`id_table`) REFERENCES `tables` (`id_table`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
