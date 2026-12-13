<?php
require_once __DIR__ . '/api_helpers.php';
$user = currentUser();
?>
<!DOCTYPE html><html lang="ru"><head>
    <meta charset="UTF-8"><title>Настройки</title>
    <link rel="stylesheet" href="style/style.css">
</head><body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content">
    <h1 class="page-title">Настройки</h1>
    <div style="background:#fff;border-radius:12px;padding:30px;margin-top:20px;">
        <h3>Сменить аватарку</h3>
        <p style="color:#666;margin-bottom:10px;">Вставьте ссылку на картинку</p>
        <input type="text" id="new-avatar" placeholder="https://..." style="width:80%;padding:8px;margin-bottom:10px;" value="<?= htmlspecialchars($user['avatar']) ?>">
        <button onclick="saveAvatar()" class="btn-primary">Сохранить</button>
    </div>
</main>
<script>
async function saveAvatar() {
    // Для простоты — сохранение в users.json через API (нужно добавить эндпоинт) либо прямо показать
    alert('Функция в разработке');
}
</script>
</body></html>