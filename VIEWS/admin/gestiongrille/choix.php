<?php require_once "./Utils/Status.php";
    require_once "./Utils/errorCode.php";
    require_once "./VIEWS/Template/error.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des grilles d'évaluation</title>
    <link rel="stylesheet" href="VIEWS/CSS/choix.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">    
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
</head>
<body>

<header>
    <?php $nav = true ?>
    <?php include __DIR__ . "/../../Template/nav.php" ?>
</header>
<main>
    <?php
        switch($code)
        {
      
            case errorCode::sucess:
                error("Le changement a été validé !", "sucess");
                break;
                
            case errorCode::UnknowError:
                error("Une erreur inconnu a eu lieu !");
                break;
        } 
    ?>
    <div class="group">
        
        <a class="link" href="?action=ChangeGrille&type=<?=ETypePresentation::DefenseInternship->value?>">
            <?php if($soutenanceStageAlreadyInUse) : ?>
                créer une nouvelle grille de soutenance de stag/alternance</a>
            <?php else : ?>
                <?=$soutenanceExist ? "Modifier" : "Ajouter"?>la grille de soutenance de stag/alternance
            <?php endif; ?>
        </a>
        <br />

        <a class="link" href="?action=ChangeGrille&type=<?=ETypePresentation::Portfolio->value?>">
            <?php if($soutenancePortfolioInUse) : ?>
                Créer une nouvelle grille de portfolio
            <?php else : ?>
                <?=$portfolioExist ? "Modifier" : "Ajouter"?> la grille de portfolio
            <?php endif; ?>
        </a>        

        <br />    

        <a class="link" href="?action=ChangeGrille&type=<?=ETypePresentation::English->value?>">
            <?php if($anglaisInUse) : ?>
                Créer une nouvelle grille d'anglais
            <?php else : ?>
                <?=$anglaisExist ? "Modifier" : "Ajouter"?> la grille d'Anglais
            <?php endif; ?>
        </a>

        <br />

        <a class="link" href="?action=ChangeGrille&type=<?=ETypePresentation::RapportInternship->value?>">
            <?php if($rapportInUse) : ?>
                Créer une nouvelle grille de rapport de stage/alternance
            <?php else : ?>
                <?=$rapportExist ? "Modifier" : "Ajouter"?> la grille de rapport de stage/alternance
            <?php endif; ?>
        </a>
        
    </div>
</main>
</body>
</html>