<?php
require __DIR__ . '/bootstrap.php';
postOnly();
requireAdmin();
verifyCsrf();
saveStudent();
