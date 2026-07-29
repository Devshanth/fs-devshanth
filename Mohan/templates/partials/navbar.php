<?php use App\Core\Auth; ?>
<nav class="navbar">
    <a class="navbar-brand" href="<?= e(base_url('/')) ?>">📋 Task Tracker</a>
    <ul class="navbar-links">
        <?php if (Auth::check()): ?>
            <li><a href="<?= e(base_url('/')) ?>">Tasks</a></li>
            <li><a href="<?= e(base_url('tasks/create')) ?>">+ New Task</a></li>
            <li class="navbar-user">Hi, <?= e(Auth::username()) ?></li>
            <li><a href="<?= e(base_url('logout')) ?>">Logout</a></li>
        <?php else: ?>
            <li><a href="<?= e(base_url('login')) ?>">Login</a></li>
            <li><a href="<?= e(base_url('register')) ?>">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>
