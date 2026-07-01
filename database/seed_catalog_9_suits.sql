-- Дополнительные товары для каталога Royal Suit.
-- Запускать после импорта royal_suit.sql, если в таблице suits только 3 записи.
-- Этот файл безопасен для повторного запуска: существующие записи обновляются.

INSERT INTO suits (id_suit, name_suit, description_suit, id_category, price_rental, image_suit) VALUES
(1, 'Черный смокинг', 'Классический черный смокинг для торжественных мероприятий.', 1, 7900.00, 'assets/img/products/mens-black-tuxedo.png'),
(2, 'Темно-синий деловой костюм', 'Темно-синий костюм для деловых встреч и официальных приемов.', 1, 7900.00, 'assets/img/products/mens-blue-suit.png'),
(3, 'Серый костюм-тройка', 'Серый костюм-тройка с жилетом и статусной посадкой.', 1, 8200.00, 'assets/img/products/mens-gray-three-piece.png'),
(4, 'Черный строгий женский костюм', 'Строгий женский костюм для деловых и вечерних выходов.', 2, 6500.00, 'assets/img/products/womens-black-suit.png'),
(5, 'Бежевый брючный костюм', 'Светлый брючный костюм с мягкой премиальной посадкой.', 2, 6800.00, 'assets/img/products/womens-beige-suit.png'),
(6, 'Темный костюм в полоску', 'Графичный темный костюм в тонкую полоску.', 2, 6900.00, 'assets/img/products/womens-striped-suit.png'),
(7, 'Красно-черный карнавальный костюм', 'Драматичный красно-черный образ для праздников и шоу.', 3, 5900.00, 'assets/img/products/carnival-red-black.png'),
(8, 'Черно-золотой маскарадный костюм', 'Маскарадный костюм с золотым декором и выразительной маской.', 3, 6400.00, 'assets/img/products/carnival-masquerade.png'),
(9, 'Королевский камзол', 'Костюм в стиле королевского камзола с черно-золотой отделкой.', 3, 6900.00, 'assets/img/products/carnival-royal-coat.png')
ON DUPLICATE KEY UPDATE
name_suit = VALUES(name_suit),
description_suit = VALUES(description_suit),
id_category = VALUES(id_category),
price_rental = VALUES(price_rental),
image_suit = VALUES(image_suit);

INSERT INTO suit_sizes (id_suit, size_value)
SELECT v.id_suit, v.size_value
FROM (
    SELECT 1 id_suit, '48' size_value UNION ALL SELECT 1, '50' UNION ALL SELECT 1, '52' UNION ALL
    SELECT 2, '48' UNION ALL SELECT 2, '50' UNION ALL SELECT 2, '52' UNION ALL
    SELECT 3, '48' UNION ALL SELECT 3, '50' UNION ALL SELECT 3, '52' UNION ALL
    SELECT 4, 'S' UNION ALL SELECT 4, 'M' UNION ALL SELECT 4, 'L' UNION ALL
    SELECT 5, 'S' UNION ALL SELECT 5, 'M' UNION ALL SELECT 5, 'L' UNION ALL
    SELECT 6, 'S' UNION ALL SELECT 6, 'M' UNION ALL SELECT 6, 'L' UNION ALL
    SELECT 7, 'M' UNION ALL SELECT 7, 'L' UNION ALL SELECT 7, 'XL' UNION ALL
    SELECT 8, 'M' UNION ALL SELECT 8, 'L' UNION ALL SELECT 8, 'XL' UNION ALL
    SELECT 9, 'M' UNION ALL SELECT 9, 'L' UNION ALL SELECT 9, 'XL'
) v
LEFT JOIN suit_sizes ss ON ss.id_suit = v.id_suit AND ss.size_value = v.size_value
WHERE ss.id_size IS NULL;
