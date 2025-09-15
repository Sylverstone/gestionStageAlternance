<?php
    require_once __DIR__ . "/../../SCRIPTS/PHP/start_session.php";
    start_session();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>BONJOUR <?=$_SESSION["nom"]?></h1>
    <a href="/index.php?action=Soutenances">Voir soutenances</a>
    <a href="/index.php?action=logout">Kill session</a>
</body>
</html>