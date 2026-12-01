<?php
// Конфигурация сайта. Меняется при переносе на другой объект.
return [
    'id'          => 'garage47',
    'brand'       => 'ГАРАЖ 47',
    'tagline'     => 'автосервис · Екатеринбург',
    'phone'       => '+7 343 288-47-47',
    'email'       => 'box@garazh47.ru',
    'address'     => 'Екатеринбург, ул. Малышева, 145',
    'hours'       => 'Пн–Пт 9:00–20:00 · Сб 10:00–18:00 · Вс — выходной',

    'db_driver'   => 'sqlite',   // 'sqlite' или 'mysql'
    'mysql'       => [
        'host' => 'localhost',
        'port' => 3306,
        'db'   => '',
        'user' => '',
        'pass' => '',
    ],
    'admin_user'  => 'admin',
    'admin_pass'  => 'garage47admin',
    'entity'      => 'services',
    'entity_one'  => 'услугу',
    'entity_many' => 'услуги',
    'nav'         => [
        ['index.php',   'Главная'],
        ['services.php', 'Услуги'],
        ['about.php',   'О сервисе'],
        ['contacts.php', 'Контакты'],
    ],
    'fields'      => [
        ['title',    'Название',   'text',     true],
        ['summary',  'Кратко',     'text',     true],
        ['body',     'Описание',   'textarea', true],
        ['price',    'Цена',       'text',     false],
        ['duration', 'Срок',       'text',     false],
        ['photo',    'Фото',       'image',    false],
        ['sort',     'Порядок',    'number',   false],
    ],
];
