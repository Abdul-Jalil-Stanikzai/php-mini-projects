<?php
require __DIR__ . '/bootstrap.php';
if (currentUser() !== null) {
    redirect('dashboard.php');
}

$name = $email = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = input($_POST, 'name');
    $email = input($_POST, 'email');
    $password = $_POST['password'] ?? '';
    if ($name === '' || strlen($name) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $errors[] = 'Use a password between 8 and 72 bytes.';
    }
    if ($errors === []) {
        try {
            $statement = connectDatabase()->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            redirect('login.php?registered=1');
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }
            $errors[] = 'An account with this email already exists.';
        }
    }
    http_response_code(422);
}

$title = 'Register';
require __DIR__ . '/views/header.php';
require __DIR__ . '/views/errors.php';
?>
<form method="post" class="card">
    <?= csrfField() ?>
    <label>Name<input name="name" value="<?= e($name) ?>" autocomplete="name" maxlength="100" required></label>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" maxlength="150" required></label>
    <label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required></label>
    <button>Create account</button>
</form>
<?php require __DIR__ . '/views/footer.php'; ?>
