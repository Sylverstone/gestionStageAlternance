<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesAccueilAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <title>Modification de soutenance</title>
</head>
<body>
    <header>
        <?php $nav = true ?>    
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <table class="student-table">
                <?php foreach($soutenances as $soutenance) : ?>
                    <?php include __DIR__ . "/../Utils/affichageGrille.php"?>
                <?php endforeach ?>
            </table>
        </section>
    </main>
    
</body>
</html>