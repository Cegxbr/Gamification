<?php
require_once __DIR__ . '/api_helpers.php';
$tasks = getData('tasks.json');
?>
<!DOCTYPE html><html lang="ru"><head>
    <meta charset="UTF-8"><title>Биржа задач</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">Биржа задач</h1>
    <div class="catalog-grid" style="margin-top:20px;">
        <?php foreach ($tasks as $t): ?>
            <div class="catalog-card">
                <h3 class="card-title"><?= htmlspecialchars($t['title']) ?></h3>
                <p style="color:#666;font-size:14px;"><?= htmlspecialchars($t['desc']) ?></p>
                <div class="card-footer">
                    <span class="card-price"><span class="coin-icon"></span> <?= $t['reward'] ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
</body></html>