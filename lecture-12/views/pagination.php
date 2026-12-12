<?php if ($totalPages > 1): ?>
    <?php
    $firstVisible = max(1, min($page - 2, $totalPages - 4));
    $lastVisible = min($totalPages, $firstVisible + 4);
    ?>
    <nav aria-label="Pagination">
        <?php if ($page > 1): ?>
            <a href="<?= e(pageLink(1, $query, $department, $sort)) ?>">First</a>
            <a href="<?= e(pageLink($page - 1, $query, $department, $sort)) ?>">Previous</a>
        <?php endif; ?>
        <?php for ($number = $firstVisible; $number <= $lastVisible; $number++): ?>
            <?php if ($number === $page): ?>
                <span aria-current="page"><?= $number ?></span>
            <?php else: ?>
                <a href="<?= e(pageLink($number, $query, $department, $sort)) ?>"><?= $number ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href="<?= e(pageLink($page + 1, $query, $department, $sort)) ?>">Next</a>
            <a href="<?= e(pageLink($totalPages, $query, $department, $sort)) ?>">Last</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
