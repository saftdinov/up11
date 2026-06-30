<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="color: #2d3748; margin: 0;">✏️ Редактирование диссертации</h1>
            <a href="/up_1-master/public/theses"
               style="padding: 10px 20px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid #e0e0e0;">
                ← Назад к списку
            </a>
        </div>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div style="background: #fee; border: 1px solid #fcc; color: #c00; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $field => $fieldErrors): ?>
                        <?php foreach ($fieldErrors as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/up_1-master/public/theses/<?= $thesis->Dissertation_ID ?>/update"
              style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">
                    Тема диссертации *
                </label>
                <input
                    type="text"
                    name="topic"
                    value="<?= htmlspecialchars($old['topic'] ?? $thesis->Topic) ?>"
                    style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;"
                    required
                >
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">
                    Аспирант *
                </label>
                <select
                    name="student_id"
                    style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;"
                    required
                >
                    <option value="">Выберите аспиранта</option>
                    <?php foreach ($students as $student): ?>
                        <option value="<?= $student->{"Graduate student_ID"} ?>"
                                <?= ($old['student_id'] ?? $thesis->{"Graduate student_ID"}) == $student->{"Graduate student_ID"} ? 'selected' : '' ?>>
                            <?= htmlspecialchars($student->Full_name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">
                    Дата защиты *
                </label>
                <input
                    type="date"
                    name="defense_date"
                    value="<?= $old['defense_date'] ?? $thesis->Defense_date ?>"
                    style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;"
                    required
                >
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">
                    Статус *
                </label>
                <select
                    name="status"
                    style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;"
                    required
                >
                    <option value="">Выберите статус</option>
                    <option value="in_progress" <?= ($old['status'] ?? $thesis->Status) === 'in_progress' ? 'selected' : '' ?>> В процессе</option>
                    <option value="defended" <?= ($old['status'] ?? $thesis->Status) === 'defended' ? 'selected' : '' ?>>✅ Защищена</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button
                    type="submit"
                    style="flex: 1; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;"
                >
                    💾 Сохранить изменения
                </button>
                <a
                    href="/up_1-master/public/theses"
                    style="flex: 1; padding: 14px; background: #f8f9fc; color: #5a6c84; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; font-weight: 600; text-align: center; text-decoration: none;"
                >
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>