<?php
require_once __DIR__ . '/api_helpers.php';
$catalog = array_slice(getData('catalog.json'), 0, 3);
$posts   = getData('blog.json');
$cart    = getData('cart.json');
$cartCnt = array_sum(array_column($cart['items'] ?? [], 'quantity'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная — Геймификация</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body class="home-page">

<header class="site-header">
    <div class="header-left">
        <a href="index.php" class="logo">LOGO</a>
        <nav class="main-nav">
            <a href="catalog.php">Каталог</a><a href="#">О нас</a><a href="#">Блог</a>
        </nav>
    </div>
    <div class="header-right">
        <div class="search-bar"><span style="color:#999;margin-right:5px;">🔍</span>
            <input type="text" placeholder="Поиск по каталогу...">
        </div>
        <div class="header-icons"><a href="cart.php">🛒 <span class="cart-badge"><?= $cartCnt ?></span></a></div>
        <div class="header-icons"><a href="lc.php">👤</a></div>
    </div>
</header>

<section class="hero-section">
    <div class="hero-text">
        <h1>Добро пожаловать в мир корпоративных бонусов</h1>
        <p>Выполняйте задания, развивайтесь, участвуйте в челленджах и обменивайте баллы на подарки.</p>
        <div class="hero-buttons">
            <a href="active.php" class="btn-primary">Начать играть</a>
            <a href="catalog.php" class="btn-secondary">Смотреть каталог</a>
        </div>
    </div>
    <div class="hero-image"></div>
</section>

<div class="marquee"><div class="marquee-content">
    🔥 Новые челленджи уже доступны! &nbsp;&nbsp;&nbsp; 🎁 В каталоге пополнение! &nbsp;&nbsp;&nbsp;
    🏆 Следите за рейтингом в Лидербордах. &nbsp;&nbsp;&nbsp;
    🔥 Новые челленджи уже доступны! &nbsp;&nbsp;&nbsp; 🎁 В каталоге пополнение!
</div></div>

<section class="promo-section">
    <div class="promo-block">
        <div class="promo-text">
            <h2>Зарабатывай баллы за полезные привычки</h2>
            <p>Выполняй задания на Бирже задач, проходи квест и получай бонусы.</p>
        </div>
        <div class="promo-image"></div>
    </div>
    <div class="promo-block reverse">
        <div class="promo-text">
            <h2>Соревнуйся с коллегами</h2>
            <p>Участвуй в командных челленджах и следи за успехами в рейтингах.</p>
        </div>
        <div class="promo-image"></div>
    </div>
</section>

<section class="rules-section">
    <h2 class="rules-title">Основные правила геймификации</h2>
    <div class="rules-grid">
        <div class="rule-list">
            <?php $rules = [
                ['Выполняйте задачи:', 'Берите задания на бирже и зарабатывайте валюту.'],
                ['Участвуйте в активностях:', 'Крутите колесо, проходите опросы, соревнуйтесь.'],
                ['Копите и тратьте:', 'Обменивайте баллы на товары из каталога.'],
                ['Следите за прогрессом:', 'Ваши достижения видны в профиле.'],
            ]; foreach ($rules as $i => [$b, $t]): ?>
                <div class="rule-item">
                    <div class="rule-number"><?= $i+1 ?></div>
                    <div class="rule-text"><b><?= $b ?></b> <?= $t ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="rules-image"></div>
    </div>
</section>

<section class="home-catalog-section">
    <div class="section-header-flex">
        <h2>Товары из каталога</h2>
        <a href="catalog.php" style="color:var(--brand-primary); text-decoration:none; font-weight:600;">Весь каталог →</a>
    </div>
    <div class="home-catalog-grid">
        <?php foreach ($catalog as $p): ?>
            <div class="catalog-card">
                <div class="card-image-wrapper"><img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>"></div>
                <h3 class="card-title"><?= htmlspecialchars($p['title']) ?></h3>
                <div class="card-footer">
                    <span class="card-price"><span class="coin-icon"></span> <?= $p['price'] ?></span>
                    <span class="card-arrow" onclick="addToCart(<?= $p['id'] ?>)" style="cursor:pointer;">→</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button onclick="location.href='catalog.php'" class="btn-more-center">Смотреть ещё ⌄</button>
</section>

<section class="blog-section">
    <h2 style="font-size:28px;margin-bottom:30px;">Последние посты в блоге</h2>
    <div class="blog-grid">
        <?php foreach ($posts as $p): ?>
            <div class="blog-post">
                <div class="blog-image"></div>
                <div class="blog-date"><?= htmlspecialchars($p['date']) ?></div>
                <a href="#" class="blog-title"><?= htmlspecialchars($p['title']) ?></a>
                <p style="color:var(--text-muted);font-size:14px;line-height:1.5;"><?= htmlspecialchars($p['excerpt']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="feedback-section">
    <h2>Остались вопросы?</h2>
    <form class="feedback-form" id="feedback-form">
        <input type="text" name="name" placeholder="Ваше имя" required>
        <input type="email" name="email" placeholder="Ваш E-mail" required>
        <textarea name="message" placeholder="Ваше сообщение..." required></textarea>
        <button type="submit" class="btn-primary" style="margin-top:10px;">Отправить</button>
    </form>
</section>

<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <span class="footer-logo">LOGO</span>
            <p class="footer-desc">Платформа для мотивации сотрудников.</p>
        </div>
        <div class="footer-col"><h4>Навигация</h4><ul>
            <li><a href="active.php">Активности</a></li>
            <li><a href="catalog.php">Каталог</a></li>
            <li><a href="leaderboards.php">Лидерборды</a></li>
        </ul></div>
        <div class="footer-col"><h4>Контакты</h4><ul>
            <li><a href="mailto:info@example.com">info@example.com</a></li>
            <li><a href="tel:+79999999999">+7 (999) 99-99-99</a></li>
        </ul></div>
        <div class="footer-col"><h4>Соцсети</h4><ul>
            <li><a href="#">Telegram</a></li><li><a href="#">VK</a></li><li><a href="#">YouTube</a></li>
        </ul></div>
    </div>
    <div class="footer-bottom">© 2023 Все права защищены.</div>
</footer>

<script>
async function addToCart(id) {
    const r = await fetch('/api/cart/add', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({id})
    });
    if ((await r.json()).success) location.reload();
}
document.getElementById('feedback-form').addEventListener('submit', async e => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const r = await fetch('/api/feedback', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify(Object.fromEntries(fd))
    });
    if ((await r.json()).success) { alert('Спасибо!'); e.target.reset(); }
});
</script>
</body>
</html>