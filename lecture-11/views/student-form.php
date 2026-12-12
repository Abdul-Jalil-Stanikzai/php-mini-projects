<?php require __DIR__ . '/errors.php'; ?>
<form method="post" action="<?= $id === null ? 'store.php' : 'update.php' ?>" class="card">
    <?= csrfField() ?>
    <?php if ($id !== null): ?><input type="hidden" name="id" value="<?= e($id) ?>"><?php endif; ?>
    <div class="grid">
        <label>Name<input name="name" value="<?= e($student['name']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?= e($student['email']) ?>" maxlength="150" required></label>
        <label>Phone (optional)<input type="tel" name="phone" value="<?= e($student['phone']) ?>" maxlength="30"></label>
        <label>Department<input name="department" value="<?= e($student['department']) ?>" maxlength="100" required></label>
    </div>
    <button><?= $id === null ? 'Add student' : 'Save changes' ?></button>
</form>
