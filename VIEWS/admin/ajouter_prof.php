<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Supprimer un prof</title>
        <link rel="stylesheet" href="/VIEWS/CSS/style.css">
    </head>
    <body>


        <form method="POST" action="index.php?action=RetirerProf">
                    <input type="text" name="nom" required placeholder="nom de l'enseignant"><br>
                    <input type="text" name="prenom" required placeholder="prenom de l'enseignant"><br>
                    <input type="mail" name="mail" required placeholder="mail de l'enseignant"><br>
                <button type="submit">Ajouter</button>
            </form>

    </body>
</html>