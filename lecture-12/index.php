<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$query = input($_GET, 'q');
if (strlen($query) > 150) {
    stop(400, 'Search terms must be 150 characters or fewer.');
}
$sort = input($_GET, 'sort');
$sort = array_key_exists($sort, StudentRepository::SORTS) ? $sort : 'name';
$perPage = 10;
$pageInput = input($_GET, 'page');
$requestedPage = ctype_digit($pageInput) ? max(1, (int) $pageInput) : 1;
$students = studentRepository();
$departments = $students->departments();
$department = input($_GET, 'department');
$department = in_array($department, $departments, true) ? $department : '';
$total = $students->countMatches($query, $department);
$totalPages = (int) ceil($total / $perPage);
$page = min($requestedPage, max(1, $totalPages));
$offset = ($page - 1) * $perPage;
$rows = $students->searchPage($query, $department, $sort, $perPage, $offset);

function pageLink(int $page, string $query, string $department, string $sort): string
{
    return 'index.php?' . http_build_query(['q' => $query, 'department' => $department, 'sort' => $sort, 'page' => $page]);
}

$notice = [
    'created' => 'Student added.',
    'deleted' => 'Student deleted.',
][input($_GET, 'notice')] ?? '';
$title = 'Student Search Portal';
require __DIR__ . '/views/header.php';
?>
<?php if ($notice): ?><p class="notice" role="status"><?= e($notice) ?></p><?php endif; ?>
<form method="get" action="index.php" class="card">
    <div class="grid">
        <label>Search by name, email or department<input type="search" name="q" value="<?= e($query) ?>" maxlength="150"></label>
        <label>Department<select name="department">
            <option value="">All departments</option>
            <?php foreach ($departments as $option): ?>
                <option value="<?= e($option) ?>" <?= $department === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Sort by<select name="sort">
            <?php foreach (['name' => 'Name', 'newest' => 'Newest first'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select></label>
    </div>
    <div class="actions"><button>Search</button><a href="index.php">Clear</a></div>
</form>
<p><?= e($total) ?> matching <?= $total === 1 ? 'student' : 'students' ?> across <?= e($totalPages) ?> <?= $totalPages === 1 ? 'page' : 'pages' ?>.</p>
<?php require __DIR__ . '/views/student-table.php'; ?>
<?php require __DIR__ . '/views/pagination.php'; ?>
<?php require __DIR__ . '/views/footer.php'; ?>
