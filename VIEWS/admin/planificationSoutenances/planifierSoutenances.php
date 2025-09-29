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
            <!-- à refaire et séparer eval stage et anglais-->
            <h1> Élève sans éval de stage </h1>
            <div class="liste">
            <ul>
                <?php foreach ($students as $student): ?>
                    <li>
                        <p class="etudiants"><?= strtoupper(htmlspecialchars($student['nom'])), " ", htmlspecialchars($student['prenom']) ?></p>
                        <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&defenseType=stage&idEtu=<?= $student['IdEtudiant']?>">Ajouter une soutenance de stage</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            </div>
            <h1> Élève sans éval d'anglais </h1>
            <div class="liste">
            <ul>
                <?php foreach ($english as $student): ?>
                    <li>
                        <p class="etudiants"><?= strtoupper(htmlspecialchars($student['nom'])), " ", htmlspecialchars($student['prenom']) ?></p>
                        <a class="btnAjoutSoutenance" href="?action=AjouterSoutenance&defenseType=anglais&idEtu=<?= $student['IdEtudiant']?>">Ajouter une soutenance d'anglais</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            </div>
        </section>
        
    </main>
</body>
</html>