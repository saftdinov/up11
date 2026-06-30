<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="color: #2d3748; margin-bottom: 30px;">➕ Добавить пользователя</h1>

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

        <form method="POST" action="/up_1-master/public/admin/users"
              style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">Имя *</label>
                <input type="text" name="name" value="<?= $old['name'] ?? '' ?>"
                       style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">Логин *</label>
                <input type="text" name="login" value="<?= $old['login'] ?? '' ?>"
                       style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">Пароль *</label>
                <input type="password" name="password"
                       style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #5a6c84;">Роль *</label>
                <select name="role" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 15px;">
                    <option value="staff" <?= ($old['role'] ?? '') === 'staff' ? 'selected' : '' ?>>👤 Сотрудник</option>
                    <option value="admin" <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>👑 Администратор</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 30px;">
                <button type="submit"
                        style="flex: 1; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer;">
                    Создать пользователя
                </button>
                <a href="/up_1-master/public/admin/users"
                   style="flex: 1; padding: 14px; background: #f8f9fc; color: #5a6c84; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; font-weight: 600; text-align: center; text-decoration: none;">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>