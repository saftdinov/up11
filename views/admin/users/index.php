<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="color: #2d3748; margin: 0;">👥 Управление пользователями</h1>
            <a href="/up_1-master/public/admin/users/create"
               style="padding: 12px 24px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                + Добавить пользователя
            </a>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fc; border-bottom: 2px solid #eef2f7;">
                <tr>
                    <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">ID</th>
                    <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Имя</th>
                    <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Логин</th>
                    <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Роль</th>
                    <th style="padding: 16px; text-align: left; color: #5a6c84; font-weight: 600;">Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr style="border-bottom: 1px solid #eef2f7;">
                        <td style="padding: 16px; color: #2d3748;"><?= $user->id ?></td>
                        <td style="padding: 16px; color: #2d3748;"><?= htmlspecialchars($user->name) ?></td>
                        <td style="padding: 16px; color: #5a6c84;"><?= htmlspecialchars($user->login) ?></td>
                        <td style="padding: 16px;">
                            <?php if ($user->id == $currentUser->id): ?>
                                <span style="padding: 6px 12px; background: #e0e0e0; border-radius: 6px; color: #5a6c84; font-size: 13px;">
                                        <?= $user->role === 'admin' ? '👑 Администратор' : '👤 Сотрудник' ?>
                                    </span>
                            <?php else: ?>
                                <form method="POST" action="/up_1-master/public/admin/users/update-role" style="display: inline;">
                                    <select name="role" onchange="this.form.submit()"
                                            style="padding: 6px 12px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 13px; cursor: pointer;">
                                        <option value="staff" <?= $user->role === 'staff' ? 'selected' : '' ?>>👤 Сотрудник</option>
                                        <option value="admin" <?= $user->role === 'admin' ? 'selected' : '' ?>>👑 Администратор</option>
                                    </select>
                                    <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                </form>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 16px;">
                            <?php if ($user->id != $currentUser->id): ?>
                                <form method="POST" action="/up_1-master/public/admin/users/delete" style="display: inline;"
                                      onsubmit="return confirm('Вы уверены, что хотите удалить пользователя <?= htmlspecialchars($user->name) ?>?')">
                                    <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                    <button type="submit"
                                            style="padding: 6px 12px; background: #fee; color: #c00; border: 1px solid #fcc; border-radius: 6px; font-size: 13px; cursor: pointer;">
                                        🗑️ Удалить
                                    </button>
                                </form>
                            <?php else: ?>
                                <span style="color: #7a8c9f; font-size: 13px;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 30px;">
            <a href="/up_1-master/public/hello"
               style="padding: 12px 24px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid #e0e0e0;">
                ← На главную
            </a>
        </div>
    </div>
</div>