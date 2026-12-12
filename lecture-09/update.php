<?php
require __DIR__ . '/bootstrap.php';
postOnly();
$id = studentId($_POST);
requireStudent(studentRepository(), $id);
saveStudent($id);
