<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$user = currentUser();
$title = 'Secure Student Portal';
require __DIR__ . '/views/header.php';
?>
<section class="card">
    <h2>Welcome, <?= e($user['name']) ?></h2>
    <p>Role <strong><?= e($user['role']) ?></strong></p>
    <a class="button" href="index.php">View students</a>
</section>
<?php require __DIR__ . '/views/footer.php'; ?>
