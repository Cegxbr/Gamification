<?php
require_once __DIR__ . '/api_helpers.php';
$wheel = getData('wheel.json');
$balance = $wheel['balances'][1] ?? 1000;
$history = array_filter($wheel['history'] ?? [], fn($h) => $h['user_id'] === 1);
?>
<!DOCTYPE html>
<html lang="ru"><head>
    <meta charset="UTF-8"><title>Колесо Фортуны</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">Колесо Фортуны</h1>
    <div class="wheel-container" style="display:flex;gap:40px;align-items:center;background:#fff;padding:30px;border-radius:12px;margin-bottom:20px;">
        <div>
            <p>Ваш баланс: <strong id="balance"><?= $balance ?></strong> ₽</p>
            <div style="margin-top:15px;">
                <label>Ставка: </label>
                <input type="number" id="bet" value="100" step="100" min="100" style="padding:6px;width:100px;">
                <button id="spin-btn" style="padding:10px 20px;background:#ff6b00;color:#fff;border:none;border-radius:6px;cursor:pointer;margin-left:10px;">Крутить</button>
            </div>
            <h3 id="result" style="margin-top:20px;"></h3>
        </div>
        <div style="flex:1;text-align:center;">
            <div id="wheel-graphic" style="width:200px;height:200px;border-radius:50%;margin:0 auto;background:conic-gradient(#ff6b00 0 72deg,#1d3557 72deg 144deg,#e63946 144deg 216deg,#4caf50 216deg 288deg,#ffc107 288deg 360deg);display:flex;justify-content:center;align-items:center;border:5px solid #fff;box-shadow:0 0 20px rgba(0,0,0,.2);transition:transform 3s cubic-bezier(.2,.8,.2,1);">
                <div style="background:#fff;width:60px;height:60px;border-radius:50%;display:flex;justify-content:center;align-items:center;font-weight:bold;color:#ff6b00;">WIN</div>
            </div>
        </div>
    </div>
    <h3>История вращений</h3>
    <ul style="list-style:none;background:#fff;border-radius:12px;padding:20px;">
        <?php if (empty($history)): ?>
            <li style="color:#999;">Пока нет вращений</li>
        <?php else: foreach (array_reverse($history) as $h): ?>
            <li style="padding:10px 0;border-bottom:1px solid #eee;">
                <?= $h['date'] ?> — Ставка: <?= $h['bet'] ?> ₽ | Выигрыш: <strong><?= $h['win'] ?> ₽</strong>
            </li>
        <?php endforeach; endif; ?>
    </ul>
</main>
<script>
document.getElementById('spin-btn').onclick = async () => {
    const bet = parseInt(document.getElementById('bet').value);
    if (bet < 100) return alert('Мин. ставка 100');
    document.getElementById('wheel-graphic').style.transform = `rotate(${1080 + Math.random()*360}deg)`;
    setTimeout(async () => {
        const r = await fetch('/api/wheel/spin', {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({bet})
        });
        const d = await r.json();
        if (d.error) alert(d.error); else location.reload();
    }, 3000);
};
</script>
</body></html>