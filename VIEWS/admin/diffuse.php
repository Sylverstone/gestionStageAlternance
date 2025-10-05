<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/_navAdmin.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/diffuse.css" >
    <title>gestion des diffusion</title>
</head>
    <body>
        <?php $nav = true; ?>
        <?php include __DIR__ . "/../Template/nav.php"; ?>
        <main>
            <section id="top-soutenances">
                <aside>
                    <h2>Les grilles en retard</h2>
                    <table id="soutenance-late">
                        <thead>
                            <tr>
                                <th>Candidat</th>
                                <th>Tuteur</th>
                                <th>Second</th>
                                <th>Fait le</th>
                            </tr>                        
                        </thead>
                        <tbody>
                            <?php foreach($PastSoutenanceSaisie as $key => &$value) :?>
                                <tr>
                                    <td><?=$value["candidat"]?></td>
                                    <td><?=$value["Tuteur"]?></td>
                                    <td><?=$value["Second"]?></td>
                                    <td><?=$value["date"]?></td>                                    
                                    <td>
                                        <?php if($value["Tuteur"] != $_SESSION["nom"]) : ?>
                                            <button class="action-btn alerter" mail="<?=$value["mail"]?>" tuteur="<?=$value['Tuteur']?>" etudiant="<?=$value["candidat"]?>" adminName="<?=$_SESSION["nom"]?>" role="<?=$_SESSION["role"]?>">Alerter</button>
                                        <?php else :?>
                                            Vous êtes en retard
                                        <?php endif; ?>
                                    </td>                                   
                                </tr>                                
                            <?php endforeach ; ?>
                        </tbody>
                    </table>
                </aside>
                <?php if(count($EvalWhoCanBeRemonte) > 0) : ?>
                    <aside>                    
                        <h2>Les grilles a remonter</h2>
                        <table id="soutenance-to-remonte">
                            <thead>
                                <tr>
                                    <th>Candidat</th>
                                    <th>Tuteur</th>
                                    <th>Second</th>
                                    <th>Note stage</th>
                                    <th>Note portfolio</th>
                                    <th>Note anglais</th>
                                </tr>                        
                            </thead>
                            <tbody>
                                <?php foreach($EvalWhoCanBeRemonte as $key => &$value) :?>
                                    <tr>
                                        <td><?=$value["candidat"]?></td>
                                        <td><?=$value["tuteur"]?></td>
                                        <td><?=$value["second"]?></td>
                                        <td><?=$value["noteStage"] . "/" . $value["noteMaxStage"]?></td>
                                        <td><?=$value["notePortfolio"] . "/" . $value["noteMaxPortfolio"]?></td>
                                        <td><?=$value["noteAnglais"] ? ($value["noteAnglais"] . "/" . $value["noteMaxAnglais"]) : "non"?></td>
                                        <td>
                                            <form method="POST">
                                                <input name="IdEvalPortfolio" value="<?=$value['IdEvalPortfolio']?>" hidden />
                                                <input name="IdEvalStage" value="<?=$value['IdEvalStage']?>" hidden />
                                                <input name="IdEvalAnglais" value="<?=$value['IdEvalAnglais']?>" hidden />
                                                <input name="submitAction" class="action-btn" type="submit" value="Remonter" />
                                            </form>
                                        </td>
                                    </tr>                                
                                <?php endforeach ; ?>
                            </tbody>
                        </table>      
                        <form method="POST">
                            <?php 
                            $i = 0;
                            foreach($EvalWhoCanBeRemonte as $key => &$value) : ?>
                                <input name="IdEvalPortfolio[<?=$i?>]" value="<?=$value['IdEvalPortfolio']?>" hidden />
                                <input name="IdEvalStage[<?=$i?>]" value="<?=$value['IdEvalStage']?>" hidden />
                                <input name="IdEvalAnglais[<?=$i?>]" value="<?=$value['IdEvalAnglais']?>" hidden />
                                <?php $i++; ?>
                            <?php endforeach; ?>
                            <input name="submitAction" class="action-btn" type="submit" value="Remonter tout" />
                        </form>              
                    </aside>
                <?php endif; ?>
            </section>
            <section id="bottom-soutenances">
                <h2>Les grilles remontées</h2>
                <table id="soutenance-finish">
                    <thead>
                            <tr>
                                <th>Candidat</th>
                                <th>Tuteur</th>
                                <th>Second</th>
                                <th>Note stage</th>
                                <th>Note portfolio</th>
                                <th>Note anglais</th>
                            </tr>                            
                    </thead>
                    <?php foreach($EvalWhoCanBeDiffuse as $key => &$value) :?>
                        <tr>
                            <td><?=$value["candidat"]?></td>
                            <td><?=$value["tuteur"]?></td>
                            <td><?=$value["second"]?></td>
                            <td><?=$value["noteStage"] . "/" . $value["noteMaxStage"]?></td>
                            <td><?=$value["notePortfolio"] . "/" . $value["noteMaxPortfolio"]?></td>
                            <td><?=$value["noteAnglais"] ? $value["noteAnglais"] . "/" . $value["noteMaxAnglais"] : "non"?></td>
                            <td>
                                <form method="POST">
                                    <input name="IdEtudiant" value="<?=$value['IdEtudiant']?>" hidden />
                                    <input name="submitAction" class="action-btn" type="submit" value="Diffuser" />
                                    <input name="submitAction" class="action-btn" type="submit" value="Télécharger" />
                                    <input name="submitAction" class="action-btn" type="submit" value="Débloquer" />
                                </form>
                            </td>
                        </tr>                        
                    <?php endforeach ; ?>
                </table>
                <form method="POST">
                    <?php
                    $i = 0;
                    foreach($EvalWhoCanBeDiffuse as $key => &$value) : ?>
                        <input name="IdEtudiant[<?=$i?>]" value="<?=$value['IdEtudiant']?>" hidden />
                    <?php endforeach; ?>
                    <input name="submitAction" class="action-btn" type="submit" value="Diffuser tout" />
                </form>                
            </section>
        </main>

        <section id="popup-container">
            <form id="popup" method="POST">
                <h2>Alerter l'enseignant</h2>
                <input name="mail" value="" hidden/>
                <input name="nom" value="" hidden />
                <div class="name-field">
                    <label for="nom">Mail à</label>
                    <input id="nom" name="nom2" type="text" value="Aucun" placeholder="nom enseinant" disabled />
                </div>
                <textarea name="message" rows="10" cols="40">Aucun text area</textarea>
                <input name="submitAction" class="action-btn" type="submit" onclick="return confirm('Vous confirmez l\'envoie du mail ?')" value="Envoyer" />
            </form>
        </section>

    </body>
    <script>

        const alerterBtns = document.querySelectorAll(".alerter");
        const popup = document.querySelector("#popup-container");
        
        window.onclick = e => {
            if(e.target === popup)
            {
                console.log("click")
                popup.style.display = "none";
            }
        }

        alerterBtns.forEach(btn => {
            if(!(btn instanceof HTMLButtonElement))
                return;

            btn.onclick = e => {
                e.preventDefault();
                const enseignantName = btn.getAttribute("tuteur");
                const etudiantName = btn.getAttribute("etudiant");
                const adminName = btn.getAttribute("adminName");
                const role = btn.getAttribute("role");
                const mail = btn.getAttribute("mail");

                const popup = document.querySelector("#popup-container");
                if(!(popup instanceof HTMLElement))
                    return;

                const DefaultMessage = `Bonjour Madame,Monsieur ${enseignantName}\n\nVous êtes en retard pour la saisie des notes de l'étudiant.e ${etudiantName}.\nMerci de remplir au plus vite celle-ci quand le pouvez ou de nous prévenir si vous avez un problème.\n\nBien à vous,\n${adminName} - ${role}`

                popup.style.display = "grid";
                popup.querySelector("[name=nom]").value = enseignantName;
                popup.querySelector("[name=nom2]").value = enseignantName;
                popup.querySelector("[name=message]").innerHTML = DefaultMessage;
                popup.querySelector("[name=mail]").value = mail;

            }
        })

        async function dowload_csv(id)
        {
            window.location.href="?action=getCSV&IdEtudiant=" + id;
        }

        function unblock(id)
        {
            window.location.href='?action=DebloqueGrille&IdEtudiant=' + id;
        }
    </script>
</html>