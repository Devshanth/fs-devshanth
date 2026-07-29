<?php
/** @var \App\Entity\Task $task */
?>
<div class="page-header">
    <h1>Edit Task</h1>
</div>

<form class="form-card" method="post" action="<?= e(base_url('tasks/update')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $task->id ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="255" required value="<?= e($task->title) ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($task->description) ?></textarea>
    </div>

    <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <option value="low" <?= $task->priority === 'low' ? 'selected' : '' ?>>Low</option>
            <option value="medium" <?= $task->priority === 'medium' ? 'selected' : '' ?>>Medium</option>
            <option value="high" <?= $task->priority === 'high' ? 'selected' : '' ?>>High</option>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="todo" <?= $task->status === 'todo' ? 'selected' : '' ?>>To Do</option>
            <option value="in_progress" <?= $task->status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="done" <?= $task->status === 'done' ? 'selected' : '' ?>>Done</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a class="btn" href="<?= e(base_url('/')) ?>">Cancel</a>
    </div>
</form>
