<?php
require __DIR__ . '/functions.php';
date_default_timezone_set('Asia/Kabul');

$student = ['id' => '', 'name' => '', 'subject' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($student as $field => $value) {
        $student[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    if (!preg_match('/^[a-zA-Z0-9-]{1,30}$/D', $student['id'])) {
        $errors[] = 'Enter a student ID of up to 30 letters, numbers or hyphens.';
    }
    if ($student['name'] === '' || strlen($student['name']) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if ($student['subject'] === '' || strlen($student['subject']) > 100) {
        $errors[] = 'Enter a subject up to 100 characters.';
    }
    $file = $_FILES['assignment'] ?? null;
    $uploadError = validateUpload(is_array($file) ? $file : null);
    if ($uploadError !== null) {
        $errors[] = $uploadError;
    }
    if ($errors === []) {
        if (saveUpload($file, $student)) {
            header('Location: submissions.php?saved=1', true, 303);
            exit;
        }
        $errors[] = 'The assignment could not be saved. Please try again.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Assignment Submission</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="narrow">
    <h1>Student Assignment Submission</h1>
    <nav><a href="submissions.php">View submissions</a></nav>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="card">
        <label>Student ID<input name="id" value="<?= e($student['id']) ?>" maxlength="30" required></label>
        <label>Student name<input name="name" value="<?= e($student['name']) ?>" maxlength="100" required></label>
        <label>Subject<input name="subject" value="<?= e($student['subject']) ?>" maxlength="100" required></label>
        <label>Assignment (PDF, up to 2 MB)<input type="file" name="assignment" accept="application/pdf,.pdf" required></label>
        <button>Upload assignment</button>
    </form>
</main>
</body>
</html>
