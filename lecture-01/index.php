<?php
$students = [
    ['name' => 'Amina Ahmad', 'id' => 'ST-101', 'subject' => 'Web Development II', 'marks' => 86, 'attendance' => 94],
    ['name' => 'Bilal Karim', 'id' => 'ST-102', 'subject' => 'Web Development II', 'marks' => 68, 'attendance' => 70],
    ['name' => 'Sara Noor', 'id' => 'ST-103', 'subject' => 'Web Development II', 'marks' => 49, 'attendance' => 81],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dynamic Student Result Card</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="narrow">
    <h1>Dynamic Student Result Card</h1>
    <p class="muted">Passing requires at least 50 marks and 75% attendance.</p>
    <?php foreach ($students as $student): ?>
        <?php
        $marks = $student['marks'];
        $attendance = $student['attendance'];
        if ($marks >= 80) {
            $grade = 'A';
            $message = 'Excellent work.';
        } elseif ($marks >= 60) {
            $grade = 'B';
            $message = 'Good work.';
        } elseif ($marks >= 50) {
            $grade = 'C';
            $message = 'You met the minimum mark.';
        } else {
            $grade = 'F';
            $message = 'You need at least 50 marks.';
        }
        $passed = $marks >= 50 && $attendance >= 75;
        ?>
        <article class="card">
            <h2><?= htmlspecialchars($student['name']) ?></h2>
            <dl>
                <dt>Student ID</dt><dd><?= htmlspecialchars($student['id']) ?></dd>
                <dt>Subject</dt><dd><?= htmlspecialchars($student['subject']) ?></dd>
                <dt>Marks</dt><dd><?= $marks ?> / 100</dd>
                <dt>Attendance</dt><dd><?= $attendance ?>%</dd>
                <dt>Grade</dt><dd><?= $grade ?></dd>
            </dl>
            <p class="notice <?= $passed ? '' : 'error' ?>"><strong><?= $passed ? 'Passed' : 'Failed' ?>.</strong> <?= $message ?>
                <?php if ($attendance < 75): ?> Attendance is below 75%.<?php endif; ?>
            </p>
        </article>
    <?php endforeach; ?>
</main>
</body>
</html>
