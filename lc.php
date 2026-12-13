<?php
require_once __DIR__ . '/api_helpers.php';
$user       = currentUser();
$badges     = getData('badges.json');
$activities = getData('user_activities.json');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">

    <div class="profile-header" style="display:flex;gap:20px;margin-bottom:30px;">
        <div class="balance-card" style="flex:1;background:#e63946;color:#fff;padding:20px;border-radius:12px;">
            <span>Баланс</span><h2><?= number_format($user['balance'], 2) ?> ₽</h2>
        </div>
        <div class="balance-card" style="flex:1;background:#6c757d;color:#fff;padding:20px;border-radius:12px;">
            <span>Начислено</span><h2><?= number_format($user['total_earned'], 2) ?> ₽</h2>
        </div>
        <div class="balance-card" style="flex:1;background:#1d3557;color:#fff;padding:20px;border-radius:12px;">
            <span>Затрачено</span><h2><?= number_format($user['total_spent'], 2) ?> ₽</h2>
        </div>
    </div>

    <div class="profile-layout">
        <div class="profile-sidebar-card">
            <img src="<?= htmlspecialchars($user['avatar']) ?>" class="profile-avatar-large" alt="Аватар">
            <h1 class="profile-name"><?= htmlspecialchars($user['name']) ?></h1>
            <div class="profile-birthdate"><span>📅</span> <?= htmlspecialchars($user['birthdate']) ?></div>
            <div class="profile-contacts" style="margin:15px 0;font-size:14px;color:#555;">
                <div>✉️ <?= htmlspecialchars($user['email']) ?></div>
                <div>✈️ <?= htmlspecialchars($user['telegram']) ?></div>
            </div>
            <div class="profile-divider"></div>
            <div class="profile-about-title">О себе</div>
            <p class="profile-about-text"><?= htmlspecialchars($user['about']) ?></p>
        </div>

        <div class="profile-main">
            <div class="right-section-card">
                <div class="section-header-row">
                    <h2 class="section-title">Бейджи</h2>
                    <span class="section-count">Всего: <?= count($badges) ?></span>
                </div>
                <div class="filter-tabs">
                    <button class="filter-btn active" onclick="filterBadges('all',this)">Все</button>
                    <button class="filter-btn" onclick="filterBadges('earned',this)">Заработанные</button>
                    <button class="filter-btn" onclick="filterBadges('purchased',this)">Приобретенные</button>
                </div>
                <div class="badges-grid">
                    <?php foreach ($badges as $b): ?>
                        <div class="badge-item-wrapper" data-status="<?= $b['status'] ?>">
                            <?php if (!empty($b['has_notification'])): ?><div class="badge-notification-dot"></div><?php endif; ?>
                            <img src="<?= htmlspecialchars($b['image']) ?>" class="badge-image" alt="Бейдж">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="right-section-card">
                <div class="section-header-row"><h2 class="section-title">Последние активности</h2></div>
                <div class="activities-list">
                    <?php foreach ($activities as $a): ?>
                        <div class="activity-list-item">
                            <div class="activity-item-title"><?= htmlspecialchars($a['title']) ?></div>
                            <div class="activity-item-status"><?= htmlspecialchars($a['status']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function filterBadges(f, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.badge-item-wrapper').forEach(el => {
        el.style.display = (f === 'all' || el.dataset.status === f) ? '' : 'none';
    });
}
</script>
</body>
</html>