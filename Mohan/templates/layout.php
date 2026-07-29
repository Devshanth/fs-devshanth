<?php
/**
 * Main layout template (replacement for Thymeleaf layout). Receives $content generated via
 * ob_start() inside the render() function in src/Core/helpers.php.
 */
use App\Core\Auth;
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Task Tracker') ?></title>
    <link rel="stylesheet" href="<?= e(base_url('css/style.css')) ?>">
</head>
<body>
    <?php require TEMPLATES_PATH . '/partials/navbar.php'; ?>

    <main class="container">
        <?php require TEMPLATES_PATH . '/partials/alert.php'; ?>
        <?= $content ?>
    </main>

    <footer class="footer">
        <p>Task Tracker &copy; <?= date('Y') ?> &mdash; Simplified PHP Edition</p>
    </footer>

    <script src="<?= e(base_url('js/app.js')) ?>"></script>
</body>
</html>
