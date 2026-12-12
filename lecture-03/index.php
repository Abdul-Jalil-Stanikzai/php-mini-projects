<?php
$genders = ['Female', 'Male', 'Prefer not to say'];
$departments = ['Computer Science', 'Software Engineering', 'Information Technology'];
$skillOptions = ['HTML', 'CSS', 'JavaScript', 'PHP'];
$semesters = array_map('strval', range(1, 8));
$errors = [];
$admitted = false;

function old(string $key): string
{
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function validateEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

$name = old('name');
$email = old('email');
$age = old('age');
$gender = old('gender');
$semester = old('semester');
$department = old('department');
$submittedSkills = $_POST['skills'] ?? [];
$skills = is_array($submittedSkills)
    ? array_intersect($skillOptions, array_filter($submittedSkills, 'is_string'))
    : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '' || strlen($name) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($email) > 150 || !validateEmail($email)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
        $errors[] = 'Enter a whole-number age between 1 and 120.';
    }
    if (!in_array($gender, $genders, true)) {
        $errors[] = 'Choose a gender option.';
    }
    if (!in_array($semester, $semesters, true)) {
        $errors[] = 'Choose a semester.';
    }
    if (!in_array($department, $departments, true)) {
        $errors[] = 'Choose a department.';
    }
    if ($skills === []) {
        $errors[] = 'Select at least one skill.';
    }
    $admitted = $errors === [];
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Admission Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="narrow">
    <h1>Student Admission Form</h1>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <?php if ($admitted): ?>
        <section class="card">
            <h2>Application received</h2>
            <dl>
                <dt>Name</dt><dd><?= e($name) ?></dd>
                <dt>Email</dt><dd><?= e($email) ?></dd>
                <dt>Age</dt><dd><?= e($age) ?></dd>
                <dt>Gender</dt><dd><?= e($gender) ?></dd>
                <dt>Semester</dt><dd><?= e($semester) ?></dd>
                <dt>Department</dt><dd><?= e($department) ?></dd>
                <dt>Skills</dt><dd><?= e(implode(', ', $skills)) ?></dd>
            </dl>
            <a href="index.php">Start a new application</a>
        </section>
    <?php else: ?>
        <form method="post" class="card">
            <label>Full name<input name="name" value="<?= e($name) ?>" maxlength="100" required></label>
            <div class="grid">
                <label>Email<input type="email" name="email" value="<?= e($email) ?>" maxlength="150" required></label>
                <label>Age<input type="number" name="age" value="<?= e($age) ?>" min="1" max="120" required></label>
            </div>
            <fieldset><legend>Gender</legend><div class="options">
                <?php foreach ($genders as $option): ?>
                    <label><input type="radio" name="gender" value="<?= e($option) ?>" <?= $gender === $option ? 'checked' : '' ?> required> <?= e($option) ?></label>
                <?php endforeach; ?>
            </div></fieldset>
            <div class="grid">
                <label>Semester<select name="semester" required>
                    <option value="">Choose a semester</option>
                    <?php foreach ($semesters as $option): ?>
                        <option value="<?= $option ?>" <?= $semester === $option ? 'selected' : '' ?>><?= $option ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label>Department<select name="department" required>
                    <option value="">Choose a department</option>
                    <?php foreach ($departments as $option): ?>
                        <option value="<?= e($option) ?>" <?= $department === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                    <?php endforeach; ?>
                </select></label>
            </div>
            <fieldset><legend>Skills (choose at least one)</legend><div class="options">
                <?php foreach ($skillOptions as $option): ?>
                    <label><input type="checkbox" name="skills[]" value="<?= e($option) ?>" <?= in_array($option, $skills, true) ? 'checked' : '' ?>> <?= e($option) ?></label>
                <?php endforeach; ?>
            </div></fieldset>
            <button>Submit application</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
