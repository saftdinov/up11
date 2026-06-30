<?php

namespace Controller;

use Model\Publication;
use Model\GraduateStudent;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class PublicationController
{
    // Список всех публикаций
    public function index(): string
    {
        $publications = Publication::with(['student'])->get();
        return (new View('publications.index', ['publications' => $publications]))->render();
    }

    // Форма добавления публикации
    public function create(): string
    {
        $students = GraduateStudent::all();
        return (new View('publications.create', ['students' => $students]))->render();
    }

    // Сохранение новой публикации
    public function store(Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'title' => ['required'],
                'edition' => ['required'],
                'pub_date' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $students = GraduateStudent::all();
                echo (new View('publications.create', [
                    'students' => $students,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            Publication::create([
                'Title' => $request->title,
                'Edition' => $request->edition,
                'Pub_date' => $request->pub_date,
                'Graduate student_ID' => $request->student_id ?? null
            ]);

            app()->route->redirect('/publications');
            exit;
        }
    }

    // Форма редактирования
    public function edit($id, Request $request): string
    {
        $publication = Publication::where('Publication_ID', $id)->first();

        if (!$publication) {
            app()->route->redirect('/publications');
        }

        $students = GraduateStudent::all();

        return (new View('publications.edit', [
            'publication' => $publication,
            'students' => $students
        ]))->render();
    }

    // Обновление публикации
    public function update($id, Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'title' => ['required'],
                'edition' => ['required'],
                'pub_date' => ['required'],
                'index_rsci_scopus' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $publication = Publication::where('Publication_ID', $id)->first();
                $students = GraduateStudent::all();

                echo (new View('publications.edit', [
                    'publication' => $publication,
                    'students' => $students,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            Publication::where('Publication_ID', $id)->update([
                'Title' => $request->title,
                'Edition' => $request->edition,
                'Pub_date' => $request->pub_date,
                'Index_(RSCI/Scopus)' => $request->index_rsci_scopus,
                'Graduate student_ID' => $request->student_id ?? null
            ]);

            app()->route->redirect('/publications');
            exit;
        }

        app()->route->redirect('/publications');
    }

    public function delete($id, Request $request): void
    {
        if ($request->method === 'POST') {
            Publication::where('Publication_ID', $id)->delete();
        }

        app()->route->redirect('/publications');
    }
}