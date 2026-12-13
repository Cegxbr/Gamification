<?php require_once __DIR__ . '/api_helpers.php'; ?>
<!DOCTYPE html><html lang="ru"><head>
    <meta charset="UTF-8"><title>Лидерборды</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">Лидерборды</h1>
    <p>Выбери свою арену для соревнований!</p>
    <div class="grid-cards" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px;">
        <a href="top-bonuses.php" class="activity-card" style="text-decoration:none;">
            <div class="icon-circle">🎯</div>
            <h3>Самый активный</h3>
            <p>ТОП по бонусам</p>
        </a>
        <a href="top-active.php" class="activity-card" style="text-decoration:none;">
            <div class="icon-circle">🎯</div>
            <h3>ТОП по Бонусам</h3>
            <p>Выполненные активности</p>
        </a>
    </div>
</main>
</body></html>