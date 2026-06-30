<?php

return [
    // Класс аутентификации
    'auth' => \Src\Auth\Auth::class,

    // Класс пользователя
    'identity' => \Model\User::class,

    // ✅ Глобальные middleware (работают на всех маршрутах)
    'routeAppMiddleware' => [
        'trim' => \Middlewares\TrimMiddleware::class,
        // 'csrf' => \Middlewares\CSRFMiddleware::class,  // Можно добавить позже
        // 'specialChars' => \Middlewares\SpecialCharsMiddleware::class,
    ],

    // Middleware для конкретных маршрутов
    'routeMiddleware' => [
        'auth' => \Middlewares\AuthMiddleware::class,
<<<<<<< HEAD
        'admin' => \Middlewares\AdminMiddleware::class, // ✅ Добавили этот класс
=======
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    ],

    // Валидаторы
    'validators' => [
        'required' => \Validators\RequireValidator::class,
    ],

    // Сервис провайдеры
    'providers' => [
        'kernel' => \Providers\KernelProvider::class,
        'route' => \Providers\RouteProvider::class,
        'db' => \Providers\DBProvider::class,
        'auth' => \Providers\AuthProvider::class,
    ],
<<<<<<< HEAD

=======
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
];