<?php

namespace Controller;

use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class Site
{
    public function hello(): string
    {
        return (new View('site.hello'))->render();
    }

    public function login(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'login' => ['required'],
                'password' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                echo (new View('site.login', [
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            if (Auth::attempt($request->login, $request->password)) {
                app()->route->redirect('/hello');
                exit;
            }

            echo (new View('site.login', [
                'errors' => ['login' => ['Неверный логин или пароль']],
                'old' => $request->all()
            ]))->render();
            exit;
        }

        return (new View('site.login'))->render();
    }

    public function signup(Request $request): string
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'name' => ['required'],
                'login' => ['required'],
                'password' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                echo (new View('site.signup', [
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            User::create([
                'name' => $request->name,
                'login' => $request->login,
                'password' => $request->password,
                'role' => 'staff'
            ]);

            app()->route->redirect('/login');
            exit;
        }

        return (new View('site.signup'))->render();
    }

    public function logout(): void
    {
        Auth::logout();
        app()->route->redirect('/login');
    }
}