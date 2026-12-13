<!DOCTYPE html><html lang="ru"><head>
    <meta charset="UTF-8"><title>Pomodoro</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">🍅 Pomodoro Таймер</h1>
    <div style="text-align:center;background:#fff;border-radius:12px;padding:40px;margin-top:20px;">
        <div id="timer" style="font-size:80px;font-weight:bold;color:#e63946;">25:00</div>
        <button onclick="startTimer()" class="btn-primary" style="margin-top:20px;">Старт</button>
    </div>
</main>
<script>
let sec = 25 * 60, int = null;
function startTimer() {
    if (int) return;
    int = setInterval(() => {
        sec--;
        const m = String(Math.floor(sec/60)).padStart(2,'0');
        const s = String(sec%60).padStart(2,'0');
        document.getElementById('timer').textContent = `${m}:${s}`;
        if (sec <= 0) { clearInterval(int); int=null; alert('Время вышло!'); }
    }, 1000);
}
</script>
</body></html>