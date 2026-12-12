<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$id = studentId($_GET);
$student = requireStudent(studentRepository(), $id);
$title = 'Student details';
require __DIR__ . '/views/header.php';
?>
<?php if (input($_GET, 'notice') === 'updated'): ?>
    <p class="notice" role="status">Student updated.</p>
<?php endif; ?>
<section class="card">
    <h2><?= e($student['name']) ?></h2>
    <dl>
        <dt>Student ID</dt><dd><?= e($id) ?></dd>
        <dt>Email</dt><dd><?= e($student['email']) ?></dd>
        <dt>Phone</dt><dd><?= e($student['phone'] ?? '—') ?></dd>
        <dt>Department</dt><dd><?= e($student['department']) ?></dd>
        <dt>Registered</dt><dd><?= e($student['created_at']) ?></dd>
    </dl>
    <?php if (isAdmin()): ?><div class="actions">
        <a href="edit.php?id=<?= e($id) ?>">Edit student</a>
        <form method="post" action="delete.php" onsubmit="return confirm('Delete this student?')">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= e($id) ?>">
            <button class="danger">Delete student</button>
        </form>
    </div><?php endif; ?>
</section>
<?php require __DIR__ . '/views/footer.php'; ?>
