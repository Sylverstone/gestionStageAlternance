<?php require_once "./Utils/Status.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des grilles d'évaluation</title>
    <link rel="stylesheet" href="VIEWS/CSS/choix.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">    
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">

</head>
<body>

<header>
    <?php $nav = true ?>
    <?php include __DIR__ . "/../../Template/nav.php" ?>
</header>
<main>
    <div class="group">
        <?php if($soutenanceStage) : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>">créer une nouvelle grille de soutenance de stag/alternance</a>
        <?php else : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>">Ajouter/modifier la grille de soutenance de stag/alternance</a>
        <?php endif; ?>
        <br />

        <?php if($soutenancePortfolio) : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>">Créer une nouvelle grille de portfolio</a>
        <?php else : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>">Ajouter/modifier la grille de portfolio</a>
        <?php endif; ?>
        <br />    

        <?php if($anglais) : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>">Créer une nouvelle grille d'anglais</a>
        <?php else : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>">Ajouter/modifier la grille d'Anglais</a>
        <?php endif; ?>
        <br />
        
        <?php if($rapport) : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>">Créer une nouvelle grille de rapport de stage/alternance</a>
        <?php else : ?>
            <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>">Ajouter/modifier la grille de rapport de stage/alternance</a>
        <?php endif; ?>
    </div>
</main>
</body>
</html>