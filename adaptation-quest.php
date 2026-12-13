<?php
require_once __DIR__ . '/api_helpers.php';
$quest = getData('quest.json');
?>
<!DOCTYPE html>
<html lang="ru"><head>
    <meta charset="UTF-8"><title>Адаптационный квест</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <div class="quest-page-wrapper">
        <h1 class="quest-main-title"><?= htmlspecialchars($quest['title']) ?></h1>
        <div class="quest-intro-box"><?= htmlspecialchars($quest['intro']) ?></div>
        <div class="quest-timeline">
            <?php foreach ($quest['steps'] as $step): ?>
                <div class="quest-step <?= $step['status'] ?>">
                    <div class="step-marker"><?= $step['id'] ?></div>
                    <div class="step-content">
                        <div class="step-title"><?= htmlspecialchars($step['title']) ?></div>
                        <div class="step-bonus"><?= htmlspecialchars($step['bonus']) ?></div>
                        <?php if ($step['status'] === 'active'): ?>
                            <button class="btn-start-quest">Начать задание</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
</body></html>