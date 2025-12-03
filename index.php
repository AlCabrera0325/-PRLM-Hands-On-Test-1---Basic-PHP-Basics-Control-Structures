<?php

$username = "Al Francis";
$greeting = "Hello, " . $username;
$offer = ["Protein Shake Powder", 5, 20, 15,];
$usual_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $usual_price - $offer_price;
?>


<!DOCTYPE html>
<html lang ="en">
    <head>
        <meta charset = "UTF-8">
        <title>Home - Product OFFER</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>

<body>
    <h1><?= $greeting; ?>
</h1>
<span id = "savings-circle">$<?= $saving; ?></span>
<p>Buy <?= $offer[1]; ?> packs of <?= $offer[0]; ?> for $<?php echo $offer_price; ?> </p>
<p>(usual price is $ <?= $usual_price;?>)</p>
</body>
</html>