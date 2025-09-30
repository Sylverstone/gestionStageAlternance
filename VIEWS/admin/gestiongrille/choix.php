<?php require_once "./Utils/Status.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des grilles d'évaluation</title>
</head>
<body>
    <?php if($soutenanceStage) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>&modification=0">créer une nouvelle grille de soutenance de stag/alternance</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>&modification=1">Ajouter/modifier la grille de soutenance de stag/alternance</a>
    <?php endif; ?>
    <br />

    <?php if($soutenancePortfolio) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>&modification=0">Créer une nouvelle grille de portfolio</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>&modification=1">Ajouter/modifier la grille de portfolio</a>
    <?php endif; ?>
    <br />    

    <?php if($anglais) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>&modification=0">Créer une nouvelle grille d'anglais</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>&modification=1">Ajouter/modifier la grille d'Anglais</a>
    <?php endif; ?>
    <br />
    
    <?php if($rapport) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>&modification=0">Créer une nouvelle grille de rapport de stage/alternance</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>&modification=1">Ajouter/modifier la grille de rapport de stage/alternance</a>
    <?php endif; ?>
</body>
</html>