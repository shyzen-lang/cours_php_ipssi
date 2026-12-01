<?php

$prenom = "John";
$age = 22;

?>

<h1>Le prénom est : <?= $prenom ?> </h1>


<?php
if ($age >= 18) {
    echo "Vous pouvez jouer a GTA VI";
} else {
    echo "Vous ne pouvez pas jouer a GTA VI";
}

?>