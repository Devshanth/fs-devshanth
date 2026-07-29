<?php
/** @var \App\Entity\Task[] $tasks */
use App\Entity\Task;
?>
<div class="page-header">
    <h1>Tasks</h1>
    <a class="btn btn-primary" href="<?= e(base_url('tasks/create')) ?>">+ New Task</a>
</div>

<?php if (empty($tasks)): ?>
    <p class="empty-state">No tasks yet. Start by adding your first task.</p>
<?php else: ?>
    <table class="task-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?= e($task->title) ?></td>
                    <td><?= e($task->description) ?></td>
                    <td>
                        <span class="badge badge-status-<?= e($task->status) ?>">
                            <?= e(Task::statusLabel($task->status)) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-priority-<?= e($task->priority) ?>">
                            <?= e(Task::priorityLabel($task->priority)) ?>
                        </span>
                    </td>
                    <td><?= e($task->createdAt) ?></td>
                    <td class="task-actions">
                        <a class="btn btn-sm" href="<?= e(base_url('tasks/status?id=' . $task->id)) ?>">Toggle Status</a>
                        <a class="btn btn-sm" href="<?= e(base_url('tasks/edit?id=' . $task->id)) ?>">Edit</a>
                        <a class="btn btn-sm btn-danger" href="<?= e(base_url('tasks/delete?id=' . $task->id)) ?>"
                           onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
