<?php
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function input(array $source, string $field): string
{
    return is_string($source[$field] ?? null) ? trim($source[$field]) : '';
}

function redirect(string $location): never
{
    header('Location: ' . $location, true, 303);
    exit;
}

function logFailure(string $event, ?Throwable $exception = null): void
{
    if ($exception !== null) {
        $event .= ' ' . get_class($exception) . ' at ' . basename($exception->getFile()) . ':' . $exception->getLine();
        if ($exception instanceof PDOException) {
            $event .= ' SQLSTATE=' . ($exception->errorInfo[0] ?? $exception->getCode());
            $event .= ' driver=' . ($exception->errorInfo[1] ?? 'unknown');
        }
    }
    $log = sys_get_temp_dir() . '/php-student-errors-' . substr(hash('sha256', __DIR__), 0, 12) . '.log';
    error_log(gmdate(DATE_ATOM) . ' ' . $event . PHP_EOL, 3, $log);
}

function stop(int $status, string $message): never
{
    http_response_code($status);
    $title = "Error $status";
    require __DIR__ . '/views/header.php';
    echo '<p class="notice error" role="alert">' . e($message) . '</p>';
    require __DIR__ . '/views/footer.php';
    exit;
}

function postOnly(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        stop(405, 'Use the form to submit this action.');
    }
}

function studentId(array $source): int
{
    $id = filter_var(input($source, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    if ($id === false) {
        stop(400, 'Enter a valid student ID.');
    }
    return $id;
}

function requireStudent(StudentRepository $students, int $id): array
{
    $student = $students->find($id);
    if ($student === null) {
        stop(404, 'Student not found.');
    }
    return $student;
}

function studentFields(array $source = []): array
{
    return [
        'name' => input($source, 'name'),
        'email' => input($source, 'email'),
        'phone' => input($source, 'phone'),
        'department' => input($source, 'department'),
    ];
}

function validateStudent(array $student): array
{
    $errors = [];
    if ($student['name'] === '' || strlen($student['name']) > 100) {
        $errors[] = 'Enter a name up to 100 characters.';
    }
    if (strlen($student['email']) > 150 || !filter_var($student['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($student['phone'] !== '' && !preg_match('/^(?=.*\d)\+?[0-9 ()-]{3,29}$/D', $student['phone'])) {
        $errors[] = 'Enter a valid phone number or leave it blank.';
    }
    if ($student['department'] === '' || strlen($student['department']) > 100) {
        $errors[] = 'Enter a department up to 100 characters.';
    }
    return $errors;
}

function saveStudent(?int $id = null): void
{
    $student = studentFields($_POST);
    $errors = validateStudent($student);
    if ($errors === []) {
        try {
            $students = studentRepository();
            if ($id === null) {
                $students->create($student);
                redirect('index.php?notice=created');
            }
            if (!$students->update($id, $student)) {
                stop(404, 'Student not found.');
            }
            redirect('show.php?id=' . $id . '&notice=updated');
        } catch (DuplicateEmailException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
    http_response_code(422);
    renderStudentForm($student, $errors, $id);
}

function renderStudentForm(array $student, array $errors = [], ?int $id = null): void
{
    $title = $id === null ? 'Add student' : 'Edit student';
    require __DIR__ . '/views/header.php';
    require __DIR__ . '/views/student-form.php';
    require __DIR__ . '/views/footer.php';
}
