<?php

namespace Controller;

use Model\Thesis;
use Model\GraduateStudent;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class ThesisController
{
    // Список всех диссертаций
    public function index(): string
    {
        $theses = Thesis::with(['student'])->get();
        return (new View('theses.index', ['theses' => $theses]))->render();
    }

    // Форма добавления диссертации
    public function create(): string
    {
        $students = GraduateStudent::all();
        return (new View('theses.create', ['students' => $students]))->render();
    }

    // Сохранение новой диссертации
    public function store(Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'topic' => ['required'],
                'defense_date' => ['required'],
                'status' => ['required'],
                'student_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $students = GraduateStudent::all();
                echo (new View('theses.create', [
                    'students' => $students,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            Thesis::create([
                'Topic' => $request->topic,
                'Defense_date' => $request->defense_date,
                'Status' => $request->status,
                'Graduate student_ID' => $request->student_id
            ]);

            app()->route->redirect('/theses');
            exit;
        }
    }

    // Форма редактирования диссертации
    public function edit($id, Request $request): string
    {
        $thesis = Thesis::where('Dissertation_ID', $id)->first();

        if (!$thesis) {
            app()->route->redirect('/theses');
        }

        $students = GraduateStudent::all();

        return (new View('theses.edit', [
            'thesis' => $thesis,
            'students' => $students
        ]))->render();
    }

// Обновление диссертации
    public function update($id, Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'topic' => ['required'],
                'defense_date' => ['required'],
                'status' => ['required'],
                'student_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $thesis = Thesis::where('Dissertation_ID', $id)->first();
                $students = GraduateStudent::all();

                echo (new View('theses.edit', [
                    'thesis' => $thesis,
                    'students' => $students,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            Thesis::where('Dissertation_ID', $id)->update([
                'Topic' => $request->topic,
                'Defense_date' => $request->defense_date,
                'Status' => $request->status,
                'Graduate student_ID' => $request->student_id
            ]);

            app()->route->redirect('/theses');
            exit;
        }

        app()->route->redirect('/theses');
    }

// Удаление диссертации
    public function delete($id, Request $request): void
    {
        if ($request->method === 'POST') {
            Thesis::where('Dissertation_ID', $id)->delete();
        }

        app()->route->redirect('/theses');
    }
}