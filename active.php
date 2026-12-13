<?php
require_once __DIR__ . '/api_helpers.php';
$activities = getData('activities.json');
?>
<!DOCTYPE html>
<html lang="ru"><head>
    <meta charset="UTF-8"><title>Активности</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">Активности</h1>
    <div class="activities-grid">
        <?php foreach ($activities as $a): ?>
            <a href="<?= htmlspecialchars($a['link']) ?>" class="activity-card">
                <div class="icon-circle"><?= $a['icon'] ?></div>
                <h3><?= $a['title'] ?></h3>
                <p><?= htmlspecialchars($a['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</main>
</body></html>