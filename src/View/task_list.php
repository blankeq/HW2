<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список задач</title>
    <style>
        .completed { text-decoration: line-through; color: #888; }
        .task { margin: 10px 0; padding: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>Список задач</h1>
    
    <a href="?route=task/add">➕ Добавить задачу</a>
    
    <div id="tasks">
        <?php foreach ($tasks as $task): ?>
            <div class="task <?= $task->isCompleted() ? 'completed' : '' ?>">
                <strong><?= htmlspecialchars($task->getTitle()) ?></strong>
                
                <form method="post" style="display: inline;" action="index.php">
                    <input type="hidden" name="route" value="task/toggle">
                    <input type="hidden" name="id" value="<?= $task->getId() ?>">
                    <button type="submit">
                        <?= $task->isCompleted() ? '❌ Отменить' : '✅ Выполнить' ?>
                    </button>
                </form>
                
                <form method="post" style="display: inline;" action="index.php">
                    <input type="hidden" name="route" value="task/delete">
                    <input type="hidden" name="id" value="<?= $task->getId() ?>">
                    <button type="submit" onclick="return confirm('Удалить задачу?')">🗑️ Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($tasks)): ?>
            <p>Список пуст.</p>
        <?php endif; ?>
    </div>
</body>
</html>