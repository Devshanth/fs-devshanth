<?php /** @var array $old */ $old = $old ?? []; ?>
<div class="page-header">
    <h1>Login</h1>
</div>

<form class="form-card" method="post" action="<?= e(base_url('login')) ?>">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="username">Username or Email</label>
        <input type="text" id="username" name="username" required value="<?= e($old['username'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Log In</button>
    </div>

    <p class="form-footer-link">Don't have an account? <a href="<?= e(base_url('register')) ?>">Create one</a></p>
</form>
