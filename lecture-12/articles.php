<?php
require __DIR__ . '/bootstrap.php';
requireLogin();

$query = input($_GET, 'q');
if (strlen($query) > 150) {
    stop(400, 'Search terms must be 150 characters or fewer.');
}

$articles = [];
if ($query !== '') {
    $database = connectDatabase();
    $statement = $database->prepare(
        'SELECT title, body, MATCH(title, body) AGAINST (? IN NATURAL LANGUAGE MODE) AS relevance
         FROM articles
         WHERE MATCH(title, body) AGAINST (? IN NATURAL LANGUAGE MODE) > 0
         ORDER BY relevance DESC, id ASC'
    );
    $statement->execute([$query, $query]);
    $articles = $statement->fetchAll();
}

$title = 'Article Search';
require __DIR__ . '/views/header.php';
?>
<form method="get" action="articles.php" class="card">
    <label>Search article titles and text<input type="search" name="q" value="<?= e($query) ?>" maxlength="150"></label>
    <div class="actions"><button>Search</button><a href="articles.php">Clear</a></div>
</form>
<?php if ($query === ''): ?>
    <p class="muted">Enter a search term, such as “library” or “programming”.</p>
<?php elseif (!$articles): ?>
    <p>No articles matched your search.</p>
<?php else: ?>
    <p><?= count($articles) ?> matching <?= count($articles) === 1 ? 'article' : 'articles' ?>.</p>
    <?php foreach ($articles as $article): ?>
        <article class="card">
            <h2><?= e($article['title']) ?></h2>
            <p><?= e($article['body']) ?></p>
            <small>Relevance <?= e(number_format((float) $article['relevance'], 4)) ?></small>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/views/footer.php'; ?>
