<?php
// challenge-details.php
require_once __DIR__ . '/api_helpers.php';

$id = (int)($_GET['id'] ?? 1);
$challenges = getData('challenges.json');

$ch = null;
foreach ($challenges as $c) {
    if ($c['id'] === $id) { $ch = $c; break; }
}

if (!$ch) {
    http_response_code(404);
    echo "Челлендж не найден";
    exit;
}

$d = $ch['details'] ?? [
    'prize_fund' => '—',
    'bonus' => '—',
    'official_reward' => '—',
    'team_progress' => [],
    'tasks' => []
];

// Проверка: если пользователь нажал "Выполнить" — начисляем бонус
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'])) {
    $taskId = (int)$_POST['task_id'];
    foreach ($d['tasks'] as $t) {
        if ($t['id'] === $taskId) {
            // Начисляем бонус пользователю
            $users = getData('users.json');
            $users[1]['balance'] += $t['reward'];
            $users[1]['total_earned'] += $t['reward'];
            saveData('users.json', $users);
            $message = "Бонус +{$t['reward']} начислен за задание «{$t['title']}»!";
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($ch['title']) ?> — Детали челленджа</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        /* Дополнительные стили для страницы деталей */
        .challenge-details-wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }
        .challenge-details-header {
            margin-bottom: 25px;
        }
        .challenge-details-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #1d3557;
        }
        .challenge-details-header .desc {
            color: #555;
            font-size: 16px;
        }
        .rewards-section {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .rewards-section h2 {
            font-size: 22px;
            color: #e63946;
            margin-bottom: 20px;
        }
        .rewards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .reward-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #ff6b00;
        }
        .reward-item .label {
            font-size: 13px;
            color: #666;
            margin-bottom: 8px;
        }
        .reward-item .value {
            font-size: 18px;
            font-weight: bold;
            color: #1d3557;
        }
        .progress-section {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .progress-section h2 {
            font-size: 22px;
            color: #e63946;
            margin-bottom: 20px;
        }
        .team-progress-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        .team-progress-row .team-name {
            min-width: 150px;
            font-weight: 600;
        }
        .team-progress-row .bar-wrapper {
            flex: 1;
            background: #eee;
            height: 14px;
            border-radius: 7px;
            overflow: hidden;
        }
        .team-progress-row .bar-fill {
            background: #ff6b00;
            height: 100%;
            border-radius: 7px;
            transition: 0.3s;
        }
        .team-progress-row .bar-label {
            min-width: 60px;
            text-align: right;
            color: #666;
            font-size: 14px;
        }
        .tasks-section {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .tasks-section h2 {
            font-size: 22px;
            color: #e63946;
            margin-bottom: 20px;
        }
        .tasks-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .task-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .task-item .task-title {
            font-weight: bold;
            font-size: 16px;
            color: #1d3557;
        }
        .task-item .task-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.4;
        }
        .task-item .task-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }
        .task-item .task-reward {
            color: #ff6b00;
            font-weight: bold;
        }
        .task-item .btn-do {
            padding: 8px 16px;
            background: #ff6b00;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }
        .task-item .btn-do:hover {
            background: #e65c00;
        }
        .flash-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        @media (max-width: 768px) {
            .rewards-grid { grid-template-columns: 1fr; }
            .tasks-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php require __DIR__ . '/partials/sidebar.php'; ?>

<main class="main-content">
    <div class="challenge-details-wrapper">

        <?php if ($message): ?>
            <div class="flash-message">✅ <?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Заголовок -->
        <div class="challenge-details-header">
            <h1><?= htmlspecialchars($ch['title']) ?></h1>
            <p class="desc"><?= htmlspecialchars($ch['desc']) ?></p>

            <!-- Теги -->
            <div class="tags-row" style="margin-top: 15px;">
                <?php foreach ($ch['tags'] as $tag): 
                    $cls = (str_contains($tag, 'Личный') || str_contains($tag, 'Командный')) 
                        ? 'tag-blue' : 'tag-orange';
                ?>
                    <span class="tag <?= $cls ?>"><?= htmlspecialchars($tag) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Награды -->
        <div class="rewards-section">
            <h2>🏆 Награды</h2>
            <div class="rewards-grid">
                <div class="reward-item">
                    <div class="label">Призовой фонд</div>
                    <div class="value"><?= htmlspecialchars($d['prize_fund']) ?></div>
                </div>
                <div class="reward-item">
                    <div class="label">Бонусы за выполнение</div>
                    <div class="value"><?= htmlspecialchars($d['bonus']) ?></div>
                </div>
                <div class="reward-item">
                    <div class="label">Официальная награда</div>
                    <div class="value"><?= htmlspecialchars($d['official_reward']) ?></div>
                </div>
            </div>
        </div>

        <!-- Ваш прогресс -->
        <div class="progress-section">
            <h2>📊 Ваш прогресс</h2>
            <?php if (empty($d['team_progress'])): ?>
                <p style="color:#666;">Прогресс пока не начат</p>
            <?php else: foreach ($d['team_progress'] as $tp): 
                $pct = $tp['total'] > 0 ? ($tp['current'] / $tp['total']) * 100 : 0;
            ?>
                <div class="team-progress-row">
                    <div class="team-name"><?= htmlspecialchars($tp['team']) ?></div>
                    <div class="bar-wrapper">
                        <div class="bar-fill" style="width: <?= $pct ?>%"></div>
                    </div>
                    <div class="bar-label"><?= $tp['current'] ?>/<?= $tp['total'] ?></div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- Задания для выполнения -->
        <div class="tasks-section">
            <h2>📝 Задания для выполнения</h2>
            <p style="color:#666;margin-bottom:20px;">Выполняйте любые из этих заданий, чтобы продвинуться в челлендже</p>

            <?php if (empty($d['tasks'])): ?>
                <p style="color:#999;">Заданий пока нет</p>
            <?php else: ?>
                <div class="tasks-grid">
                    <?php foreach ($d['tasks'] as $task): ?>
                        <div class="task-item">
                            <div>
                                <div class="task-title"><?= htmlspecialchars($task['title']) ?></div>
                                <div class="task-desc"><?= htmlspecialchars($task['desc']) ?></div>
                            </div>
                            <div class="task-footer">
                                <span class="task-reward">+<?= number_format($task['reward'], 1) ?> бонусов</span>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                                    <button type="submit" class="btn-do">Выполнить</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>
</body>
</html>