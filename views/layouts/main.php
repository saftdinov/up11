<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учет научной деятельности</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #2d3748;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 0;
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { font-size: 22px; font-weight: 600; }
        .user-menu { display: flex; align-items: center; gap: 16px; }
        .btn-logout {
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.3); }
        .nav {
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }
        .nav-list {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            list-style: none;
            gap: 4px;
        }
        .nav-item {
            display: block;
            padding: 14px 18px;
            color: #5a6c84;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 2px solid transparent;
        }
        .nav-item:hover { color: #667eea; }
        .nav-item.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>
<header class="header">
    <div class="header-content">
        <h1 class="logo">Учет научной деятельности</h1>
        <div class="user-menu">
            <?php if (\Src\Auth\Auth::check()): ?>
                <?php
                $user = \Src\Auth\Auth::user();
                $roleText = $user->role === 'admin' ? '👑 Администратор' : ' Сотрудник научного отдела';
                ?>
                <span style="color: rgba(255,255,255,0.9); font-size: 14px;"><?= $roleText ?></span>
                <span style="color: rgba(255,255,255,0.7);">|</span>
                <span style="color: rgba(255,255,255,0.9); font-size: 14px;"><?= htmlspecialchars($user->name) ?></span>
                <a href="/up_1-master/public/logout" class="btn-logout">Выход</a>
            <?php else: ?>
                <a href="/up_1-master/public/login" class="btn-logout">Вход</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<nav class="nav">
    <ul class="nav-list">
        <li><a href="/up_1-master/public/hello" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/hello') !== false) ? 'active' : '' ?>">Главная</a></li>
        <li><a href="/up_1-master/public/students" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/students') !== false) ? 'active' : '' ?>">Аспиранты</a></li>
        <li><a href="/up_1-master/public/publications" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/publications') !== false) ? 'active' : '' ?>">Публикации</a></li>
        <li><a href="/up_1-master/public/theses" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/theses') !== false) ? 'active' : '' ?>">Диссертации</a></li>
        <li><a href="/up_1-master/public/reports" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], '/reports') !== false) ? 'active' : '' ?>">Отчёты</a></li>
        <?php if (\Src\Auth\Auth::check() && \Src\Auth\Auth::user()->role === 'admin'): ?>
            <li><a href="/up_1-master/public/admin/users" class="nav-item" style="color: #764ba2;">👑 Админ-панель</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
    <?= $content ?? '' ?>
</main>
</body>
</html>