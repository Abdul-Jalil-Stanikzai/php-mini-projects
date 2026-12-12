<?php
require __DIR__ . '/bootstrap.php';
if (currentUser() !== null) {
    redirect('dashboard.php');
}

$email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = input($_POST, 'email');
    $password = $_POST['password'] ?? '';
    if (strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL)
        && is_string($password) && strlen($password) <= 72 && !str_contains($password, "\0")) {
        $statement = connectDatabase()->prepare('SELECT id, name, role, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            resetPortalSession();
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']];
            $_SESSION['last_activity'] = time();
            redirect('dashboard.php');
        }
    }
    http_response_code(422);
    $errors[] = 'Enter the correct email and password.';
}

$expired = $_SESSION['expired'] ?? false;
unset($_SESSION['expired']);
$title = 'Log in to the Student Portal';
require __DIR__ . '/views/header.php';
?>
<?php if ($expired): ?><p class="notice error" role="alert">Your session expired. Log in again.</p><?php endif; ?>
<?php if (input($_GET, 'registered') === '1'): ?><p class="notice" role="status">Account created. You can log in now.</p><?php endif; ?>
<?php require __DIR__ . '/views/errors.php'; ?>
<form method="post" action="login.php" class="card">
    <?= csrfField() ?>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" maxlength="150" required></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button>Log in</button>
</form>
<?php require __DIR__ . '/views/footer.php'; ?>
