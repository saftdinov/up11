<?php

namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class AdminMiddleware
{
    public function handle(Request $request)
    {
        // Проверяем, авторизован ли пользователь
        if (!Auth::check()) {
            app()->route->redirect('/login');
        }

        // Проверяем роль (должна быть 'admin')
        $user = Auth::user();
        if ($user->role !== 'admin') {
            app()->route->redirect('/hello');
        }
    }
}