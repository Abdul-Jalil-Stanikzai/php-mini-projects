<?php
require __DIR__ . '/config/database.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fields = ['name' => '', 'email' => '', 'phone' => '', 'department' => ''];
$errors = [];
$studentId = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $key => $value) {
        $fields[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    }
    if ($fields['name'] === '' || strlen($fields['name']) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($fields['email']) > 150 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($fields['phone'] !== '' && !preg_match('/^(?=.*\d)\+?[0-9 ()-]{3,29}$/D', $fields['phone'])) {
        $errors[] = 'Enter a valid phone number or leave it blank.';
    }
    if ($fields['department'] === '' || strlen($fields['department']) > 100) {
        $errors[] = 'Enter a department up to 100 characters.';
    }
    if ($errors === []) {
        try {
            $database = connectDatabase();
            $statement = $database->prepare('INSERT INTO students (name, email, phone, department) VALUES (?, ?, ?, ?)');
            $statement->execute([$fields['name'], $fields['email'], $fields['phone'] ?: null, $fields['department']]);
            $studentId = $database->lastInsertId();
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'A student with this email already exists.';
            } else {
                http_response_code(500);
                $errors[] = 'The registration database is unavailable. Please try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="narrow">
    <h1>Student Registration System</h1>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php if ($studentId !== null): ?>
        <div class="notice" role="status">
            <p>Student registered. Student ID <strong><?= e($studentId) ?></strong>.</p>
            <a href="index.php">Register another student</a>
        </div>
    <?php else: ?>
        <form method="post" class="card">
            <label>Name<input name="name" value="<?= e($fields['name']) ?>" maxlength="100" required></label>
            <label>Email<input type="email" name="email" value="<?= e($fields['email']) ?>" maxlength="150" required></label>
            <label>Phone (optional)<input type="tel" name="phone" value="<?= e($fields['phone']) ?>" maxlength="30"></label>
            <label>Department<input name="department" value="<?= e($fields['department']) ?>" maxlength="100" required></label>
            <button>Register student</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
