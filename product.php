<?php
$name = "Al Francis";
$greeting = $name ? "Hello, $name!" : "Hello, visitor!";

$product = "Protein ShakePowder";
$cost = 10; 
$totals = [];
for ($i = 1; $i <= 15; $i++) {
$subtotal = $cost * $i;
$discount = ($subtotal / 100) * ($i * 4); 
$totals[$i] = $subtotal - $discount;
}
?>

<?php require 'includes/header.php'; ?>

<h1><?= $greeting; ?></h1>
<h2>Product: <?= $product; ?></h2>

<table border="1" cellpadding="5" cellspacing="0">
<tr>
<th>Quantity</th>
<th>Price (after discount)</th>
</tr>
<?php foreach($totals as $quantity => $price): ?>
<tr>
<td><?= $quantity . " " . ($quantity == 1 ? "pack" : "packs"); ?></td>
<td>$<?= number_format($price, 2); ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>