<!-- <!DOCTYPE html>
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
</html> -->

<?php
    require_once __DIR__ . "/../../Utils/errorCode.php";
    require __DIR__ . "/../Template/error.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS\CSS\stylesSupprimerEtudiant.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Retirer un enseignant</title>
</head>
<body>
    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>

    <?php
        switch($errorCode)
        {
            case errorCode::UnknowError:
                error("Une erreur inconnu a eu lieu !");
                break;
            
            case errorCode::CannotDeleteTeacher:
                error("Vous ne pouvez pas supprimer ce professeur.");
                break;
        } 
    ?>
    <main>
        <h2>Rechercher un enseignant pour le retirer</h2>
        
        <form method="GET" action="">
            <input class="recherche" type="search" name="search" placeholder="Rechercher le nom d'un enseignant">
            <input type="text" name="action" value="RetirerProf" hidden>
            <button type="submit" value="rechercher" hidden>
                <!-- <img alt="Bouton loupe - recherce" class="button" type="image" src="VIEWS\Images\LoupeRecherche.webp"> -->
            </button>
        </form>


        <div class="liste">
            <p>Résultats</p>
            <ul>
                <?php foreach ($profs as $prof): ?>
                    <li>
                        <p><?= strtoupper(htmlspecialchars($prof['nom'])), " ", htmlspecialchars($prof['prenom']), " - ", htmlspecialchars($prof['mail']) ?></p>
                        <a href="index.php?action=RetirerProf&id=<?= $prof['IdEnseignant'] ?>"onclick="return confirm('Voulez-vous vraiment retirer cet enseignant ?');" style="color:red">Retirer</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a href="index.php?action=AjouterProf">Ajouter un enseignant</a>
    </main>

</body>
</html>