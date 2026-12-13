<?php
require_once __DIR__ . '/api_helpers.php';
$cart  = getData('cart.json');
$items = $cart['items'] ?? [];
$total = 0; foreach ($items as $i) $total += $i['price'] * $i['quantity'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"><title>Корзина</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">

<h1 class="cart-page-title">Корзи<span class="highlight">на</span></h1>

<div class="cart-layout">
    <div id="cart-items-container" style="flex:1; display:flex; flex-direction:column; gap:20px;">
    <?php if (empty($items)): ?>
        <p style="text-align:center;padding:40px;color:#666;font-size:18px;">Ваша корзина пуста 🛒</p>
    <?php else: foreach ($items as $item): ?>
        <div class="cart-item-card">
            <div class="cart-item-img-wrapper">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
            </div>
            <div class="cart-item-info">
                <div class="item-title"><?= htmlspecialchars($item['title']) ?></div>
                <div class="item-meta">Размер: <span><?= htmlspecialchars($item['size']) ?></span><br>Цвет: <span><?= htmlspecialchars($item['color']) ?></span></div>
                <div class="item-qty-text">Кол-во: <span><?= $item['quantity'] ?> шт.</span></div>
                <div class="item-price"><span class="coin-icon"></span> <?= number_format($item['price'] * $item['quantity'], 1) ?></div>
            </div>
            <button class="btn-delete" onclick="deleteItem(<?= $item['id'] ?>)" title="Удалить">🗑️</button>
            <div class="qty-controls">
                <button class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, -1)">−</button>
                <span class="qty-value"><?= $item['quantity'] ?></span>
                <button class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, 1)">+</button>
            </div>
        </div>
    <?php endforeach; endif; ?>
    </div>

    <div class="order-summary-card">
        <h2 class="summary-title">Описание заказа</h2>
        <input type="text" class="comment-input" placeholder="Комментарий к заказу (необязательно)">
        <div class="total-row">
            <span class="total-label">Итого</span>
            <span class="total-amount"><span class="coin-icon"></span> <?= number_format($total, 1) ?></span>
        </div>
        <button class="btn-checkout" onclick="alert('Заказ оформлен! (заглушка)')">Оформить →</button>
    </div>
</div>
</main>

<script>
async function updateQty(id, delta) {
    const item = document.querySelector(`.cart-item-card .qty-controls button[onclick*="updateQty(${id}, -1)"]`)?.parentElement;
    const currentQty = parseInt(item?.querySelector('.qty-value').textContent || '1');
    const newQty = currentQty + delta;
    await fetch('/api/cart/update', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({id, quantity: newQty})
    });
    location.reload();
}
async function deleteItem(id) {
    if (!confirm('Удалить товар?')) return;
    await fetch('/api/cart/delete', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({id})
    });
    location.reload();
}
</script>
</body>
</html>