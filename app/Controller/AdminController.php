<?php

namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class AdminController
{
    // Список всех пользователей
    public function index(): string
    {
        $users = User::all();
        $currentUser = Auth::user();

        return (new View('admin.users.index', [
            'users' => $users,
            'currentUser' => $currentUser
        ]))->render();
    }

    // Изменение роли пользователя
    public function updateRole(Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'user_id' => ['required'],
                'role' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                app()->route->redirect('/admin/users');
                exit;
            }

            $userId = $request->user_id;
            $newRole = $request->role;

            // Нельзя изменить роль самого себя
            $currentUser = Auth::user();
            if ($userId == $currentUser->id) {
                app()->route->redirect('/admin/users');
                exit;
            }

            // Разрешённые роли
            $allowedRoles = ['staff', 'admin'];
            if (!in_array($newRole, $allowedRoles)) {
                app()->route->redirect('/admin/users');
                exit;
            }

            // Обновляем роль
            User::where('id', $userId)->update([
                'role' => $newRole
            ]);

            app()->route->redirect('/admin/users');
            exit;
        }

        app()->route->redirect('/admin/users');
    }

    // Удаление пользователя
    public function delete(Request $request): void
    {
        if ($request->method === 'POST') {
            $userId = $request->user_id ?? null;
            $currentUser = Auth::user();

            // Нельзя удалить самого себя
            if ($userId == $currentUser->id) {
                app()->route->redirect('/admin/users');
                exit;
            }

            User::where('id', $userId)->delete();
            app()->route->redirect('/admin/users');
            exit;
        }

        app()->route->redirect('/admin/users');
    }

    // Создание нового пользователя (администратором)
    public function create(): string
    {
        return (new View('admin.users.create'))->render();
    }

    public function store(Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required'],
                'login' => ['required'],
                'password' => ['required'],
                'role' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                echo (new View('admin.users.create', [
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            User::create([
                'name' => $request->name,
                'login' => $request->login,
                'password' => $request->password,
                'role' => $request->role
            ]);

            app()->route->redirect('/admin/users');
            exit;
        }

        app()->route->redirect('/admin/users');
    }
}