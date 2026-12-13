<?php
require_once __DIR__ . '/api_helpers.php';
$employees = getData('employees.json');
?>
<!DOCTYPE html>
<html lang="ru"><head>
    <meta charset="UTF-8"><title>Сотрудники</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="employees-page-title">Сотрудники компании</h1>
    <div class="employees-list">
        <?php foreach ($employees as $e): ?>
            <a href="profile.php?id=<?= $e['id'] ?>" class="employee-card">
                <div class="emp-avatar">
                    <?php if (!empty($e['avatar'])): ?>
                        <img src="<?= htmlspecialchars($e['avatar']) ?>" alt="<?= htmlspecialchars($e['name']) ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                    <?php else: ?>👤<?php endif; ?>
                </div>
                <div class="emp-info">
                    <div class="emp-name"><?= htmlspecialchars($e['name']) ?></div>
                    <div class="emp-role"><?= $e['role'] ? htmlspecialchars($e['role']) : '&nbsp;' ?></div>
                    <?php if (!empty($e['department'])): ?>
                        <div class="emp-dept"><?= htmlspecialchars($e['department']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="emp-badges">
                    <?php if ($e['badges_count'] > 0): ?>
                        <img src="https://via.placeholder.com/24/556B2F/FFFFFF?text=🏆" alt="Бейдж" class="badge-icon" style="background:#556B2F;">
                        <span class="badge-count"><?= $e['badges_count'] ?> бейджей</span>
                    <?php else: ?>
                        <span class="no-badges">Нет бейджей</span>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</main>
</body></html>