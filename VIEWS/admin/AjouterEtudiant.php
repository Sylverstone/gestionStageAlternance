<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS\CSS\stylesAjouterEtudiant.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Ajouter un étudiant</title>
</head>
<body>
    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>

    <main>
        <div>
            <h2>Ajouter un étudiant</h2>
        
            <form method="POST" action="index.php?action=RetirerEtu">
                    <input type="text" name="nom" required placeholder="Nom de l'étudiant"><br><br>
                    <input type="text" name="prenom" required placeholder="Prenom de l'étudiant"><br><br>
                    <input type="mail" name="mail" required placeholder="Mail de l'étudiant"><br><br>
                <button type="submit">Ajouter</button>
            </form>
        </div>
        
    </main>

</body>
</html>