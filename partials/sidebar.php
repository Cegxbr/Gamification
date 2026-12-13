<?php
require_once __DIR__ . '/../api_helpers.php';
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);

$menu = [
    'cart.php'     => 'Корзина',
    'catalog.php'  => 'Покупки',
    'active.php'   => 'Активности',
    'setings.php'  => 'Настройки',
];
?>
<aside class="sidebar">
    <input type="checkbox" id="burger-toggle" class="burger-toggle">

    <div class="sidebar-header">
        <a href="lc.php" class="profile">
            <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Аватар" class="profile-img">
            <div class="profile-info">
                <h3><?= htmlspecialchars($user['name']) ?></h3>
                <p><?= htmlspecialchars($user['phone'] ?? '+7 (999) 99-99-99') ?></p>
            </div>
        </a>
        <label for="burger-toggle" class="burger-icon">☰</label>
    </div>

    <ul class="nav-menu">
        <?php foreach ($menu as $href => $label): ?>
            <li><a href="<?= $href ?>" class="<?= $currentPage === $href ? 'active' : '' ?>"><?= $label ?></a></li>
        <?php endforeach; ?>
        <li><a href="admin.php" style="color:#e63946; font-weight:bold;">⚙️ Админ-панель</a></li>
        <li><a href="index.php" class="logout">Выйти из аккаунта</a></li>
    </ul>
</aside>