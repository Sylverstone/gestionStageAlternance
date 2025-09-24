<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesAccueilAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <title>Planification soutenances</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <div class="field-top">
            </div>
        </section>
        <a href="?action=AjouterSoutenance&defenseType=stage">Ajouter une soutenance</a>
        <a href="?action=AjouterSoutenance&defenseType=anglais">Ajouter une soutenance</a>
    </main>
</body>
</html>