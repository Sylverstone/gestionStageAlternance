<!-- <!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Supprimer un prof</title>
        <link rel="stylesheet" href="VIEWS\CSS\stylesAjouterEtudiant.css">
        <link rel="stylesheet" href="VIEWS/CSS/nav.css">
        <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    </head>
    <body>

    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>

        <form method="POST" action="index.php?action=RetirerProf">
                    <input type="text" name="nom" required placeholder="nom de l'enseignant"><br>
                    <input type="text" name="prenom" required placeholder="prenom de l'enseignant"><br>
                    <input type="mail" name="mail" required placeholder="mail de l'enseignant"><br>
                <button type="submit">Ajouter</button>
            </form>

    </body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS\CSS\stylesAjouterEtudiant.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Ajouter un enseignant</title>
</head>
<body>
    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>

    <main>
        <div>
            <h2>Ajouter un enseignant</h2>
        
            <form method="POST" action="index.php?action=RetirerProf">
                    <input type="text" name="nom" required placeholder="Nom de l'enseignant"><br><br>
                    <input type="text" name="prenom" required placeholder="Prenom de l'enseignant"><br><br>
                    <input type="mail" name="mail" required placeholder="Mail de l'enseignant"><br><br>
                <button type="submit">Ajouter</button>
            </form>
            <!-- <form method="get" action="">
                <input type="text" placeholder="Nom de l'étudiant" id="nomEtu" name="nomEtu"><br><br>
                <input type="text" placeholder="Prenom de l'étudiant" id="prenomEtu" name="prenomEtu"><br><br>
                <input type="text" placeholder="Mail de l'étudiant" id="mailEtu" name="mailEtu"><br><br>
                <input type="submit">
            </form> -->
        </div>
        
    </main>

</body>
</html>