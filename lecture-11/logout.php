<?php
require __DIR__ . '/bootstrap.php';
postOnly();
requireLogin();
verifyCsrf();
resetPortalSession();
redirect('login.php');
