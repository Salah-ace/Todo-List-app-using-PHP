<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>To-Do List — PHP CRUD</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>📝 To-Do List</h1>
    <p class="subtitle">A simple PHP app project .</p>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->
    <div class="card">
        <h2><?= $editingTask ? '✏️ Edit Task' : '➕ Add a New Task' ?></h2>
        <form method="POST" action="index.php">
            <?php if ($editingTask): ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= htmlspecialchars($editingTask['id']) ?>">
            <?php else: ?>
                <input type="hidden" name="action" value="add">
            <?php endif; ?>

            <label for="title">Title</label>
            <input type="text" id="title" name="title" placeholder="e.g. Buy groceries"
                   value="<?= htmlspecialchars($editingTask['title'] ?? '') ?>" required>

            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" placeholder="Any extra details..."><?= htmlspecialchars($editingTask['description'] ?? '') ?></textarea>

            <button type="submit" class="btn btn-primary">
                <?= $editingTask ? 'Save Changes' : 'Add Task' ?>
            </button>
            <?php if ($editingTask): ?>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- TASK LIST -->
    <div class="card">
        <h2>Your Tasks <span class="badge"><?= $totalCount ?></span></h2>

        <?php if ($totalCount > 0): ?>
            <p class="progress"><?= $doneCount ?> of <?= $totalCount ?> completed</p>
        <?php endif; ?>

        <?php if (empty($tasks)): ?>
            <div class="empty-state">No tasks yet. Add your first task above! 🎉</div>
        <?php else: ?>
            <?php foreach ($tasks as $task): ?>
                <div class="task">
                    <div class="task-main">
                        <form method="POST" action="index.php" class="checkbox-form">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                            <input type="checkbox" onchange="this.form.submit()" <?= $task['done'] ? 'checked' : '' ?>
                                   title="Mark as <?= $task['done'] ? 'not done' : 'done' ?>">
                        </form>
                        <div class="task-info">
                            <div class="task-title <?= $task['done'] ? 'done' : '' ?>">
                                <?= htmlspecialchars($task['title']) ?>
                            </div>
                            <?php if (!empty($task['description'])): ?>
                                <div class="task-desc"><?= htmlspecialchars($task['description']) ?></div>
                            <?php endif; ?>
                            <div class="task-meta">Created <?= htmlspecialchars($task['created_at']) ?></div>
                        </div>
                    </div>
                    <div class="task-actions">
                        <a href="index.php?edit=<?= urlencode($task['id']) ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="index.php" onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($task['id']) ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
