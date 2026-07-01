<?php
declare(strict_types=1);

function admin_entities(): array
{
    $text = 'text';

    return [
        'users' => [
            'title' => 'Пользователи',
            'table' => 'users',
            'primary' => 'id_user',
            'fields' => [
                'first_name' => ['label' => 'Имя', 'type' => $text],
                'last_name' => ['label' => 'Фамилия', 'type' => $text],
                'login_user' => ['label' => 'Email', 'type' => 'email'],
                'phone' => ['label' => 'Телефон', 'type' => $text],
                'password_user' => ['label' => 'Пароль / хеш', 'type' => $text],
                'role_user' => ['label' => 'Роль', 'type' => 'select', 'options' => ['Пользователь' => 'Пользователь', 'Администратор' => 'Администратор']],
            ],
        ],
        'categories' => [
            'title' => 'Категории',
            'table' => 'categories',
            'primary' => 'id_category',
            'fields' => [
                'name_category' => ['label' => 'Название', 'type' => $text],
            ],
        ],
        'products' => [
            'title' => 'Товары',
            'table' => 'suits',
            'primary' => 'id_suit',
            'fields' => [
                'name_suit' => ['label' => 'Название', 'type' => $text],
                'description_suit' => ['label' => 'Описание', 'type' => 'textarea'],
                'id_category' => ['label' => 'ID категории', 'type' => 'number'],
                'price_rental' => ['label' => 'Цена аренды', 'type' => 'number'],
                'image_suit' => ['label' => 'Изображение', 'type' => $text],
            ],
        ],
        'orders' => [
            'title' => 'Заказы',
            'table' => 'orders',
            'primary' => 'id_order',
            'fields' => [
                'id_user' => ['label' => 'ID пользователя', 'type' => 'number'],
                'status_order' => ['label' => 'Статус', 'type' => 'select', 'options' => ['Новая' => 'Новая', 'Активный' => 'Активный', 'Выдан' => 'Выдан', 'Завершен' => 'Завершен', 'Отменен' => 'Отменен']],
            ],
        ],
        'favorites' => [
            'title' => 'Избранное',
            'table' => 'favorites',
            'primary' => 'id_favorite',
            'fields' => [
                'user_id' => ['label' => 'ID пользователя', 'type' => 'number'],
                'product_id' => ['label' => 'ID товара', 'type' => 'number'],
            ],
        ],
        'messages' => [
            'title' => 'Сообщения',
            'table' => 'feedback',
            'primary' => 'id_feedback',
            'fields' => [
                'id_user' => ['label' => 'ID пользователя', 'type' => 'number'],
                'username' => ['label' => 'Имя', 'type' => $text],
                'email' => ['label' => 'Email', 'type' => 'email'],
                'message_text' => ['label' => 'Сообщение', 'type' => 'textarea'],
            ],
        ],
        'addresses' => [
            'title' => 'Адреса',
            'table' => 'addresses',
            'primary' => 'id',
            'fields' => [
                'user_id' => ['label' => 'ID пользователя', 'type' => 'number'],
                'title' => ['label' => 'Название', 'type' => $text],
                'city' => ['label' => 'Город', 'type' => $text],
                'street' => ['label' => 'Улица', 'type' => $text],
                'house' => ['label' => 'Дом', 'type' => $text],
                'apartment' => ['label' => 'Квартира', 'type' => $text],
                'comment' => ['label' => 'Комментарий', 'type' => $text],
                'is_default' => ['label' => 'Основной', 'type' => 'select', 'options' => [1 => '1', 0 => '0']],
            ],
        ],
        'notifications' => [
            'title' => 'Уведомления',
            'table' => 'notifications',
            'primary' => 'id',
            'fields' => [
                'user_id' => ['label' => 'ID пользователя', 'type' => 'number'],
                'title' => ['label' => 'Заголовок', 'type' => $text],
                'message' => ['label' => 'Сообщение', 'type' => 'textarea'],
                'type' => ['label' => 'Тип', 'type' => 'select', 'options' => ['info' => 'info', 'order' => 'order', 'system' => 'system']],
                'is_read' => ['label' => 'Прочитано', 'type' => 'select', 'options' => [1 => '1', 0 => '0']],
            ],
        ],
    ];
}

function admin_entity(string $key): array
{
    $entities = admin_entities();
    if (!isset($entities[$key])) {
        http_response_code(404);
        exit('Admin entity not found.');
    }

    return $entities[$key];
}
