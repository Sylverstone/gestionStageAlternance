<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/style.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <title>Document</title>
</head>
<body>
    <header>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    SALUT
    <a href="/index.php?action=admin">Go to admin</a>
    <a href="/index.php?action=logout">Kill session</a>
</body>
</html>