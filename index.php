<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/classes/Task.php';
require_once __DIR__ . '/classes/TaskRepository.php';

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$repo = new TaskRepository(__DIR__ . '/tasks.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title    = trim($_POST['title'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '') ?: null;
        if (!empty($title)) $repo->add($title, $deadline);
    }

    if ($action === 'complete') $repo->complete((int) ($_POST['id'] ?? 0));
    if ($action === 'delete')   $repo->delete((int) ($_POST['id'] ?? 0));

    header('Location: index.php');
    exit;
}

$tasks = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
</head>
<body>
<header>
    <p>Привіт, <?= $_SESSION['user_name'] ?>! <a href="logout.php">Вийти</a></p>
</header>

<div class="stats">
    Всього: <?= count($tasks) ?> |
    Виконано: <?= $repo->countCompleted() ?> |
    Прострочено: <?= $repo->countOverdue() ?>
</div>

<h1>Список завдань</h1>
<ul>
    <?php foreach ($tasks as $task): ?>
        <li>
            <?= htmlspecialchars($task->getTitle()) ?> —
            <?= $task->getStatusLabel() ?>
            <form method="POST" style="display:inline">
                <input type="hidden" name="id" value="<?= $task->getId() ?>">
                <button type="submit" name="action" value="complete">✓</button>
                <button type="submit" name="action" value="delete">✕</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>

<h2>Нове завдання</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Назва">
    <input type="date" name="deadline">
    <button type="submit" name="action" value="add">Додати</button>
</form>
</body>
</html>
