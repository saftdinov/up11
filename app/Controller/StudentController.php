<<<<<<< HEAD
<?php

namespace Controller;

use Model\GraduateStudent;
use Model\ScientificSupervisor;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class StudentController
{
    // Список всех аспирантов
    public function index(): string
    {
        $students = GraduateStudent::with(['supervisor'])->get();
        return (new View('students.index', ['students' => $students]))->render();
    }

    // Форма добавления аспиранта
    public function create(): string
    {
        $supervisors = ScientificSupervisor::all();

        return (new View('students.create', [
            'supervisors' => $supervisors
        ]))->render();
    }

    // Сохранение нового аспиранта
    public function store(Request $request): void
    {
        if ($request->method === 'POST') {
            // Валидация
            $validator = new Validator($request->all(), [
                'full_name' => ['required'],
                'department' => ['required'],
                'enrollment_date' => ['required'],
                'manager_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $supervisors = ScientificSupervisor::all();
                echo (new View('students.create', [
                    'supervisors' => $supervisors,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            // Создание аспиранта
            GraduateStudent::create([
                'Full_name' => $request->full_name,
                'Department' => $request->department,
                'enrollment_date' => $request->enrollment_date,
                'Manager_ID' => $request->manager_id
            ]);

            app()->route->redirect('/students');
            exit;
        }
    }
    // Форма редактирования аспиранта
    // ✅ $id сначала, потом $request
    public function edit($id, Request $request): string
    {
        $student = GraduateStudent::where('Graduate student_ID', $id)->first();

        if (!$student) {
            app()->route->redirect('/students');
        }

        $supervisors = ScientificSupervisor::all();

        return (new View('students.edit', [
            'student' => $student,
            'supervisors' => $supervisors
        ]))->render();
    }

    public function update($id, Request $request): void
    {
        if ($request->method === 'POST') {
            $validator = new Validator($request->all(), [
                'full_name' => ['required'],
                'department' => ['required'],
                'enrollment_date' => ['required'],
                'manager_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $student = GraduateStudent::where('Graduate student_ID', $id)->first();
                $supervisors = ScientificSupervisor::all();

                echo (new View('students.edit', [
                    'student' => $student,
                    'supervisors' => $supervisors,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            GraduateStudent::where('Graduate student_ID', $id)->update([
                'Full_name' => $request->full_name,
                'Department' => $request->department,
                'enrollment_date' => $request->enrollment_date,
                'Manager_ID' => $request->manager_id
            ]);

            app()->route->redirect('/students');
            exit;
        }

        app()->route->redirect('/students');
    }
=======
<?php

namespace Controller;

use Model\GraduateStudent;
use Model\ScientificSupervisor;
use Src\Request;
use Src\Validator\Validator;
use Src\View;

class StudentController
{
    // Список всех аспирантов
    public function index(): string
    {
        $students = GraduateStudent::with(['supervisor'])->get();
        return (new View('students.index', ['students' => $students]))->render();
    }

    // Форма добавления аспиранта
    public function create(): string
    {
        $supervisors = ScientificSupervisor::all();

        return (new View('students.create', [
            'supervisors' => $supervisors
        ]))->render();
    }

    // Сохранение нового аспиранта
    public function store(Request $request): void
    {
        if ($request->method === 'POST') {
            // Валидация
            $validator = new Validator($request->all(), [
                'full_name' => ['required'],
                'department' => ['required'],
                'enrollment_date' => ['required'],
                'manager_id' => ['required']
            ], [
                'required' => 'Поле :field обязательно для заполнения'
            ]);

            if ($validator->fails()) {
                $supervisors = ScientificSupervisor::all();
                echo (new View('students.create', [
                    'supervisors' => $supervisors,
                    'errors' => $validator->errors(),
                    'old' => $request->all()
                ]))->render();
                exit;
            }

            // Создание аспиранта
            GraduateStudent::create([
                'Full_name' => $request->full_name,
                'Department' => $request->department,
                'enrollment_date' => $request->enrollment_date,
                'Manager_ID' => $request->manager_id
            ]);

            app()->route->redirect('/students');
            exit;
        }
    }
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
}