<?php

namespace Controller;

use Model\GraduateStudent;
use Model\Publication;
use Model\Thesis;
use Model\ScientificSupervisor;
use Src\View;

class ReportController
{
    // Страница выбора типа отчёта
    public function index(): string
    {
        return (new View('reports.index'))->render();
    }

    // Формирование отчёта
    public function generate(): string
    {
        // Получаем тип отчёта из query-параметра ?type=...
        $type = $_GET['type'] ?? 'all';

        $students = GraduateStudent::with(['supervisor', 'publications', 'thesis'])->get();
        $supervisors = ScientificSupervisor::with(['students'])->get();
        $publications = Publication::with(['student'])->get();
        $theses = Thesis::with(['student'])->get();

        // Статистика
        $stats = [
            'total_students' => $students->count(),
            'total_publications' => $publications->count(),
            'total_supervisors' => $supervisors->count(),
            'total_theses' => $theses->count(),
            'defended' => $theses->where('Status', 'defended')->count(),
            'in_progress' => $theses->where('Status', '!=', 'defended')->count(),
        ];

        $currentYear = date('Y');

        $data = [
            'type' => $type,
            'students' => $students,
            'supervisors' => $supervisors,
            'publications' => $publications,
            'theses' => $theses,
            'stats' => $stats,
            'currentYear' => $currentYear,
            'generatedAt' => date('d.m.Y H:i')
        ];

        return (new View('reports.generate', $data))->render();
    }
}