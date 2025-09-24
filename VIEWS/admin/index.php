<?php
    require_once __DIR__ . "/../../SCRIPTS/PHP/start_session.php";
    start_session();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesAccueilAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
<<<<<<< HEAD
=======
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
>>>>>>> 7bb02d35d44cbee2a9e65b0330df55e6e1cba68e
    <title>Document</title>
</head>
<body>
    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <div class="field-top">

                <a href="">Modifier des grilles d'évaluation</a>
                <a href="">Diffuser des notes</a>
                <a href="?action=planifierSoutenances">Modifier une soutenance</a>

            </div>
            <div class="field-middle">

                <aside>
                    <img src="VIEWS/Images/graphique.webp"> 
                    <a href="">Analyser les résultats</a>
                </aside>
                <aside>
                    <img src="VIEWS/Images/tableau.webp">
                    <a href="?action=Soutenances">Voir toutes les soutenances</a>
                </aside>

            </div>
            <div class="field-bottom">


            <a href="?action=RetirerEtu">Ajouter/Retirer un étudiant</a>
            <a href="/index.php?action=RetirerProf">Ajouter/Retirer un enseignant</a>
            <a href="">Ajouter/Retirer une salle</a>


            </div>
        </section>
    </main>
</body>
</html>