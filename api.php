<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

require_once __DIR__ . '/api_helpers.php';

$method = $_SERVER['REQUEST_METHOD'];
$path   = str_replace('/api', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// --- Корзина: добавление ---
if ($method === 'POST' && $path === '/cart/add') {
    $in  = json_decode(file_get_contents('php://input'), true);
    $id  = (int)($in['id'] ?? 0);
    $catalog = getData('catalog.json');
    $product = null;
    foreach ($catalog as $p) if ($p['id'] === $id) { $product = $p; break; }
    if (!$product) { echo json_encode(['error' => 'Товар не найден']); exit; }

    $cart = getData('cart.json');
    $found = false;
    foreach ($cart['items'] as &$item) {
        if ($item['id'] === $id) { $item['quantity']++; $found = true; break; }
    }
    unset($item);
    if (!$found) {
        $cart['items'][] = [
            'id' => $product['id'], 'title' => $product['title'],
            'image' => $product['image'], 'size' => 'Стандарт',
            'color' => 'Стандарт', 'quantity' => 1, 'price' => $product['price']
        ];
    }
    saveData('cart.json', $cart);
    echo json_encode(['success' => true]); exit;
}

// --- Корзина: обновить кол-во ---
if ($method === 'POST' && $path === '/cart/update') {
    $in = json_decode(file_get_contents('php://input'), true);
    $id = (int)($in['id'] ?? 0);
    $qty = (int)($in['quantity'] ?? 1);
    $cart = getData('cart.json');
    foreach ($cart['items'] as $k => &$item) {
        if ($item['id'] === $id) {
            if ($qty <= 0) unset($cart['items'][$k]); else $item['quantity'] = $qty;
            break;
        }
    }
    unset($item);
    $cart['items'] = array_values($cart['items']);
    saveData('cart.json', $cart);
    echo json_encode(['success' => true]); exit;
}

// --- Корзина: удалить ---
if ($method === 'POST' && $path === '/cart/delete') {
    $in = json_decode(file_get_contents('php://input'), true);
    $id = (int)($in['id'] ?? 0);
    $cart = getData('cart.json');
    $cart['items'] = array_values(array_filter($cart['items'], fn($i) => $i['id'] !== $id));
    saveData('cart.json', $cart);
    echo json_encode(['success' => true]); exit;
}

// --- Колесо: вращение ---
if ($method === 'POST' && $path === '/wheel/spin') {
    $in   = json_decode(file_get_contents('php://input'), true);
    $bet  = (int)($in['bet'] ?? 100);
    $wheel = getData('wheel.json');
    $uid  = 1;
    $balance = $wheel['balances'][$uid] ?? 1000;
    if ($balance < $bet) { echo json_encode(['error' => 'Недостаточно средств']); exit; }
    $mults = [0, 0.5, 1, 2, 5];
    $m = $mults[array_rand($mults)];
    $win = (int)($bet * $m);
    $wheel['balances'][$uid] = $balance - $bet + $win;
    $wheel['history'][] = ['user_id'=>$uid,'bet'=>$bet,'win'=>$win,'multiplier'=>$m,'date'=>date('Y-m-d H:i:s')];
    saveData('wheel.json', $wheel);
    echo json_encode(['win'=>$win,'multiplier'=>$m,'new_balance'=>$wheel['balances'][$uid]]); exit;
}

// --- Админка: удалить товар ---
if ($method === 'POST' && preg_match('#^/products/(\d+)/delete$#', $path, $m)) {
    $id = (int)$m[1];
    $products = getData('products.json');
    $filtered = array_values(array_filter($products, fn($p) => $p['id'] !== $id));
    saveData('products.json', $filtered);
    echo json_encode(['success' => true]); exit;
}

// --- Форма обратной связи ---
if ($method === 'POST' && $path === '/feedback') {
    $in = json_decode(file_get_contents('php://input'), true);
    $msgs = getData('feedback.json');
    $msgs[] = [
        'name' => $in['name'] ?? '',
        'email' => $in['email'] ?? '',
        'message' => $in['message'] ?? '',
        'date' => date('Y-m-d H:i:s')
    ];
    saveData('feedback.json', $msgs);
    echo json_encode(['success' => true]); exit;
}

// --- Админка: создать товар ---
if ($method === 'POST' && $path === '/products/create') {
    $in = json_decode(file_get_contents('php://input'), true);
    $title = trim($in['title'] ?? '');
    if ($title === '') { echo json_encode(['error' => 'Название не указано']); exit; }

    $catalog = getData('catalog.json');
    $newId = 1;
    foreach ($catalog as $p) if ($p['id'] >= $newId) $newId = $p['id'] + 1;

    $catalog[] = [
        'id'       => $newId,
        'title'    => $title,
        'image'    => $in['image'] ?? '',
        'price'    => (float)($in['price'] ?? 0),
        'category' => $in['category'] ?? 'Полезные мелочи',
    ];
    saveData('catalog.json', $catalog);
    echo json_encode(['success' => true, 'id' => $newId]);
    exit;
}

// --- Админка: обновить товар ---
if ($method === 'POST' && preg_match('#^/products/(\d+)/update$#', $path, $m)) {
    $id = (int)$m[1];
    $in = json_decode(file_get_contents('php://input'), true);
    $title = trim($in['title'] ?? '');
    if ($title === '') { echo json_encode(['error' => 'Название не указано']); exit; }

    $catalog = getData('catalog.json');
    $found = false;
    foreach ($catalog as &$p) {
        if ($p['id'] === $id) {
            $p['title']    = $title;
            $p['price']    = (float)($in['price'] ?? $p['price']);
            $p['category'] = $in['category'] ?? $p['category'];
            $p['image']    = $in['image'] ?? $p['image'];
            $found = true;
            break;
        }
    }
    unset($p);
    if (!$found) { echo json_encode(['error' => 'Товар не найден']); exit; }
    saveData('catalog.json', $catalog);
    echo json_encode(['success' => true]);
    exit;
}

// --- Админка: удалить товар ---
if ($method === 'POST' && preg_match('#^/products/(\d+)/delete$#', $path, $m)) {
    $id = (int)$m[1];
    $catalog = getData('catalog.json');
    $filtered = array_values(array_filter($catalog, fn($p) => $p['id'] !== $id));
    saveData('catalog.json', $filtered);
    echo json_encode(['success' => true]);
    exit;
}

// --- Смена аватарки ---
if ($method === 'POST' && $path === '/profile/avatar') {
    $in = json_decode(file_get_contents('php://input'), true);
    $avatar = trim($in['avatar'] ?? '');
    if ($avatar === '') { echo json_encode(['error' => 'URL не указан']); exit; }

    $users = getData('users.json');
    $users[1]['avatar'] = $avatar;
    saveData('users.json', $users);

    echo json_encode(['success' => true, 'avatar' => $avatar]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not Found']);