<?php
    require_once __DIR__ . "/../../SCRIPTS/PHP/start_session.php";
    start_session();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/style.css">
    <title>Document</title>
</head>
<body>
    <header>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    <h1>BONJOUR <?=$_SESSION["nom"]?></h1>
    <a href="/index.php?action=Soutenances">Voir soutenances</a>
    <a href="/index.php?action=logout">Kill session</a>
    <a href="/index.php?action=planifierSoutenances">Planifier soutenances</a>
</body>
</html>