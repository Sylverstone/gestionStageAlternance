<<<<<<< HEAD
=======
<?php
    require_once __DIR__ . "/../../Utils/errorCode.php";
    require __DIR__ . "/../Template/error.php";
?>

>>>>>>> 7bb02d35d44cbee2a9e65b0330df55e6e1cba68e
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="VIEWS\CSS\stylesSupprimerEtudiant.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
    
    <title>Retirer un étudiant</title>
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
                error("Vous ne pouvez pas supprimer cet étudiant !");
                break;
        } 
    ?>
    <main>
        <h2>Rechercher un étudiant pour le retirer</h2>
        
        <form method="GET" action="">
            <input class="recherche" type="search" name="search" placeholder="Rechercher le nom d'un étudiant">
            <input type="text" name="action" value="RetirerEtu" hidden>
            <button type="submit" value="rechercher" hidden>
                <!-- <img alt="Bouton loupe - recherce" class="button" type="image" src="VIEWS\Images\LoupeRecherche.webp"> -->
            </button>
        </form>


        <div class="liste">
            <p>Résultats</p>
            <ul>

                <?php foreach ($etus as $etu): ?>
                    <li>
                        <p class="cliquable"onclick="window.location.href = 'mailto:someone@example.com'"><?= strtoupper(htmlspecialchars($etu['nom'])), " ", htmlspecialchars($etu['prenom']), " - ", htmlspecialchars($etu['mail']) ?></p>
                        <a href="index.php?action=RetirerEtu&id=<?= $etu['IdEtudiant'] ?>"onclick="return confirm('Voulez-vous vraiment retirer cet étudiant ?');" style="color:red">Retirer</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a href="index.php?action=AjouterEtu">Ajouter un étudiant</a>
    </main>

</body>
</html>