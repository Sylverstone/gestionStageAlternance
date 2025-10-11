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
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Accueil - admin</title>
</head>
<body>
    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <div class="field-top">

                <a href="?action=Grille">Modifier les grilles d'évaluation</a>
                <a href="?action=Diffusion">Diffuser des notes</a>
                <a href="?action=PlanifierSoutenances">Planifier une soutenance</a>

            </div>
            <div class="field-middle">

                <aside>
                    <img src="VIEWS/Images/graphique.webp"> 
                    <a href="?action=Analyse">Analyser les résultats</a>
                </aside>
                <aside>
                    <img src="VIEWS/Images/tableau.webp">
                    <a href="?action=Soutenances">Voir toutes les tâches</a>
                </aside>

            </div>
            <div class="field-bottom">
                <a href="?action=Entreprise">Gestion des entreprises</a>
                <a href="?action=Calendrier">Voir le calendrier</a>
            </div>
        </section>
        
    </main>
    <div class="field-out">
        <a href="?action=RetirerEtu">Gestion des étudiants</a>
        <a href="/index.php?action=RetirerProf">Gestion des enseignants</a>
        <a href="?action=Salles">Gestion des salles</a>
    </div>
</body>
</html>