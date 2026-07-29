<?php
/**
 * General helper functions used across all layers (Controllers/Templates).
 */

declare(strict_types=1);

use App\Core\Auth;

/**
 * Computes the app's base path automatically (e.g. /Mohan/public) so the
 * system works whether it lives at the site root or inside a subfolder.
 */
function app_base_path(): string
{
    static $base = null;

    if ($base === null) {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim($scriptDir, '/');
    }

    return $base;
}

/**
 * Builds a full URL relative to the app root. Prefers config/app.php's
 * base_url when it is explicitly set.
 */
function base_url(string $path = ''): string
{
    static $configuredBase = null;

    if ($configuredBase === null) {
        $config = require CONFIG_PATH . '/app.php';
        $configuredBase = trim($config['base_url'] ?? '');
    }

    $base = $configuredBase !== '' ? rtrim($configuredBase, '/') : app_base_path();

    return $base . '/' . ltrim($path, '/');
}

/**
 * htmlspecialchars shorthand to prevent XSS in all template output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirects the request to another path within the app and stops execution.
 */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Renders a template inside the main layout.php (replacement for Thymeleaf).
 */
function render(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);

    $templateFile = TEMPLATES_PATH . '/' . $template . '.php';
    if (!file_exists($templateFile)) {
        throw new RuntimeException("Template not found: {$template}");
    }

    ob_start();
    require $templateFile;
    $content = ob_get_clean();

    require TEMPLATES_PATH . '/layout.php';
}

/**
 * Stores a flash message that is shown once on the next page (after a redirect).
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieves the flash message and removes it from the session.
 */
function flash_get(): ?array
{
    if (empty($_SESSION['_flash'])) {
        return null;
    }

    $flash = $_SESSION['_flash'];
    unset($_SESSION['_flash']);

    return $flash;
}

/**
 * Prints a hidden input field carrying a CSRF token, ready for forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="' . e(Auth::csrfFieldName()) . '" value="' . e(Auth::csrfToken()) . '">';
}

/**
 * Logs errors to storage/logs/app.log instead of showing them to the user directly.
 */
function log_error(Throwable $e): void
{
    $logDir = BASE_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }

    $line = sprintf(
        "[%s] %s: %s in %s:%d%s",
        date('Y-m-d H:i:s'),
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        PHP_EOL
    );

    file_put_contents($logDir . '/app.log', $line, FILE_APPEND | LOCK_EX);
}
