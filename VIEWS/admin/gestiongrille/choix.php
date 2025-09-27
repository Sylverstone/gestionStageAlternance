<?php require_once "./Utils/Status.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if($soutenanceStage) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>">Modifier la grille de soutenance de stag/alternance</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>">Ajouter la grille de soutenance de stag/alternance</a>
    <?php endif; ?>
    <br />

    <?php if($soutenancePortfolio) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>">Modifier la grille de portfolio</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>">Ajouter la grille de portfolio</a>
    <?php endif; ?>
    <br />    

    <?php if($anglais) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>">Modifier la grille d'anglais</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>">Ajouter la grille d'Anglais</a>
    <?php endif; ?>
    <br />
    
    <?php if($rapport) : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>">Modifier la grille de rapport de stage/alternance</a>
    <?php else : ?>
        <a href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>">ajouter la grille de rapport de stage/alternance</a>
    <?php endif; ?>
</body>
</html>