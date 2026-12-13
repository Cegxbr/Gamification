<?php
require_once __DIR__ . '/api_helpers.php';
$challenges = getData('challenges.json');
$current   = array_filter($challenges, fn($c) => ($c['status'] ?? 'current') === 'current');
$completed = array_filter($challenges, fn($c) => ($c['status'] ?? 'current') === 'completed');

function renderTags(array $tags): string {
    return '<div class="tags-row" style="margin-bottom:15px;">' .
        implode('', array_map(fn($t) => 
            '<span class="tag ' . ((str_contains($t,'Личный')||str_contains($t,'Командный')) ? 'tag-blue' : 'tag-orange') . '">' . htmlspecialchars($t) . '</span>', $tags)) .
        '</div>';
}
?>
<!DOCTYPE html>
<html lang="ru"><head>
    <meta charset="UTF-8"><title>Челленджи</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">

<h1 class="section-title-red">Текущие челленджи</h1>
<p class="section-subtitle">Участвуйте в соревнованиях и зарабатывайте дополнительные бонусы!</p>

<?php foreach ($current as $ch): 
    $percent = $ch['progress']['total'] > 0 ? ($ch['progress']['current'] / $ch['progress']['total']) * 100 : 0;
?>
    <div class="challenge-card current-challenge">
        <h2 class="challenge-title"><?= htmlspecialchars($ch['title']) ?></h2>
        <p class="challenge-desc"><?= htmlspecialchars($ch['desc']) ?></p>
        <?= renderTags($ch['tags']) ?>
        <div class="challenge-meta">
            <div><span>Цель:</span> <?= htmlspecialchars($ch['meta']['goal']) ?></div>
            <div><span>Награда:</span> <?= htmlspecialchars($ch['meta']['reward']) ?></div>
            <div><span>Срок:</span> <?= htmlspecialchars($ch['meta']['deadline']) ?></div>
            <?php if (!empty($ch['meta']['department'])): ?>
                <div><span>Для отдела:</span> <?= htmlspecialchars($ch['meta']['department']) ?></div>
            <?php endif; ?>
        </div>
        <div class="progress-block">
            <span class="progress-label"><?= htmlspecialchars($ch['progress']['label']) ?></span>
            <div class="progress-bar-wrapper">
                <div class="progress-track">
                    <div class="progress-fill" style="width:<?= $percent ?>%"></div>
                </div>
                <span class="progress-text"><?= htmlspecialchars($ch['progress']['text']) ?></span>
            </div>
        </div>
        <button onclick="location.href='challenge-details.php?id=<?= $ch['id'] ?>'" class="btn-start">
            <span style="font-size:12px;">▶</span> Подробнее и начать
        </button>
    </div>
<?php endforeach; ?>

<h1 class="section-title-red margin-top">Завершенные челленджи</h1>
<div class="completed-grid">
    <?php foreach ($completed as $ch): ?>
        <div class="challenge-card completed-challenge">
            <div class="completed-header">
                <span class="challenge-number"><?= $ch['id'] ?></span>
                <h3 class="completed-title"><?= htmlspecialchars($ch['title']) ?></h3>
            </div>
            <?php if (!empty($ch['desc'])): ?><p class="challenge-desc"><?= htmlspecialchars($ch['desc']) ?></p><?php endif; ?>
            <?= renderTags($ch['tags']) ?>
            <div class="completed-meta">
                <div>Завершен: <span><?= htmlspecialchars($ch['completed_meta']['date']) ?></span></div>
                <div>Ваш прогресс: <span><?= htmlspecialchars($ch['completed_meta']['progress']) ?></span></div>
                <div>Победители: <span><?= htmlspecialchars($ch['completed_meta']['winners']) ?></span></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</main>
</body></html>