<?php
$villes = [
    ["name" => "Montpellier", "weather" => "Ensoleillé", "min_temp" => 1, "max_temp" => 6],
    ["name" => "Paris", "weather" => "Pluie", "min_temp" => 12, "max_temp" => 22],
    ["name" => "Lyon", "weather" => "Nuageux", "min_temp" => 4, "max_temp" => 10],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Météo</title>
</head>
<body>
    <form method="post">
        <select name="ville">
            <?php foreach ($villes as $index => $ville) { ?>
                <option value="<?= $index; ?>"><?= $ville["name"]; ?></option>
            <?php } ?>
        </select>
        <button type="submit">Valider</button>
    </form>

    <?php if (isset($_POST["ville"])) {
        $ville = $villes[$_POST["ville"]]; ?>
        <h2><?= $ville["name"]; ?></h2>
        <h3><?= $ville["weather"]; ?></h3>
        <p>Température mini: <?= $ville["min_temp"]; ?>° - Température max: <?= $ville["max_temp"]; ?>°</p>
    <?php } ?>
</body>
</html>