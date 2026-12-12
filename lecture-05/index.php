<?php
require __DIR__ . '/functions.php';

$now = new DateTimeImmutable();
$values = ['name' => '', 'email' => '', 'date' => '', 'time' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $value) {
        $values[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }
    if ($values['name'] === '' || strlen($values['name']) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($values['email']) > 150 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    $appointment = parseAppointment($values['date'], $values['time']);
    if ($appointment === null) {
        $errors[] = 'Enter a valid appointment date and time.';
    } elseif ($appointment <= $now) {
        $errors[] = 'Choose an appointment time in the future.';
    }
    if ($errors === []) {
        if (saveBooking([
            'name' => $values['name'], 'email' => $values['email'],
            'appointment' => $appointment->format('Y-m-d H:i'),
        ])) {
            header('Location: index.php?saved=1', true, 303);
            exit;
        }
        $errors[] = 'The appointment could not be saved. Please try again.';
    }
}
try {
    $bookings = readBookings();
} catch (RuntimeException $exception) {
    http_response_code(500);
    $errors[] = $exception->getMessage();
    $bookings = null;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appointment Booking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Appointment Booking System</h1>
    <p class="muted">All times are in Asia/Kabul.</p>
    <?php if (($_GET['saved'] ?? null) === '1'): ?>
        <p class="notice" role="status">Appointment booked.</p>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="notice error" role="alert"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form method="post" action="index.php" class="card">
        <div class="grid">
            <label>Name<input name="name" value="<?= e($values['name']) ?>" maxlength="100" required></label>
            <label>Email<input type="email" name="email" value="<?= e($values['email']) ?>" maxlength="150" required></label>
            <label>Date<input type="date" name="date" value="<?= e($values['date']) ?>" min="<?= $now->format('Y-m-d') ?>" required></label>
            <label>Time<input type="time" name="time" value="<?= e($values['time']) ?>" required></label>
        </div>
        <button>Book appointment</button>
    </form>
    <?php if ($bookings !== null): ?>
        <section class="card">
            <h2>Saved appointments</h2>
            <?php if (!$bookings): ?>
                <p>No appointments have been booked.</p>
            <?php else: ?>
                <div class="table-wrap"><table>
                    <thead><tr><th>Name</th><th>Email</th><th>Appointment</th><th>Time remaining</th></tr></thead>
                    <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <?php $date = new DateTimeImmutable($booking['appointment']); ?>
                        <tr>
                            <td><?= e($booking['name']) ?></td><td><?= e($booking['email']) ?></td>
                            <td><time datetime="<?= e($date->format(DATE_ATOM)) ?>"><?= e($date->format('D, j M Y - g:i A')) ?></time></td>
                            <td><?= e(timeRemaining($date, $now)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
