<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1><?= e($title) ?></h1>
    <nav aria-label="Main navigation">
        <?php if (currentUser()): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Students</a>
            <a href="articles.php">Article search</a>
            <?php if (isAdmin()): ?><a href="create.php">Add student</a><?php endif; ?>
            <a href="contact.php">Contact Us</a>
            <form method="post" action="logout.php">
                <?= csrfField() ?>
                <button>Log out</button>
            </form>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Log in</a>
        <?php endif; ?>
    </nav>
