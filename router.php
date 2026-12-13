<?php
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// 1. API
if (str_starts_with($path, '/api')) {
    require __DIR__ . '/api.php';
    exit;
}

// 2. Статика (css, js, img)
if ($path !== '/' && file_exists(__DIR__ . $path) && !str_ends_with($path, '.php')) {
    return false;
}

// 3. Корень — главная
if ($path === '/' || $path === '/index.html') {
    require __DIR__ . '/index.php';
    exit;
}

// 4. PHP-страницы
if (str_ends_with($path, '.php') && file_exists(__DIR__ . $path)) {
    require __DIR__ . $path;
    exit;
}

// 5. Редирект .html -> .php (на случай старых ссылок)
if (str_ends_with($path, '.html')) {
    $php = str_replace('.html', '.php', $path);
    if (file_exists(__DIR__ . $php)) {
        header("Location: $php", true, 301);
        exit;
    }
}

// 6. Фолбэк
require __DIR__ . '/index.php';