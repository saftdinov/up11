<section class="stats">
    <div class="stat-card">
        <span class="stat-value"><?= $countStudents ?? 0 ?></span>
        <span class="stat-label">АСПИРАНТОВ</span>
    </div>
    <div class="stat-card">
        <span class="stat-value"><?= $countPublications ?? 0 ?></span>
        <span class="stat-label">ПУБЛИКАЦИЙ</span>
    </div>
    <div class="stat-card">
        <span class="stat-value"><?= $countDefenses ?? 0 ?></span>
        <span class="stat-label">ЗАЩИТ В ЭТОМ ГОДУ</span>
    </div>
    <div class="stat-card">
        <span class="stat-value"><?= $countSupervisors ?? 0 ?></span>
        <span class="stat-label">НАУЧНЫХ РУКОВОДИТЕЛЕЙ</span>
    </div>
</section>

<section class="actions">
    <h2 class="section-title">Быстрые действия</h2>
    <div class="actions-grid">
        <a href="/up_1-master/public/students/create" class="action-btn">
            <span class="action-icon">+</span>
            <span>Добавить аспиранта</span>
        </a>
<<<<<<< HEAD
        <a href="/up_1-master/public/publications/create" class="action-btn">
            <span class="action-icon">📄</span>
            <span>Добавить публикацию</span>
        </a>
        <a href="/up_1-master/public/theses/create" class="action-btn">
            <span class="action-icon">🎓</span>
            <span>Добавить диссертацию</span>
        </a>
        <a href="/up_1-master/public/reports" class="action-btn">
            <span class="action-icon">📊</span>
            <span>Сформировать отчёт</span>
=======
        <a href="#" class="action-btn">
            <span class="action-icon">📄</span>
            <span>Добавить публикацию</span>
        </a>
        <a href="#" class="action-btn">
            <span class="action-icon">📊</span>
            <span>Сформировать отчет</span>
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
        </a>
    </div>
</section>