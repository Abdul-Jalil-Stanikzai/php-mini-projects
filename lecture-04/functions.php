<?php
const MAX_FILE_SIZE = 2 * 1024 * 1024;
define('STORAGE', sys_get_temp_dir() . '/php-lecture-04-' . substr(hash('sha256', __DIR__), 0, 12));

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function validateUpload(?array $file): ?string
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_NO_FILE) {
        return 'Choose a PDF file.';
    }
    if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return 'The PDF must be 2 MB or smaller.';
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return 'The upload did not complete. Please try again.';
    }
    if ($file['size'] < 1 || $file['size'] > MAX_FILE_SIZE) {
        return 'The PDF must be nonempty and 2 MB or smaller.';
    }
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    return $extension === 'pdf' && $type === 'application/pdf' ? null : 'Only PDF files are accepted.';
}

function generateFileName(): string
{
    return bin2hex(random_bytes(16)) . '.pdf';
}

function saveUpload(array $file, array $student): bool
{
    $directory = STORAGE . '/assignments';
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        return false;
    }
    $storedName = generateFileName();
    $destination = $directory . '/' . $storedName;
    if (!@move_uploaded_file($file['tmp_name'], $destination)) {
        return false;
    }
    $submission = $student + [
        'original' => $file['name'], 'stored' => $storedName,
        'size' => $file['size'], 'date' => date('Y-m-d H:i'),
    ];
    $line = json_encode($submission, JSON_INVALID_UTF8_SUBSTITUTE) . PHP_EOL;
    if (@file_put_contents(STORAGE . '/submissions.log', $line, FILE_APPEND | LOCK_EX) !== strlen($line)) {
        @unlink($destination);
        return false;
    }
    return true;
}

function readSubmissions(): array
{
    $log = STORAGE . '/submissions.log';
    if (!is_file($log)) {
        return [];
    }
    $file = @fopen($log, 'r');
    if ($file === false) {
        throw new RuntimeException('Could not read the submissions log.');
    }
    $submissions = [];
    try {
        if (!flock($file, LOCK_SH)) {
            throw new RuntimeException('Could not read the submissions log.');
        }
        while (($line = fgets($file)) !== false) {
            $record = json_decode($line, true);
            if (is_array($record)) {
                $submissions[] = $record;
            }
        }
    } finally {
        fclose($file);
    }
    return array_reverse($submissions);
}

function formatBytes(int $bytes): string
{
    return $bytes < 1024 ? "$bytes B" : number_format($bytes / 1024, 1) . ' KB';
}
