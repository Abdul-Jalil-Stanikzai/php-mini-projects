<?php if ($totalPages > 1): ?>
    <?php
    $firstVisible = max(1, min($page - 2, $totalPages - 4));
    $lastVisible = min($totalPages, $firstVisible + 4);
    ?>
    <nav aria-label="Pagination">
        <?php if ($page > 1): ?>
            <a href="<?= e(pageLink(1, $query, $sort, $perPage)) ?>">First</a>
            <a href="<?= e(pageLink($page - 1, $query, $sort, $perPage)) ?>">Previous</a>
        <?php endif; ?>
        <?php for ($number = $firstVisible; $number <= $lastVisible; $number++): ?>
            <?php if ($number === $page): ?>
                <span aria-current="page"><?= $number ?></span>
            <?php else: ?>
                <a href="<?= e(pageLink($number, $query, $sort, $perPage)) ?>"><?= $number ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href="<?= e(pageLink($page + 1, $query, $sort, $perPage)) ?>">Next</a>
            <a href="<?= e(pageLink($totalPages, $query, $sort, $perPage)) ?>">Last</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
