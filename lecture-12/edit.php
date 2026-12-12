<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();
$id = studentId($_GET);
$student = requireStudent(studentRepository(), $id);
renderStudentForm($student, [], $id);
