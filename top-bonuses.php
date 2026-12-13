<?php
require_once __DIR__ . '/api_helpers.php';
$lb = getData('leaderboard.json');
$list = $lb['bonus'] ?? [];
?>
<!DOCTYPE html><html lang="ru"><head>
    <meta charset="UTF-8"><title>ТОП по Бонусам</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">🏆 ТОП по Бонусам</h1>
    <div style="background:#fff;border-radius:12px;padding:20px;margin-top:20px;">
        <?php foreach ($list as $i => $u): ?>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid #eee;">
                <span><?= $i+1 ?>. <?= htmlspecialchars($u['name']) ?></span>
                <strong style="color:#ff6b00;"><?= $u['score'] ?> ₽</strong>
            </div>
        <?php endforeach; ?>
    </div>
</main>
</body></html>