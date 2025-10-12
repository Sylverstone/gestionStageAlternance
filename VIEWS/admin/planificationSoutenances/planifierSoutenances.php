<?php require_once "./Utils/errorCode.php"; 
    require_once "./VIEWS/Template/error.php";
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesPlanificationSoutenance.css">
    <!-- <link rel="stylesheet" href="VIEWS/CSS/stylesAccueilAdmin.css"> -->
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
    <title>Planification soutenances</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>

            <?php
                switch ($errorCode) {
                    case errorCode::cannotDeleteSoutenance:
                        error("Vous ne pouvez pas supprimer cette soutenance");
                        break;
                    
                    case errorCode::cannotModifySoutenance:
                        error("Vous ne pouvez pas modifier cette soutenance");
                        break;
                        
                    default:
                        # code...
                        break;
                }
            ?>
             <?php if($defenseType == "Stage")
                        echo "<h1>Sans soutenance de stage</h1>";
                   elseif ($defenseType=="Anglais") 
                        echo "<h1>Sans soutenance d'anglais</h1>";
                   else 
                        echo "<h1>Tous les élèves</h1>";
            ?>
        
            <div class="part">
                <div class="liste">
                <ul>
                    <?php foreach ($students as $student): ?>
                        <li>
                            <p class="etudiants"><?= strtoupper(htmlspecialchars($student['nom'])), " ", htmlspecialchars($student['prenom']) ?></p>
                            <?php if ($defenseType == "Stage"): ?>
                                    <a class="btnAjoutSoutenance"  href="?action=AjouterSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?=$defenseType?>">Ajouter une soutenance de stage</a>
                            <?php elseif ($defenseType == "Anglais"): ?>
                                    <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?=$defenseType?>">Ajouter une soutenance d'anglais</a>
                            <?php elseif ($defenseType == "AllStage"): ?>
                                    <a class="btnAjoutSoutenance" href="?action=ModifierSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?=$defenseType?>">modifier la soutenance de stage</a>
                                    <a class="btnAjoutSoutenance" onclick="return confirm('Vous confirmez l\'action ?')" href="?action=SupprimerSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?=$defenseType?>">supprimer la soutenance de stage</a>
                            <?php else :?>
                                    <a class="btnAjoutSoutenance" href="?action=ModifierSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?=$defenseType?>">modifier la soutenance d'Anglais</a>
                                    <a class="btnAjoutSoutenance" onclick="return confirm('Vous confirmez l\'action ?')" href="?action=SupprimerSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&idAnglais=<?=$student['IdEvalAnglais']?>&defenseType=<?=$defenseType?>">supprimer la soutenance d'Anglais</a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                </div>


                <div class="boutons">
                    <a href="?action=PlanifierSoutenances&defenseType=Stage">Affichez les élèves sans Stage</a>
                    <a href="?action=PlanifierSoutenances&defenseType=Anglais">Affichez les élèves sans Anglais</a>
                    <a href="?action=PlanifierSoutenances&defenseType=AllStage">Modifier ou supprimer un stage</a>
                    <a href="?action=PlanifierSoutenances&defenseType=AllAnglais">Modifier ou supprimer une soutenance d'anglais</a>
                </div>

            </div>
        </section>
    </main>
</body>
</html>