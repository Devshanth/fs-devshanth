<?php /** @var array $old */ $old = $old ?? []; ?>
<div class="page-header">
    <h1>Create Account</h1>
</div>

<form class="form-card" method="post" action="<?= e(base_url('register')) ?>">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="<?= e($old['username'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="6">
    </div>

    <div class="form-group">
        <label for="password_confirm">Confirm Password</label>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="6">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create Account</button>
    </div>

    <p class="form-footer-link">Already have an account? <a href="<?= e(base_url('login')) ?>">Log in</a></p>
</form>
