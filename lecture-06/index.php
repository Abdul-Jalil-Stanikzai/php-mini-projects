<?php
use Students\Course;
use Students\Enrollment;
use Students\Student;

if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
} else {
    require __DIR__ . '/src/Printable.php';
    require __DIR__ . '/src/Student.php';
    require __DIR__ . '/src/Course.php';
    require __DIR__ . '/src/Enrollment.php';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fields = ['id' => 'Student ID', 'name' => 'Student name', 'code' => 'Course code', 'title' => 'Course title', 'credits' => 'Credits'];
$blankRow = array_fill_keys(array_keys($fields), '');
$rows = [$blankRow, $blankRow];
$errors = [];
$enrollments = [];
$validRows = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($rows as $index => $row) {
        foreach ($fields as $field => $label) {
            $value = $_POST['entries'][$index][$field] ?? null;
            $row[$field] = is_string($value) ? trim($value) : '';
        }
        $rows[$index] = $row;
        if ($index === 1 && $row === $blankRow) {
            continue;
        }
        $rowNumber = $index + 1;
        if (!preg_match('/^[a-zA-Z0-9-]{1,20}$/D', $row['id']) || !preg_match('/^[a-zA-Z0-9-]{1,20}$/D', $row['code'])) {
            $errors[] = "Enrollment $rowNumber needs a student ID and course code of up to 20 letters, numbers or hyphens.";
        }
        if ($row['name'] === '' || $row['title'] === '' || strlen($row['name']) > 100 || strlen($row['title']) > 100) {
            $errors[] = "Enrollment $rowNumber needs a student name and course title up to 100 characters each.";
        }
        $credits = filter_var($row['credits'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 30]]);
        if ($credits === false) {
            $errors[] = "Enrollment $rowNumber needs whole-number credits between 1 and 30.";
        }
        $row['credits'] = $credits;
        $validRows[] = $row;
    }
    if ($errors === []) {
        foreach ($validRows as $row) {
            $student = new Student($row['id'], $row['name']);
            $course = new Course($row['code'], $row['title'], $row['credits']);
            $enrollments[] = new Enrollment($student, $course);
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OOP Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>OOP Student Management System</h1>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form method="post" class="card">
        <?php foreach ($rows as $index => $row): ?>
            <fieldset>
                <legend><?= $index === 0 ? 'First enrollment' : 'Second enrollment (optional)' ?></legend>
                <div class="grid">
                <?php foreach ($fields as $field => $label): ?>
                    <label><?= e($label) ?>
                        <input name="entries[<?= $index ?>][<?= e($field) ?>]" value="<?= e($row[$field]) ?>"
                            <?= $field === 'credits' ? 'type="number" min="1" max="30"' : 'maxlength="' . (in_array($field, ['id', 'code'], true) ? 20 : 100) . '"' ?>
                            <?= $index === 0 ? 'required' : '' ?>>
                    </label>
                <?php endforeach; ?>
                </div>
            </fieldset>
        <?php endforeach; ?>
        <button>Show enrollments</button>
    </form>
    <?php if ($enrollments): ?>
        <section class="card">
            <h2>Current enrollments</h2>
            <div class="table-wrap"><table>
                <thead><tr><?php foreach ($fields as $label): ?><th><?= e($label) ?></th><?php endforeach; ?></tr></thead>
                <tbody>
                <?php foreach ($enrollments as $enrollment): ?>
                    <tr><?php foreach ($enrollment->summary() as $value): ?><td><?= e($value) ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
