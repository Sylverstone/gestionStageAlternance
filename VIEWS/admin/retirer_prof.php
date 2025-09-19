<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Supprimer un prof</title>
        <link rel="stylesheet" href="/VIEWS/CSS/style.css">
    </head>
    <body>
        <form method="GET" action="">
        <input type="search" name="search">
        <input type="text" name="action" value="RetirerProf" hidden>
        <button type="submit" value="rechercher" hidden>Rechercher</button>
    </form>
    <ul>
    <?php foreach ($profs as $prof): ?>
        <li>
            <?= strtoupper(htmlspecialchars($prof['nom'])), " ", htmlspecialchars($prof['nom']), " - ", htmlspecialchars($prof['mail']) ?>
            <a href="index.php?action=RetirerProf&id=<?= $prof['IdEnseignant'] ?>"onclick="return confirm('Voulez-vous vraiment retirer cet enseignant ?');" style="color:red">Retirer</a>
        </li>
    <?php endforeach; ?>
    </ul>
    <a href="index.php?action=AjouterProf">Ajouter un enseignant</a>
    </body>
</html>