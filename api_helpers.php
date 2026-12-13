<?php
function getData(string $file): array {
    $path = __DIR__ . '/data/' . $file;
    return file_exists($path) ? json_decode(file_get_contents($path), true) : [];
}

function saveData(string $file, array $data): void {
    file_put_contents(
        __DIR__ . '/data/' . $file,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

// Текущий пользователь (для прототипа — всегда ID=1)
function currentUser(): array {
    $users = getData('users.json');
    return $users[1] ?? [
        'id' => 1,
        'name' => 'Гость',
        'avatar' => '',
        'phone' => '',
        'balance' => 0,
        'total_earned' => 0,
        'total_spent' => 0,
        'email' => '',
        'telegram' => '',
        'birthdate' => '',
        'about' => ''
    ];
}