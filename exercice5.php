<?php

$films = [
    [
        "titre" => "Inception",
        "annee" => 2010,
        "realisateur" => "Christopher Nolan"
    ],
    [
        "titre" => "Le Fabuleux Destin d'Amélie Poulain",
        "annee" => 2001,
        "realisateur" => "Jean-Pierre Jeunet"
    ],
    [
        "titre" => "Parasite",
        "annee" => 2019,
        "realisateur" => "Bong Joon-ho"
    ]
];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 5</title>
</head>
<body>
    <h1>Mes films</h1>

    <ul>
        <?php foreach ($films as $film) { ?>
            <li>
                <?php echo $film["titre"]; ?>
                (<?php echo $film["annee"]; ?>)
                - réalisé par <?php echo $film["realisateur"]; ?>
            </li>
        <?php } ?>
    </ul>
</body>
</html>