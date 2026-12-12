<?php
require __DIR__ . '/bootstrap.php';
postOnly();
requireAdmin();
verifyCsrf();
$id = studentId($_POST);
requireStudent(studentRepository(), $id);
saveStudent($id);
