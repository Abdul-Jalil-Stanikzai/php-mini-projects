<?php
require __DIR__ . '/bootstrap.php';
postOnly();
requireAdmin();
verifyCsrf();
$id = studentId($_POST);
if (!studentRepository()->delete($id)) {
    stop(404, 'Student not found.');
}
redirect('index.php?notice=deleted');
