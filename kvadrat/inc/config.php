<?php
// Конфигурация сайта КВАДРАТ.
return [
    'id'          => 'kvadrat',
    'brand'       => 'КВАДРАТ',
    'tagline'     => 'недвижимость · Екатеринбург',
    'phone'       => '+7 343 212-12-12',
    'email'       => 'hello@kvadrat.estate',
    'address'     => 'Екатеринбург, ул. Хохрякова, 10, офис 402',
    'hours'       => 'Пн–Пт 10:00–20:00 · Сб 11:00–16:00',

    'db_driver'   => 'sqlite',   // 'sqlite' или 'mysql'
    'mysql'       => [
        'host' => 'localhost',
        'port' => 3306,
        'db'   => '',
        'user' => '',
        'pass' => '',
    ],
    'admin_user'  => 'admin',
    'admin_pass'  => 'kvadrat-admin-2026',
    'entity'      => 'objects',
    'entity_one'  => 'объект',
    'entity_many' => 'объекты',
    'nav'         => [
        ['index.php',   'Главная'],
        ['objects.php', 'Объекты'],
        ['about.php',   'О нас'],
        ['contacts.php', 'Контакты'],
    ],
    'fields'      => [
        ['title',   'Заголовок', 'text',     true],
        ['address', 'Адрес',     'text',     true],
        ['price',   'Цена',      'text',     true],
        ['area',    'Площадь',   'text',     false],
        ['floor',   'Этаж',      'text',     false],
        ['kind',    'Тип',       'text',     false],
        ['body',    'Описание',  'textarea', true],
        ['photo',   'Фото',      'image',    false],
        ['sort',    'Порядок',   'number',   false],
    ],
];
