<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$query = input($_GET, 'q');
if (strlen($query) > 150) {
    stop(400, 'Search terms must be 150 characters or fewer.');
}
$sort = input($_GET, 'sort');
$sort = array_key_exists($sort, StudentRepository::SORTS) ? $sort : 'name';
$perPage = match (input($_GET, 'per_page')) {
    '20' => 20,
    '50' => 50,
    default => 10,
};
$pageInput = input($_GET, 'page');
$requestedPage = ctype_digit($pageInput) ? max(1, (int) $pageInput) : 1;
$students = studentRepository();
$total = $students->countMatches($query);
$totalPages = (int) ceil($total / $perPage);
$page = min($requestedPage, max(1, $totalPages));
$offset = ($page - 1) * $perPage;
$rows = $students->searchPage($query, $sort, $perPage, $offset);

function pageLink(int $page, string $query, string $sort, int $perPage): string
{
    return 'index.php?' . http_build_query(['q' => $query, 'sort' => $sort, 'per_page' => $perPage, 'page' => $page]);
}

$notice = [
    'created' => 'Student added.',
    'deleted' => 'Student deleted.',
][input($_GET, 'notice')] ?? '';
$title = 'Paginated Student Management';
require __DIR__ . '/views/header.php';
?>
<?php if ($notice): ?><p class="notice" role="status"><?= e($notice) ?></p><?php endif; ?>
<form method="get" action="index.php" class="card">
    <div class="grid">
        <label>Search by name or email<input type="search" name="q" value="<?= e($query) ?>" maxlength="150"></label>
        <label>Sort by<select name="sort">
            <?php foreach (['name' => 'Name', 'email' => 'Email', 'newest' => 'Newest first'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Students per page<select name="per_page">
            <?php foreach ([10, 20, 50] as $size): ?>
                <option value="<?= $size ?>" <?= $perPage === $size ? 'selected' : '' ?>><?= $size ?></option>
            <?php endforeach; ?>
        </select></label>
    </div>
    <div class="actions"><button>Search</button><a href="index.php">Clear</a></div>
</form>
<p><?= e($total) ?> matching <?= $total === 1 ? 'student' : 'students' ?> across <?= e($totalPages) ?> <?= $totalPages === 1 ? 'page' : 'pages' ?>.</p>
<?php require __DIR__ . '/views/student-table.php'; ?>
<?php require __DIR__ . '/views/pagination.php'; ?>
<?php require __DIR__ . '/views/footer.php'; ?>
