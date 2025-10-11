<?php
    require_once "./Utils/errorCode.php";
    require_once "./VIEWS/Template/error.php";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="VIEWS/CSS/nav.css">
        <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
        <link rel="stylesheet" href="VIEWS/CSS/entreprise.css">
        <link rel="stylesheet" href="VIEWS/CSS/shared.css">
        <title>Gestion des entreprises</title>
    </head>
    <body>
        <header>
            <?php $nav = true ;?>
            <?php include __DIR__ . "/../../Template/nav.php" ; ?>
        </header>
        <?php
            switch($errorCode)
            {
                case errorCode::sucess:
                    error("L'action a été appliquée !","sucess");
                    break;

                case errorCode::EntrepriseAlreadyExist:
                    error("L'entreprise $nomEntreprise existe déjà");
                    break;
                
                case errorCode::UnknowError:
                    error("Une erreur inconnu a eu lieu !");
                    break;
            } 
        ?>
        <main>
            <a id="addEntreprise" >Ajouter une entreprise</a>
            <section id="entreprise-container">
                <?php foreach($entreprises as $entreprise) : ?>
                    <div>
                        <p><?=$entreprise["nom"]?></p>
                        <!--<aside class="button-field">
                            <button class="action-btn Supprimer" <?=$entreprise["used"] ? "disabled" : ""?>>Supprimer</button>
                            <button class="action-btn modifier">modifier</button>
                        </aside>-->
                        <form method="POST">
                            <input type="hidden" name="id" value="<?=$entreprise["IdEntreprise"]?>">

                            <input type="submit" onclick="return confirm('Vous confirmez la suppression de l\'entreprise <?=$entreprise["nom"]?> ?')" class="action-btn" <?=$entreprise["used"] ? "disabled" : ""?>
                            name="submitAction" value="Supprimer">

                            <input type="button" class="action-btn" value="Modifier">
                        </form>
                    </div>
                <?php endforeach ?>
            </section>
        </main>

        <section id="popup-container">

            <form id="ajouterEntreprise" method="POST">
                <span class="close-button">&times;</span>
                <h2>Ajouter une entreprise</h2>
                <div class="name-field">
                    <label for="nom">Nom</label>
                    <input id="nom" name="nom" type="text"  placeholder="Mediahouse" required/>
                </div>
                <div class="ville-field">
                    <label for="ville">Ville</label>
                    <input id="ville" name="ville" type="text" placeholder="Le moule" required />
                </div>
                <div class="codePostal-field">
                    <label for="codePostal">Code postal</label>
                    <input id="codePostal" name="codePostal" type="number"  placeholder="97160" min="0" required/>
                </div>
                <input name="submitAction" class="action-btn" type="submit" onclick="return confirm('Vous confirmez l\'ajout de l\'entreprise ?')" value="Ajouter l'entreprise" />
            </form>

            <form id="modifierEntreprise" method="POST">
                <span class="close-button">&times;</span>
                <h2>Modifier une entreprise</h2>
                <select id="entreprise" name="entreprise">
                    <?php foreach($entreprises as $entreprise) : ?>
                        <option value="<?=$entreprise["IdEntreprise"]?>"><?=$entreprise["nom"]?></option>    
                    <?php endforeach ; ?>
                </select>
                <aside>
                    <div class="name-field">
                        <label for="nom">Nom</label>
                        <input id="nom" name="nom" type="text"  placeholder="Mediahouse"
                        value="<?=$entreprises[0]["nom"]?>" required/>
                    </div>
                    <div class="ville-field">
                        <label for="ville">Ville</label>
                        <input id="ville" name="ville" type="text" placeholder="Le moule" 
                        value="<?=$entreprises[0]["villeE"]?>" required/>
                    </div>
                    <div class="codePostal-field">
                        <label for="codePostal">Code postal</label>
                        <input id="codePostal" name="codePostal" type="number"  placeholder="97160" min="0" 
                        value="<?=$entreprises[0]["codePostal"]?>"
                        required/>
                    </div>
                </aside>
                <input name="submitAction" class="action-btn" type="submit" onclick="return confirm('Vous confirmez la modification de l\'entreprise ?')" value="Modifier l'entreprise" />
            </form>
        </section>

    </body>
    <script>
        const popup = document.querySelector("#popup-container");
        const addForm = document.getElementById("ajouterEntreprise");

        const modifyForm = document.getElementById("modifierEntreprise");

        const entrepriseSelector = document.getElementById("entreprise");
        
        const entrepriseContainer = document.querySelector("#entreprise-container");

        const divs = entrepriseContainer.querySelectorAll("div");

        divs.forEach(div => {
            if(!(div instanceof HTMLDivElement))
                return console.log("return",div);


            console.log("here");
            const form = div.querySelector("form");

            console.log(form);
            if(!(form instanceof HTMLFormElement))
                return;

            console.log("heree");
            const buttonModify = form.querySelector("[type=button]");

            const hiddenInput = form.querySelector("[type=hidden]");

            const IdEntreprise = hiddenInput.value;
            
            console.log(buttonModify);
            if(!(buttonModify instanceof HTMLInputElement))
                return;

            console.log("hereee");

            buttonModify.onclick = async(e) => {
                console.log("click");
                document.getElementById("entreprise").value = IdEntreprise;
                popup.style.display = "grid";
                modifyForm.style.display = "flex";

                const res = await fetch("?action=reloadForm&id=" + IdEntreprise);

                const html = await res.text();

                    
                document.querySelector("#modifierEntreprise aside").innerHTML = html;
            }
        })
        
        entrepriseSelector.addEventListener("change", async function(e){
            const that = e.currentTarget;
            console.log(that.value);

            const res = await fetch("?action=reloadForm&id=" + that.value);

            const html = await res.text();

            document.querySelector("#modifierEntreprise aside").innerHTML = html;
        })

        window.onclick = e => {
            if(e.target === popup)
            {
                console.log("click")
                popup.style.display = "none";
                addForm.style.display = "none";
                modifyForm.style.display = "none";
            }
        } 

        document.getElementById("addEntreprise").onclick = function(ev){
            popup.style.display = "grid";
            addForm.style.display = "flex";
        }

        const btnClose = document.querySelectorAll("[class^=close-]");

        btnClose.forEach(elt => {
            elt.onclick = () => {
                console.log("click")
                popup.style.display = "none";
                addForm.style.display = "none";
                modifyForm.style.display = "none";
            }
        })

    </script>
</html>