<?php
    require_once "./Utils/remonte.php";
    require_once "./VIEWS/Template/error.php";
    require_once "./Utils/errorCode.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylesOutilsParametrageAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
    <title>Mot de passe</title>
</head>
<body>
    
    
    <?php $nav = true; include __DIR__ . "/../Template/nav.php"; ?>

    <main>
        <?php
                switch($code)
                {
                    case errorCode::sucess:
                        error("Le changement a été fait !","sucess");
                        break;
                    
                    case errorCode::UnknowError:
                        error("Une erreur inconnu a eu lieu !");
                        break;
                } 
        ?>   
        <h1>Paramètres</h1>

        <form>
            <button id="openMDP" type="button">Changer de Mot de Passe</button><br/>
            <button id="openEmail" type="button">Changer d'adresse Email</button>
        </form>

        <form method="POST">

            <aside class="button-field">
                <label>Remonté automatique</label>
                <label class="switch">
                    <input type="radio" id="ra" value="<?=ERemonte::RemonteAuto->value?>" name="remonte" <?=$params["remonteAuto"] ? "checked" : ""?>>
                    <span class="slider round"></span>
                </label>
            </aside>
            <aside class="button-field">
                <label>Remonté periodique</label>
                <label class="switch">
                    <input type="radio" id="rp" value="<?=ERemonte::RemontePeriodique->value?>" name="remonte" <?=$params["remontePeriodique"] ? "checked" : ""?>>
                    <span class="slider round"></span>
                </label>
            </aside>
            <aside class="button-field">
                <label>Remonté manuelle</label>
                <label class="switch">
                    <input type="radio" id="ra" value="<?=ERemonte::RemonteManuelle->value?>" name="remonte" <?=$params["remonteManuelle"] ? "checked" : ""?>>
                    <span class="slider round"></span>
                </label>
            </aside>
            <input class="submit" type="submit" value="Confirmer">
        </form>
    </main>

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
            <input type="password" id="CMDP" name="MDP" autocomplete="email" placeholder="Mot de passe" required><br/>
            <input type="email" id="Nmail" name="Nmail" autocomplete="email" placeholder="Nouveau mail" required><br />
            <input type="email" id="CNmail" name="CNmail" autocomplete="email" placeholder="Confirmer nouveau mail" required><br />
            <input type="submit" value = "Confirmer">
        </form>
    </div>
</div>

<script>

    const MDP = document.getElementById("MDP");
    const openMDP = document.getElementById("openMDP");
    const closeMDP = document.querySelector(".close-MDP");

    openMDP.addEventListener("click", (e) => {
        e.preventDefault();
        console.log("clic");
        MDP.style.display = "flex";
    });

    closeMDP.addEventListener("click", () => {
        MDP.style.display = "none";
    });

    window.addEventListener("click", (e) => {
        if (e.target === MDP) {
            MDP.style.display = "none";
        }
    });  

    const Email = document.getElementById("Email");
    const openEmail = document.getElementById("openEmail");
    const closeEmail = document.querySelector(".close-Email");

    openEmail.addEventListener("click", (e) => {
        e.preventDefault();
        console.log("clic");
        Email.style.display = "flex";
    });

    closeEmail.addEventListener("click", () => {
        Email.style.display = "none";
    });

    window.addEventListener("click", (e) => {
        if (e.target === Email) {
            Email.style.display = "none";
        }
    });  
</script>

</body>
</html>