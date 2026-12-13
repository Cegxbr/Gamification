<?php
require_once __DIR__ . '/api_helpers.php';
$catalog = getData('catalog.json');
$categories = array_unique(array_column($catalog, 'category'));
$activeCat = $_GET['cat'] ?? 'all';
if ($activeCat !== 'all') {
    $catalog = array_filter($catalog, fn($p) => $p['category'] === $activeCat);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><title>Каталог</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">

<div class="catalog-header">
    <h1 class="catalog-title">Катал<span class="logo-box">ог</span></h1>
    <div class="dropdown-wrapper">
        <button class="dropdown-btn">Категории <span style="font-size:12px;">^</span></button>
        <ul class="dropdown-menu">
            <li><a href="catalog.php?cat=all">Все категории</a></li>
            <?php foreach ($categories as $c): ?>
                <li><a href="catalog.php?cat=<?= urlencode($c) ?>"><?= htmlspecialchars($c) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<h2 class="catalog-section-title"><?= $activeCat === 'all' ? 'Все товары' : htmlspecialchars($activeCat) ?></h2>

<div class="catalog-grid">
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

</main>
<script>
async function addToCart(id) {
    const r = await fetch('/api/cart/add', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({id})
    });
    if ((await r.json()).success) alert('Товар добавлен в корзину!');
}
</script>
</body>
</html>