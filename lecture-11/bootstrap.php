<?php
ini_set('display_errors', '0');
require __DIR__ . '/config/database.php';
require __DIR__ . '/src/DuplicateEmailException.php';
require __DIR__ . '/src/StudentRepository.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/auth.php';

set_exception_handler(function (Throwable $exception): void {
    logFailure('Request failed', $exception);
    stop(500, 'The student system is temporarily unavailable. Please try again.');
});

startPortalSession();

function studentRepository(): StudentRepository
{
    return new StudentRepository(connectDatabase());
}
