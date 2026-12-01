<?php
// Конфигурация сайта ТИХО.
return [
    'id'          => 'tikho',
    'brand'       => 'ТИХО',
    'tagline'     => 'одежда · Санкт-Петербург',
    'phone'       => '+7 812 555-77-33',
    'email'       => 'hi@tikho.store',
    'address'     => 'Санкт-Петербург, ул. Мастеров, 8',
    'hours'       => 'Пн–Сб 12:00–20:00 · Вс — выходной',

    'db_driver'   => 'sqlite',   // 'sqlite' или 'mysql'
    'mysql'       => [
        'host' => 'localhost',
        'port' => 3306,
        'db'   => '',
        'user' => '',
        'pass' => '',
    ],
    'admin_user'  => 'admin',
    'admin_pass'  => 'tikho-admin-2026',
    'entity'      => 'products',
    'entity_one'  => 'товар',
    'entity_many' => 'товары',
    'nav'         => [
        ['index.php',    'Главная'],
        ['catalog.php',  'Каталог'],
        ['about.php',    'О бренде'],
        ['delivery.php', 'Размеры и уход'],
        ['contacts.php', 'Контакты'],
    ],
    'fields'      => [
        ['title',   'Название',  'text',     true],
        ['summary', 'Кратко',    'text',     true],
        ['body',    'Описание',  'textarea', true],
        ['price',   'Цена',      'text',     false],
        ['sizes',   'Размеры',   'text',     false],
        ['tag',     'Плашка',    'text',     false],
        ['photo',   'Фото',      'image',    false],
        ['sort',    'Порядок',   'number',   false],
    ],
];
