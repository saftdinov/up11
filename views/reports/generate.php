<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отчёт</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            color: #2d3748;
        }
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .report-header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .report-header h1 {
            color: #2d3748;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .report-header .subtitle {
            color: #7a8c9f;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border-left: 4px solid #667eea;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
        }
        .stat-card .label {
            font-size: 12px;
            color: #7a8c9f;
            text-transform: uppercase;
            margin-top: 4px;
        }
        .section { margin-bottom: 30px; }
        .section h2 {
            color: #2d3748;
            font-size: 20px;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eef2f7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eef2f7;
        }
        th {
            background: #f8f9fc;
            color: #5a6c84;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }
        tr:hover { background: #fafbff; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-warning { background: #fff3e0; color: #ef6c00; }
        .badge-info { background: #e3f2fd; color: #1565c0; }

        /* ✅ ИСПРАВЛЕННЫЕ КНОПКИ - ОДИНАКОВЫЕ ПО РАЗМЕРУ */
        .report-actions {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 12px;
            z-index: 1000;
        }

        .report-actions .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 140px;
            justify-content: center;
            transition: all 0.2s;
        }

        .report-actions .btn-back {
            background: white;
            color: #5a6c84;
            border: 2px solid #e0e0e0;
        }

        .report-actions .btn-back:hover {
            background: #f8f9fc;
            border-color: #667eea;
        }

        .report-actions .btn-print {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .report-actions .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5);
        }

        .report-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #eef2f7;
            text-align: center;
            color: #7a8c9f;
            font-size: 12px;
        }
        @media print {
            body { background: white; padding: 0; }
            .report-container { box-shadow: none; padding: 20px; }
            .report-actions { display: none !important; }
        }
    </style>
</head>
<body>

<!-- ✅ КНОПКИ В КОНТЕЙНЕРЕ -->
<div class="report-actions">
    <a href="/up_1-master/public/reports" class="btn btn-back">← Назад</a>
    <button class="btn btn-print" onclick="window.print()">🖨️ Печать</button>
</div>

<div class="report-container">
    <div class="report-header">
        <?php
        $titles = [
                'all' => ['icon' => '📋', 'title' => 'Полный отчёт по научной деятельности'],
                'students' => ['icon' => '👥', 'title' => 'Отчёт по аспирантам'],
                'publications' => ['icon' => '📄', 'title' => 'Отчёт по публикациям'],
                'theses' => ['icon' => '🎓', 'title' => 'Отчёт по диссертациям и защитам']
        ];
        $reportData = $titles[$type] ?? $titles['all'];
        ?>
        <h1><?= $reportData['icon'] ?> <?= $reportData['title'] ?></h1>
        <div class="subtitle">
            Сформирован: <?= $generatedAt ?> | Период: <?= $currentYear ?> год
        </div>
    </div>

    <!-- Сводная статистика -->
    <div class="section">
        <h2>📈 Сводная статистика</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="value"><?= $stats['total_students'] ?></div>
                <div class="label">Аспирантов</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $stats['total_publications'] ?></div>
                <div class="label">Публикаций</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $stats['total_supervisors'] ?></div>
                <div class="label">Руководителей</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $stats['total_theses'] ?></div>
                <div class="label">Диссертаций</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $stats['defended'] ?></div>
                <div class="label">Защищено</div>
            </div>
            <div class="stat-card">
                <div class="value"><?= $stats['in_progress'] ?></div>
                <div class="label">В процессе</div>
            </div>
        </div>
    </div>

    <!-- Отчёт по аспирантам -->
    <?php if ($type === 'all' || $type === 'students'): ?>
        <div class="section">
            <h2>👥 Список аспирантов (<?= $students->count() ?>)</h2>
            <?php if ($students->isEmpty()): ?>
                <p style="color: #7a8c9f; padding: 20px; background: #f8f9fc; border-radius: 8px; text-align: center;">
                    Аспиранты отсутствуют
                </p>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>ФИО</th>
                        <th>Кафедра</th>
                        <th>Научный руководитель</th>
                        <th>Дата зачисления</th>
                        <th>Публикаций</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; foreach ($students as $student): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($student->Full_name) ?></strong></td>
                            <td><?= htmlspecialchars($student->Department ?? '—') ?></td>
                            <td>
                                <?php if ($student->supervisor): ?>
                                    <?= htmlspecialchars($student->supervisor->Full_Name) ?>
                                    <?php if ($student->supervisor->Degree_Title): ?>
                                        <br><small style="color: #7a8c9f;">(<?= htmlspecialchars($student->supervisor->Degree_Title) ?>)</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color: #c62828;">Не назначен</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $student->enrollment_date ? date('d.m.Y', strtotime($student->enrollment_date)) : '—' ?></td>
                            <td><span class="badge badge-info"><?= $student->publications->count() ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Отчёт по публикациям -->
    <?php if ($type === 'all' || $type === 'publications'): ?>
        <div class="section">
            <h2>📄 Список публикаций (<?= $publications->count() ?>)</h2>
            <?php if ($publications->isEmpty()): ?>
                <p style="color: #7a8c9f; padding: 20px; background: #f8f9fc; border-radius: 8px; text-align: center;">
                    Публикации отсутствуют
                </p>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Название</th>
                        <th>Издание</th>
                        <th>Дата</th>
                        <th>Автор</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; foreach ($publications as $pub): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($pub->Title) ?></strong></td>
                            <td><?= htmlspecialchars($pub->Edition) ?></td>
                            <td><?= $pub->Pub_date ? date('d.m.Y', strtotime($pub->Pub_date)) : '—' ?></td>
                            <td><?= $pub->student ? htmlspecialchars($pub->student->Full_name) : 'Не указан' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Отчёт по диссертациям -->
    <?php if ($type === 'all' || $type === 'theses'): ?>
        <div class="section">
            <h2>🎓 Диссертации и защиты (<?= $theses->count() ?>)</h2>
            <?php if ($theses->isEmpty()): ?>
                <p style="color: #7a8c9f; padding: 20px; background: #f8f9fc; border-radius: 8px; text-align: center;">
                    Диссертации отсутствуют
                </p>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>Тема</th>
                        <th>Аспирант</th>
                        <th>Дата защиты</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; foreach ($theses as $thesis): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($thesis->Topic ?? '—') ?></strong></td>
                            <td><?= $thesis->student ? htmlspecialchars($thesis->student->Full_name) : '—' ?></td>
                            <td><?= $thesis->Defense_date ? date('d.m.Y', strtotime($thesis->Defense_date)) : '—' ?></td>
                            <td>
                                <?php if (($thesis->Status ?? '') === 'defended'): ?>
                                    <span class="badge badge-success">Защищена</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">В процессе</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Научные руководители (только полный отчёт) -->
    <?php if ($type === 'all'): ?>
        <div class="section">
            <h2>👨‍🏫 Научные руководители (<?= $supervisors->count() ?>)</h2>
            <?php if ($supervisors->isEmpty()): ?>
                <p style="color: #7a8c9f; padding: 20px; background: #f8f9fc; border-radius: 8px; text-align: center;">
                    Научные руководители отсутствуют
                </p>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>ФИО</th>
                        <th>Учёная степень</th>
                        <th>Аспирантов</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $i = 1; foreach ($supervisors as $supervisor): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($supervisor->Full_Name) ?></strong></td>
                            <td><?= htmlspecialchars($supervisor->Degree_Title ?? '—') ?></td>
                            <td><span class="badge badge-warning"><?= $supervisor->students->count() ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="report-footer">
        Отчёт сформирован автоматически<br>
        Дата: <?= $generatedAt ?>
    </div>
</div>

</body>
</html>