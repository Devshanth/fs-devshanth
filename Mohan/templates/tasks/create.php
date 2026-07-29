<?php /** @var array $old */ $old = $old ?? []; ?>
<div class="page-header">
    <h1>New Task</h1>
</div>

<form class="form-card" method="post" action="<?= e(base_url('tasks/store')) ?>">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="255" required
               value="<?= e($old['title'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($old['description'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <?php $selectedPriority = $old['priority'] ?? 'medium'; ?>
            <option value="low" <?= $selectedPriority === 'low' ? 'selected' : '' ?>>Low</option>
            <option value="medium" <?= $selectedPriority === 'medium' ? 'selected' : '' ?>>Medium</option>
            <option value="high" <?= $selectedPriority === 'high' ? 'selected' : '' ?>>High</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Task</button>
        <a class="btn" href="<?= e(base_url('/')) ?>">Cancel</a>
    </div>
</form>
