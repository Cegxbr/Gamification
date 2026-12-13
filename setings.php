<?php
require_once __DIR__ . '/api_helpers.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Настройки — Геймификация</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>

<main class="main-content">
    <h1 class="page-title">Настройки</h1>

    <div style="background:#fff;border-radius:12px;padding:30px;margin-top:20px;">
        <h3>Профиль</h3>
        <p style="color:#666;margin-bottom:20px;">Имя и телефон берутся из вашего профиля. Чтобы их изменить — отредактируйте <code>data/users.json</code>.</p>

        <div style="display:flex;gap:20px;flex-wrap:wrap;">
            <div style="flex:1;min-width:250px;">
                <label style="display:block;font-size:14px;color:#555;margin-bottom:6px;">Имя</label>
                <input type="text" value="<?= htmlspecialchars($user['name']) ?>" disabled
                       style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;background:#f5f5f5;box-sizing:border-box;">
            </div>
            <div style="flex:1;min-width:250px;">
                <label style="display:block;font-size:14px;color:#555;margin-bottom:6px;">Email</label>
                <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled
                       style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;background:#f5f5f5;box-sizing:border-box;">
            </div>
        </div>

        <div style="margin-top:20px;">
            <label style="display:block;font-size:14px;color:#555;margin-bottom:6px;">Telegram</label>
            <input type="text" value="<?= htmlspecialchars($user['telegram']) ?>" disabled
                   style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;background:#f5f5f5;box-sizing:border-box;">
        </div>

        <h3 style="margin-top:40px;">Сменить аватарку</h3>
        <p style="color:#666;margin-bottom:10px;">Вставьте ссылку на картинку</p>
        <input type="text" id="new-avatar" placeholder="https://..."
               value="<?= htmlspecialchars($user['avatar']) ?>"
               style="width:80%;padding:10px;border:1px solid #ddd;border-radius:6px;margin-bottom:10px;">
        <button onclick="saveAvatar()" class="btn-primary">Сохранить</button>
        <p id="avatar-status" style="color:#28a745;margin-top:10px;"></p>
    </div>
</main>

<script>
async function saveAvatar() {
    const url = document.getElementById('new-avatar').value.trim();
    if (!url) return alert('Введите ссылку');

    const res = await fetch('/api/profile/avatar', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ avatar: url })
    });
    const data = await res.json();

    if (data.success) {
        document.getElementById('avatar-status').textContent = '✅ Аватарка обновлена!';
        setTimeout(() => location.reload(), 800);
    } else {
        alert('Ошибка: ' + (data.error || 'неизвестно'));
    }
}
</script>
</body>
</html>