<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesAccueilAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Planification soutenances</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <a href="?action=PlanifierSoutenances&defenseType=Stage">Affichez les élèves sans soutenance de stage</a>
            <a href="?action=PlanifierSoutenances&defenseType=Anglais">Affichez les élèves sans soutenance d'anglais</a>
            <a href="?action=PlanifierSoutenances&defenseType=AllStage">Modifier ou supprimer une soutenance de stage</a>
            <a href="?action=PlanifierSoutenances&defenseType=AllAnglais">Modifier ou supprimer une soutenance d'anglais</a>

             <?php if($defenseType == "Stage")
                        echo "<h1>Sans soutenance de stage</h1>";
                   elseif ($defenseType=="Anglais") 
                        echo "<h1>Sans soutenance d'anglais</h1>";
                   else 
                        echo "<h1>Tous les élèves</h1>";
                   ?>
           
            
            <div class="liste">
            <ul>
                <?php foreach ($students as $student): ?>
                    <li>
                        <p class="etudiants"><?= strtoupper(htmlspecialchars($student['nom'])), " ", htmlspecialchars($student['prenom']) ?></p>
                        <?php if ($defenseType == "Stage"): ?>
                                <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>">Ajouter une soutenance de stage</a>
                        <?php elseif ($defenseType == "Anglais"): ?>
                                <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>">Ajouter une soutenance d'anglais</a>
                        <?php elseif ($defenseType == "AllStage"): ?>
                                <a class="btnAjoutSoutenance" href="?action=ModifierSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>">Modifier la soutenance de stage</a>
                                <a class="btnAjoutSoutenance" href="?action=SupprimerSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>" onclick="return confirm('Voulez-vous vraiment retirer cette soutenance ?');">Supprimer la soutenance de stage</a>
                        <?php else :?>
                                 <a class="btnAjoutSoutenance" href="?action=ModifierSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>">Modifier la soutenance d'anglais</a>
                                 <a class="btnAjoutSoutenance" href="?action=SupprimerSoutenance&idEtu=<?= urlencode($student['IdEtudiant']) ?>&defenseType=<?= $defenseType?>" onclick="return confirm('Voulez-vous vraiment retirer cette soutenance ?');">Supprimer la soutenance d'anglais</a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            </div>
        </section>
        
    </main>
</body>
</html>