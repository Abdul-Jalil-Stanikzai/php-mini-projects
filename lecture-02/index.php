<?php
const TAX_RATE = 0.05;
const DISCOUNT_RATE = 0.10;
const DISCOUNT_MINIMUM = 2500;

$products = [
    ['name' => 'Notebook', 'price' => 200, 'quantity' => 4],
    ['name' => 'USB Drive', 'price' => 700, 'quantity' => 2],
    ['name' => 'Keyboard', 'price' => 950, 'quantity' => 1],
];

function calculateLineTotal(float $price, int $quantity): float
{
    return $price * $quantity;
}

function calculateDiscount(float $subtotal): float
{
    return $subtotal >= DISCOUNT_MINIMUM ? round($subtotal * DISCOUNT_RATE, 2) : 0;
}

function calculateTax(float $amount): float
{
    return round($amount * TAX_RATE, 2);
}

function calculatePayable(float $subtotal, float $discount, float $tax): float
{
    return $subtotal - $discount + $tax;
}

$subtotal = 0;
foreach ($products as $index => $product) {
    $lineTotal = calculateLineTotal($product['price'], $product['quantity']);
    $products[$index]['lineTotal'] = $lineTotal;
    $subtotal += $lineTotal;
}
$discount = calculateDiscount($subtotal);
$tax = calculateTax($subtotal - $discount);
$payable = calculatePayable($subtotal, $discount, $tax);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Invoice Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="narrow">
    <h1>Product Invoice Generator</h1>
    <p class="muted">Prices in AFN. A <?= DISCOUNT_RATE * 100 ?>% discount applies from <?= number_format(DISCOUNT_MINIMUM) ?> AFN.</p>
    <section class="card table-wrap" aria-label="Product invoice">
        <table>
            <thead><tr><th>Product</th><th>Unit price</th><th>Qty</th><th>Line total</th></tr></thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= number_format($product['price'], 2) ?></td>
                    <td><?= $product['quantity'] ?></td>
                    <td><?= number_format($product['lineTotal'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="3">Subtotal</th><td><?= number_format($subtotal, 2) ?></td></tr>
                <tr><th colspan="3">Discount</th><td><?= number_format($discount, 2) ?></td></tr>
                <tr><th colspan="3">Tax (<?= TAX_RATE * 100 ?>%)</th><td><?= number_format($tax, 2) ?></td></tr>
                <tr><th colspan="3">Total payable</th><td><strong><?= number_format($payable, 2) ?></strong></td></tr>
            </tfoot>
        </table>
    </section>
</main>
</body>
</html>
