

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
        
            <form method="POST">
                    <input type="text" name="nom" required placeholder="Nom de l'enseignant"><br><br>
                    <input type="text" name="prenom" required placeholder="Prenom de l'enseignant"><br><br>
                    <input type="mail" name="mail" required placeholder="Mail de l'enseignant"><br><br>
                <input type="submit" onclick="return confirm('Vous confirmez l\'ajout de l\'enseignant ?')" value="Ajouter"/>
            </form>
        </div>
        
    </main>

</body>
</html>