<section class="card table-wrap" aria-label="Students">
    <?php if (!$rows): ?>
        <p>No students found.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $student): ?>
                <tr>
                    <td><?= e($student['name']) ?></td>
                    <td><?= e($student['email']) ?></td>
                    <td><?= e($student['department']) ?></td>
                    <td><div class="actions">
                        <a href="show.php?id=<?= e($student['id']) ?>">View</a>
                        <?php if (isAdmin()): ?><a href="edit.php?id=<?= e($student['id']) ?>">Edit</a><?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
