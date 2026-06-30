<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="color: #2d3748; margin: 0;">🎓 Список диссертаций</h1>
            <a href="/up_1-master/public/theses/create"
               style="padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                + Добавить диссертацию
            </a>
        </div>

        <?php if ($theses->isEmpty()): ?>
            <div style="background: white; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                <p style="color: #7a8c9f; font-size: 16px;">Диссертации пока не добавлены</p>
                <a href="/up_1-master/public/theses/create"
                   style="display: inline-block; margin-top: 16px; padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                    Добавить первую диссертацию
                </a>
            </div>
        <?php else: ?>
            <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f8f9fc; border-bottom: 2px solid #eef2f7;">
                    <tr>
                        <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Тема</th>
                        <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Аспирант</th>
                        <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Дата защиты</th>
                        <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Статус</th>
                        <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($theses as $thesis): ?>
                        <tr style="border-bottom: 1px solid #eef2f7;">
                            <td style="padding: 16px; color: #2d3748; font-weight: 500;">
                                <?= htmlspecialchars($thesis->Topic) ?>
                            </td>
                            <td style="padding: 16px; color: #5a6c84;">
                                <?php if ($thesis->student): ?>
                                    <?= htmlspecialchars($thesis->student->Full_name) ?>
                                <?php else: ?>
                                    <span style="color: #7a8c9f;">Не указан</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 16px; color: #5a6c84;">
                                <?= $thesis->Defense_date ? date('d.m.Y', strtotime($thesis->Defense_date)) : '—' ?>
                            </td>
                            <td style="padding: 16px;">
                                <?php if ($thesis->Status === 'defended'): ?>
                                    <span style="padding: 6px 12px; background: #e8f5e9; color: #2e7d32; border-radius: 6px; font-size: 13px; font-weight: 600;">
                                            ✅ Защищена
                                        </span>
                                <?php else: ?>
                                    <span style="padding: 6px 12px; background: #fff3e0; color: #ef6c00; border-radius: 6px; font-size: 13px; font-weight: 600;">
                                            ⏳ В процессе
                                        </span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 16px;">
                                <a href="/up_1-master/public/theses/<?= $thesis->Dissertation_ID ?>/edit"
                                   style="color: #667eea; text-decoration: none; margin-right: 12px;">
                                    ✏️ Редактировать
                                </a>
                                <form method="POST" action="/up_1-master/public/theses/<?= $thesis->Dissertation_ID ?>/delete"
                                      style="display: inline;"
                                      onsubmit="return confirm('Удалить диссертацию?')">
                                    <button type="submit"
                                            style="background: none; border: none; color: #c00; cursor: pointer; font-size: 14px;">
                                        ️ Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div style="margin-top: 30px;">
            <a href="/up_1-master/public/hello"
               style="padding: 12px 24px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid #e0e0e0;">
                ← На главную
            </a>
        </div>
    </div>
</div>