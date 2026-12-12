<?php
require __DIR__ . '/functions.php';

$error = '';
try {
    $submissions = readSubmissions();
} catch (RuntimeException $exception) {
    http_response_code(500);
    $submissions = [];
    $error = $exception->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submitted Assignments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Submitted Assignments</h1>
    <nav><a href="index.php">Upload an assignment</a></nav>
    <?php if (($_GET['saved'] ?? null) === '1' && !$error): ?>
        <p class="notice" role="status">Assignment uploaded.</p>
    <?php endif; ?>
    <section class="card table-wrap" aria-label="Submissions">
        <?php if ($error): ?>
            <p class="notice error" role="alert"><?= e($error) ?></p>
        <?php elseif (!$submissions): ?>
            <p>No assignments have been submitted.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Student ID</th><th>Name</th><th>Subject</th><th>File</th><th>Size</th><th>Submitted (Kabul)</th></tr></thead>
                <tbody>
                <?php foreach ($submissions as $item): ?>
                    <tr>
                        <td><?= e($item['id']) ?></td><td><?= e($item['name']) ?></td><td><?= e($item['subject']) ?></td>
                        <td><?= e($item['original']) ?><br><small><?= e($item['stored']) ?></small></td>
                        <td><?= e(formatBytes($item['size'])) ?></td><td><?= e($item['date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
