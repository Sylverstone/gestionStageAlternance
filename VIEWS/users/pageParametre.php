<?php
    require_once __DIR__ . "/../../Utils/errorCode.php";
    require __DIR__ . "/../Template/error.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/stylePageParametre.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <title>Page Paramètre</title>
</head>
<body>


    
    <header>
        <?php include __DIR__ . "/../Template/nav.php"; ?>
    </header>

    <?php
        switch($errorCode)
        {
            case errorCode::DifferrentMdp:

                error("Le mot de passe de confirmation n'est pas le même que le nouveau!");
                break;

            case errorCode::WrongMDP:
                error("Le mot ne passe ne correspond pas");
                break;

            case errorCode::UnknowError:
                error("Une erreur inconnu a eu lieu !");
                break;


            case errorCode::sucess:
                error("Le changement a eu lieu !", "sucess");
                break;

        } 
    ?>
    
    <div class="button">
        <form>
            <h2>Paramètre</h2>
            <button id="openMDP" type="button">Changer de Mot de Passe</button><br />
            <button id="openEmail" type="button">Changer d'adresse Email</button>
        </form>
    </div>



    <div id="MDP" class="MDP">
        <div class="content">
            <span class="close-MDP">&times;</span>
            <p class="title"><strong>Changer de Mot de passe</strong></p> 
            <form method="POST">
                <input type="text" id="type1" name="type" value="1" hidden>
                <input type="password" id="AMDP" name="AMDP" autocomplete="new-password" placeholder="Ancien mot de passe" required><br />
                <input type="password" id="NMDP" name="NMDP" autocomplete="new-password" placeholder="Nouveau mot de passe" required><br />
                <input type="password" id="CNMDP" name="CNMDP" autocomplete="new-password" placeholder="Confirmer nouveau mot de passe" required><br />
                <input type="submit" value = "Confirmer">
            </form>
        </div>
    </div>


    <div id="Email" class="Email">
        <div class="content">
            <span class="close-Email">&times;</span>
            <p class="title"><strong>Changer d'adresse Email</strong></p> 
            <form method="POST">
                <input type="text" id="type2" name="type" value="2" hidden>
<<<<<<< HEAD
                <input type="email" id="CMDP" name="MDP" autocomplete="email" placeholder="Mot de passe" required><br/>
=======
                <input type="password" id="CMDP" name="MDP" autocomplete="email" placeholder="Mot de passe" required><br/>
>>>>>>> 7bb02d35d44cbee2a9e65b0330df55e6e1cba68e
                <input type="email" id="Nmail" name="Nmail" autocomplete="email" placeholder="Nouveau mail" required><br />
                <input type="email" id="CNmail" name="CNmail" autocomplete="email" placeholder="Confirmer nouveau mail" required><br />
                <input type="submit" value = "Confirmer">
            </form>
        </div>
    </div>


    <script src = "../../SCRIPTS/JS/popupParametre.js" defer></script>
</body>
</html>