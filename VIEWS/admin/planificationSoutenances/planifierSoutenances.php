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
            <a href="?action=PlanifierSoutenances&defenseType=Stage">Affichez les élèves sans Stage</a>
            <a href="?action=PlanifierSoutenances&defenseType=Anglais">Affichez les élèves sans Anglais</a>
            <a href="?action=PlanifierSoutenances&defenseType=All">Modifier ou supprimer</a>

            <!-- Mettre le bon nom avec un tableau de clée-->
            <h1> Élève sans éval d'anglais </h1>
            <div class="liste">
            <ul>
                <?php foreach ($students as $student): ?>
                    <li>
                        <p class="etudiants"><?= strtoupper(htmlspecialchars($student['nom'])), " ", htmlspecialchars($student['prenom']) ?></p>
                        <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&idEtu=<?= $student['IdEtudiant']?>">Ajouter une soutenance d'anglais</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            </div>
        </section>
        
    </main>
</body>
</html>