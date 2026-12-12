<?php
require __DIR__ . '/bootstrap.php';

$query = input($_GET, 'q');
if (strlen($query) > 150) {
    stop(400, 'Search terms must be 150 characters or fewer.');
}
$rows = studentRepository()->search($query);
$notice = [
    'created' => 'Student added.',
    'deleted' => 'Student deleted.',
][input($_GET, 'notice')] ?? '';
$title = 'Complete Student CRUD System';
require __DIR__ . '/views/header.php';
?>
<?php if ($notice): ?><p class="notice" role="status"><?= e($notice) ?></p><?php endif; ?>
<form method="get" action="index.php" class="card">
    <label>Search by name or email<input type="search" name="q" value="<?= e($query) ?>" maxlength="150"></label>
    <div class="actions"><button>Search</button><a href="index.php">Clear</a></div>
</form>
<?php require __DIR__ . '/views/student-table.php'; ?>
<?php require __DIR__ . '/views/footer.php'; ?>
