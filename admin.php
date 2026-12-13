<?php
// admin.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/api_helpers.php';

$products = getData('catalog.json'); // <-- читаем каталог
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель — Карточки товаров</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:1000; justify-content:center; align-items:center; }
        .modal-overlay.active { display:flex; }
        .modal-box { background:#fff; border-radius:12px; padding:30px; max-width:560px; width:90%; max-height:90vh; overflow-y:auto; box-shadow:0 10px 40px rgba(0,0,0,.2); }
        .modal-box h2 { margin-bottom:20px; color:#1d3557; font-size:22px; }
        .modal-box label { display:block; font-size:14px; color:#555; margin-bottom:6px; }
        .modal-box input, .modal-box select { width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:15px; margin-bottom:16px; box-sizing:border-box; }
        .modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:10px; }
        .modal-actions button { padding:10px 20px; border:none; border-radius:6px; cursor:pointer; font-weight:600; }
        .btn-cancel { background:#eee; color:#333; }
        .btn-save   { background:#ff6b00; color:#fff; }
        .btn-cancel:hover { background:#ddd; }
        .btn-save:hover   { background:#e65c00; }
        .admin-list-item .item-meta { font-size:13px; color:#888; margin-left:10px; }
    </style>
</head>
<body class="admin-page">
<?php require __DIR__ . '/partials/sidebar.php'; ?>

<main class="main-content">
    <div class="admin-header">
        <h1 class="admin-page-title">Карточки товаров</h1>
        <button class="btn-create" onclick="openModal('create')">Создать новую карточку</button>
    </div>

    <p style="color:#999;font-size:13px;margin-bottom:10px;">
        Загружено товаров: <strong><?= count($products) ?></strong>
    </p>

    <div class="admin-list-container" id="admin-products-list">
        <?php if (empty($products)): ?>
            <p style="text-align:center;color:#666;padding:20px;">Пока нет товаров</p>
        <?php else: foreach ($products as $p): ?>
            <div class="admin-list-item" id="product-<?= $p['id'] ?>">
                <span class="item-name">
                    <?= htmlspecialchars($p['title']) ?>
                    <span class="item-meta">— <?= $p['price'] ?> ₽ · <?= htmlspecialchars($p['category']) ?></span>
                </span>
                <div class="item-actions">
                    <button class="action-btn"
                        onclick='openModal("edit", <?= $p['id'] ?>, <?= json_encode($p, JSON_UNESCAPED_UNICODE) ?>)'>
                        Редактировать
                    </button>
                    <button class="action-btn" onclick="deleteProduct(<?= $p['id'] ?>)">Удалить</button>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</main>

<!-- Модальное окно -->
<div class="modal-overlay" id="product-modal">
    <div class="modal-box">
        <h2 id="modal-title">Новая карточка</h2>
        <input type="hidden" id="modal-mode" value="create">
        <input type="hidden" id="modal-id" value="">

        <label for="modal-title-input">Название</label>
        <input type="text" id="modal-title-input" placeholder="Например: Панама">

        <label for="modal-price">Цена (в бонусах)</label>
        <input type="number" id="modal-price" placeholder="50" min="0">

        <label for="modal-category">Категория</label>
        <select id="modal-category">
            <option value="Впечатления и события">Впечатления и события</option>
            <option value="Гаджеты и тех-мерч">Гаджеты и тех-мерч</option>
            <option value="Круги">Круги</option>
            <option value="Мастер-классы и спорт">Мастер-классы и спорт</option>
            <option value="Одежда и текстиль">Одежда и текстиль</option>
            <option value="Полезные мелочи">Полезные мелочи</option>
            <option value="Посуда">Посуда</option>
        </select>

        <label for="modal-image">Ссылка на картинку</label>
        <input type="text" id="modal-image" placeholder="https://...">

        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Отмена</button>
            <button class="btn-save" onclick="saveProduct()">Сохранить</button>
        </div>
    </div>
</div>

<script>
function openModal(mode, id, data) {
    document.getElementById('modal-mode').value = mode;
    document.getElementById('modal-id').value = id || '';
    document.getElementById('modal-title').textContent = mode === 'create' ? 'Новая карточка' : 'Редактирование';

    if (mode === 'edit' && data) {
        document.getElementById('modal-title-input').value = data.title || '';
        document.getElementById('modal-price').value = data.price ?? '';
        document.getElementById('modal-category').value = data.category || 'Впечатления и события';
        document.getElementById('modal-image').value = data.image || '';
    } else {
        document.getElementById('modal-title-input').value = '';
        document.getElementById('modal-price').value = '';
        document.getElementById('modal-category').value = 'Впечатления и события';
        document.getElementById('modal-image').value = '';
    }

    document.getElementById('product-modal').classList.add('active');
}

function closeModal() {
    document.getElementById('product-modal').classList.remove('active');
}

async function saveProduct() {
    const mode     = document.getElementById('modal-mode').value;
    const id       = document.getElementById('modal-id').value;
    const title    = document.getElementById('modal-title-input').value.trim();
    const price    = parseFloat(document.getElementById('modal-price').value) || 0;
    const category = document.getElementById('modal-category').value;
    const image    = document.getElementById('modal-image').value.trim();

    if (!title) return alert('Введите название');

    const payload = { title, price, category, image };
    const url = mode === 'create'
        ? '/api/products/create'
        : `/api/products/${id}/update`;

    const res = await fetch(url, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
    });
    const data = await res.json();

    if (data.success) location.reload();
    else alert('Ошибка: ' + (data.error || 'неизвестно'));
}

async function deleteProduct(id) {
    if (!confirm('Удалить этот товар?')) return;
    const res = await fetch(`/api/products/${id}/delete`, { method: 'POST' });
    const data = await res.json();
    if (data.success) document.getElementById(`product-${id}`)?.remove();
    else alert('Ошибка: ' + (data.error || 'неизвестно'));
}

document.getElementById('product-modal').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
});
</script>
</body>
</html>