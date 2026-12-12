<?php
date_default_timezone_set('Asia/Kabul');
define('BOOKINGS_FILE', sys_get_temp_dir() . '/php-lecture-05-' . substr(hash('sha256', __DIR__), 0, 12) . '.txt');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function parseAppointment(string $date, string $time): ?DateTimeImmutable
{
    $value = "$date $time";
    if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/D', $value)) {
        return null;
    }
    $appointment = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $value);
    return $appointment && $appointment->format('Y-m-d H:i') === $value ? $appointment : null;
}

function timeRemaining(DateTimeImmutable $appointment, DateTimeImmutable $now): string
{
    if ($appointment <= $now) {
        return 'Past appointment';
    }
    return $now->diff($appointment)->format('%a days, %h hours, %i minutes');
}

function saveBooking(array $booking): bool
{
    $line = json_encode($booking, JSON_INVALID_UTF8_SUBSTITUTE) . PHP_EOL;
    return @file_put_contents(BOOKINGS_FILE, $line, FILE_APPEND | LOCK_EX) === strlen($line);
}

function readBookings(): array
{
    if (!is_file(BOOKINGS_FILE)) {
        return [];
    }
    $file = @fopen(BOOKINGS_FILE, 'r');
    if ($file === false) {
        throw new RuntimeException('Could not read saved appointments.');
    }
    $bookings = [];
    try {
        if (!flock($file, LOCK_SH)) {
            throw new RuntimeException('Could not read saved appointments.');
        }
        while (($line = fgets($file)) !== false) {
            $booking = json_decode($line, true);
            if (is_array($booking)) {
                $bookings[] = $booking;
            }
        }
    } finally {
        fclose($file);
    }
    usort($bookings, fn ($first, $second) => strcmp($first['appointment'], $second['appointment']));
    return $bookings;
}
