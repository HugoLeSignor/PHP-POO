<?php include("Voiture.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Ma Voiture</h1>
    <?php
    $voiture = new Voiture("rouge", 5, "Peugeot");
    $voiture->afficherTableauDeBord();
    ?>

    <h3>Actions</h3>
    <p><?= $voiture->allumerPhares() ?></p>
    <p><?= $voiture->rouler(100) ?></p>
    <p><?= $voiture->rouler(200) ?></p>
    <p><?= $voiture->faireLePlein() ?></p>
    <p><?= $voiture->rouler(500) ?></p>

    <h3>Etat final</h3>
    <?php $voiture->afficherTableauDeBord(); ?>
</body>

</html>