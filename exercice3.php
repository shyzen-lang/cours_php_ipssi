<?php
$userName = "Idefix";
$score = 104;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Bonjour <?= $userName ?> vous avez <?= $score ?> points </p>
</body>
</html>

<?php
    if ($score <= 100) {
        echo "Il faut au moins 100 points pour accéder au niveau suivant !";
    }  else {
        echo "Vous avez désormais accés au niveau suivant !";
    }
?>

