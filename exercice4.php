<?php

    $utilisateur = [
        "first_name" => "Thibault",
        "last_name" => "Brunet",
        "email" => "thibault@gmail.com"
    ];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?= $utilisateur["first_name"] ?> <?= $utilisateur["last_name"] ?></h1>
    <p><?= $utilisateur["email"] ?></p>
</body>
</html>