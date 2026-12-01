<?php

function getPriceWithVAT($price, $vat) {
    return $price + $price * $vat / 100;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 7</title>
</head>
<body>
    <h1>Prix TTC</h1>

    <?php
        $price = 1000;
        $priceWithTax = getPriceWithVAT($price, 20);
    ?>

    <p>PC Portable Dell : <?= $price; ?> euros HT soit <?= $priceWithTax; ?> euros TTC</p>
</body>
</html>