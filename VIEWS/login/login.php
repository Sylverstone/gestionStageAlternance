<?php 
    require_once __DIR__ . "/../Template/error.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Connection</title>
    <link rel="stylesheet" href="/VIEWS/CSS/login.css">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css">
</head>
<body>
    
    <?php
        switch($errorCode)
        {
            case errorCode::WrongID:
                error("Votre identifiant n'est pas bon");
                break;
            case errorCode::WrongMDP:
                error("Votre mot de passe n'est pas bon");
                break;
            
            case errorCode::UnknowError:
                error("Une erreur inconnu a eu lieu !");
                break;
        } 
    ?>
    <main>
        <p id="titre-form">Centre d'authentification</p>

        <!-- On ne met pas d'action comme ça l'action se fait au même endroit, mais en method post, dans le UserController on joue sur ça pour savoir si faut afficher la page login, ou faire le traitement des données -->
        <form method="POST" autocomplete="on">
            <did id="mail-field">
                <input type="text" name="mail" id="mail" placeholder=" " autocomplete="username" value="<?=$mail?>" required>
                <label for="mail">Identifiant</label>
            </did>
            <div id="password-field">
                <input type="password" name="password" placeholder=" " autocomplete="current-password" id="password">
                <label for="password">Mot de passe</label>
                <aside id="password-icon">
                    <button type="button" role="button" onclick="toggleButton(this)">
                        <img src="VIEWS/Images/closedEye.svg" alt="Oeil fermé" id="closedEye"/>
                    </button>
                </aside>
            </div>
            <input type="submit" value = "Se connecter">
        </form>
    </main>
    <script src="SCRIPTS/JS/login.js"></script>
</body>
</html>
