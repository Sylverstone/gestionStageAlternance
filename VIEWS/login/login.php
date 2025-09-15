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
            
            case errorCode::UnkonwError:
                error("Une erreur inconnu a eu lieu !");
                break;
        } 
    ?>

    <main>
        <p id="titre-form">Centre d'authentification</p>

        <!-- On ne met pas d'action comme ça l'action se fait au même endroit, mais en method post, dans le UserController on joue sur ça pour savoir si faut afficher la page login, ou faire le traitement des données -->
        <form method="POST">
            <did id="mail-field">
                <input type="text" name="mail" placeholder="Identifiant" autocomplete="username" value="<?=$mail?>" required>
            </did>
            <div id="password-field">
                <input type="password" name="mdp" placeholder="Mot de passe" autocomplete="current-password" id="password">
                <aside id="password-icon">
                    <button type="button" role="button" onclick="toggleButton(this)">
                        <img src="VIEWS/Images/closedEye.png" alt="Oeil fermé" id="closedEye"/>
                    </button>
                </aside>
            </div>
            <input type="submit" value = "Se connecter">
        </form>
    </main>
    <script>
        
        /** 
         * @param {HTMLButtonElement} button
        */
        function toggleButton(button)
        {
            const img = button.querySelector("img");
            if(!(img instanceof HTMLImageElement))
                return;

            const passwordInput = document.querySelector("#password");
            if(!(passwordInput instanceof HTMLInputElement))
                return;

            if(img.getAttribute("src") === "VIEWS/Images/closedEye.png")
            {
                passwordInput.type = "text";

                //Set les attribut de l'img
                img.setAttribute("src","VIEWS/Images/openEye.png");
                img.setAttribute("alt","Oeil ouvert");
                img.setAttribute("id","openEye");
            }
            else
            {
                passwordInput.type = "password";
                img.setAttribute("src","VIEWS/Images/closedEye.png");
                img.setAttribute("alt","Oeil fermé");
                img.setAttribute("id","closedEye");
            }
        }

    </script>
</body>
</html>
