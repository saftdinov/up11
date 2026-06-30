<?php

use Src\Route;

// Главная страница (требуется авторизация)
Route::add('GET', '/hello', [Controller\Site::class, 'hello'])
    ->middleware('auth');

<<<<<<< HEAD
// Вход / Выход / Регистрация
Route::add(['GET', 'POST'], '/login', [Controller\Site::class, 'login']);
Route::add(['GET', 'POST'], '/signup', [Controller\Site::class, 'signup']);
Route::add('GET', '/logout', [Controller\Site::class, 'logout']);

// Аспиранты (требуется авторизация)
=======
// Вход
Route::add(['GET', 'POST'], '/login', [Controller\Site::class, 'login']);

// Регистрация
Route::add(['GET', 'POST'], '/signup', [Controller\Site::class, 'signup']);

// Выход
Route::add('GET', '/logout', [Controller\Site::class, 'logout']);

// Аспиранты
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
Route::add('GET', '/students', [Controller\StudentController::class, 'index'])
    ->middleware('auth');
Route::add('GET', '/students/create', [Controller\StudentController::class, 'create'])
    ->middleware('auth');
Route::add('POST', '/students', [Controller\StudentController::class, 'store'])
<<<<<<< HEAD
    ->middleware('auth');

// ✅ Админ-панель (требуется роль admin)
Route::add('GET', '/admin/users', [Controller\AdminController::class, 'index'])
    ->middleware('admin');
Route::add('POST', '/admin/users/update-role', [Controller\AdminController::class, 'updateRole'])
    ->middleware('admin');
Route::add('POST', '/admin/users/delete', [Controller\AdminController::class, 'delete'])
    ->middleware('admin');
Route::add('GET', '/admin/users/create', [Controller\AdminController::class, 'create'])
    ->middleware('admin');
Route::add('POST', '/admin/users', [Controller\AdminController::class, 'store'])
    ->middleware('admin');

// Маршруты для редактирования аспиранта
Route::add('GET', '/students/{id}/edit', [Controller\StudentController::class, 'edit'])
    ->middleware('auth');
Route::add('POST', '/students/{id}/update', [Controller\StudentController::class, 'update'])
    ->middleware('auth');

// Публикации
Route::add('GET', '/publications', [Controller\PublicationController::class, 'index'])
    ->middleware('auth');
Route::add('GET', '/publications/create', [Controller\PublicationController::class, 'create'])
    ->middleware('auth');
Route::add('POST', '/publications', [Controller\PublicationController::class, 'store'])
    ->middleware('auth');
Route::add('GET', '/publications/{id}/edit', [Controller\PublicationController::class, 'edit'])
    ->middleware('auth');
Route::add('POST', '/publications/{id}/update', [Controller\PublicationController::class, 'update'])
    ->middleware('auth');
// ✅ Добавьте этот маршрут для удаления:
Route::add('POST', '/publications/{id}/delete', [Controller\PublicationController::class, 'delete'])
    ->middleware('auth');

// Отчёты
Route::add('GET', '/reports', [Controller\ReportController::class, 'index'])
    ->middleware('auth');
Route::add('GET', '/reports/generate', [Controller\ReportController::class, 'generate'])
    ->middleware('auth');

// Диссертации - СПЕЦИФИЧНЫЕ МАРШРУТЫ СНАЧАЛА
// Диссертации
Route::add('GET', '/theses', [Controller\ThesisController::class, 'index'])
    ->middleware('auth');
Route::add('GET', '/theses/create', [Controller\ThesisController::class, 'create'])
    ->middleware('auth');
Route::add('POST', '/theses', [Controller\ThesisController::class, 'store'])
    ->middleware('auth');
Route::add('GET', '/theses/{id}/edit', [Controller\ThesisController::class, 'edit'])
    ->middleware('auth');
Route::add('POST', '/theses/{id}/update', [Controller\ThesisController::class, 'update'])
    ->middleware('auth');
Route::add('POST', '/theses/{id}/delete', [Controller\ThesisController::class, 'delete'])
=======
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    ->middleware('auth');