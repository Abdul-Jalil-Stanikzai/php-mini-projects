<?php
const INACTIVITY_LIMIT = 30 * 60;

function startPortalSession(): void
{
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) INACTIVITY_LIMIT);
    session_name('Lecture12Portal');
    session_set_cookie_params([
        'path' => rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if (!session_start()) {
        throw new RuntimeException('Could not start the portal session.');
    }

    $now = time();
    if (currentUser() !== null) {
        if ($now - ($_SESSION['last_activity'] ?? 0) >= INACTIVITY_LIMIT) {
            resetPortalSession();
            $_SESSION['expired'] = true;
        } else {
            $_SESSION['last_activity'] = $now;
        }
    }
}

function resetPortalSession(): void
{
    $_SESSION = [];
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Could not renew the portal session.');
    }
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void
{
    if (currentUser() === null) {
        redirect('login.php');
    }
}

function isAdmin(): bool
{
    return (currentUser()['role'] ?? '') === 'admin';
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        stop(403, 'Only an administrator can change student records.');
    }
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function verifyCsrf(): void
{
    $token = $_SESSION['csrf'] ?? '';
    if ($token === '' || !hash_equals($token, input($_POST, 'csrf'))) {
        stop(403, 'The form expired. Open the form again and resubmit.');
    }
}
