<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/VIEWS/CSS/stylePageC.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <title>Présentation du portfolio</title>
</head>
<body>
    <header>
        <?php include __DIR__ . "/../Template/nav.php"; ?>
    </header>
    <h1><?= "Grile d'évaluation de " . strtolower($type) . " pour " . $candidat ?></h1>
    <div id="loading">
        <img src="/VIEWS/Images/spinner.svg" alt="Chargement.." />
    </div>
<div class="table-container">
    <form method="POST" action="?action=EnregistrerGrille">
        <table>
                
                <input type="hidden" name="idEtu" value="<?=htmlspecialchars($idEtu)?>" />
                <input type="hidden" name="idEval" value="<?=htmlspecialchars($idEval)?>" />
                <input type="hidden" name="type" value="<?=htmlspecialchars($type)?>"
                <?php $lastSection = ""; ?>
                <?php $iter = 0 ?>
                <?php foreach($Grille as $grille) : ?>
                    <?php if($lastSection == "") : ?>
                        <?php include __DIR__ . "/../Template/grille.php" ?>
                        <?php $lastSection = $grille["titre"] ?>
                    <?php elseif($lastSection != $grille["titre"]) : ?>
                        </tbody>
                        </table>
                        </section><br><br>
                        <?php include __DIR__ . "/../Template/grille.php" ?>
                        <?php $lastSection = $grille["titre"] ?>
                    <?php else: ?>
                        <?php include __DIR__ . "/../Template/tr2.php"?>
                        <?php if($iter == count($Grille) - 1) :?>
                            
                        <?php endif ?>
                    <?php endif; ?>
                    
                    <?php $iter++ ?>
                <?php endforeach; ?>
                                </tbody>
                                <!-- le total -->
                                <tr>
                                    <td colspan="2" class="total"><strong>TOTAL</strong></td>
                                    <?php 
                                        $noteTotal = $this->m_gridModel->getNoteTotal($type, $idEval)
                                    ?>
                                    <td><input type="number" name="total" readonly class="no-spinner" inputmode="none" placeholder="note" value="<?= $noteTotal ?>"> /<?= $this->m_gridModel->getNoteMax($Grille); ?></td>
                                </tr>
                            </table>
                        </table>
                        <br><br>
                
                <div class="section">
                    <?php
                        $commTemp = $this->m_gridModel->getCommentaire($type,$idEval);
                    ?>
                    <div class="section-title-1">Commentaires</div>
                    <?php
                        if ($canModif)
                            echo "<textarea class=\"comment-textarea\" placeholder=\"Ajoutez ici vos commentaires ou remarques sur le stage...\" name=\"commentaire\">".$commTemp."</textarea>";
                        else
                            echo "<textarea class=\"comment-textarea\" placeholder=\"Ajoutez ici vos commentaires ou remarques sur le stage...\" name=\"commentaire\" disabled>".$commTemp."</textarea>";
                        
                    ?>
                </div>

                <div class="button-row">
                    <?php
                        


                        if ($canModif)
                        {
                            $disabledSaved = ($this->m_gridModel->isSaved($idEval, $type) == 0) ? 'disabled="disabled"' : '';
                            if ($type == "STAGE")
                            {
                                if ($noteSout === null || $noteSout === null)
                                    $disabledSaved = 'disabled="disabled"';
                            }
                            echo '<button type="submit" name="submitAction" value="valider" onclick="return confirm(\'Voulez-vous vraiment valider les modifications ?\nVous ne pourrez pas les modifier plus tard.\');"' . $disabledSaved . '>Valider</button>';
                            echo '<button type="submit" name="submitAction" value="enregistrer" onclick="return confirm(\'Voulez-vous vraiment enregistrer les modifications ?\nVous pourrez les modifier plus tard.\');">Enregistrer</button>';
                        }
                        else
                        {
                            if (($type == "STAGE" || $type == "PORTFOLIO" || $type == "ANGLAIS") && $this->m_gridModel->isBloque($idEval, $type)== 1 )
                            {
                                echo '<button type="submit" name="submitAction" value="debloquer" onclick="return confirm(\'Voulez-vous vraiment debloquer cette évaluation ?\');">Débloquer l\'évaluation</button>';
                            }
                            if ($afficherRemonte==1)
                            {
                                $disabledValidee = ($this->m_gridModel->isRemontee($idEval, $type) == 1) ? 'disabled="disabled"' : '';
                                echo '<button type="submit" name="submitAction" value="remonter" onclick="return confirm(\'Voulez-vous vraiment valider les modifications ?\nVous ne pourrez pas les modifier plus tard.\');"' . $disabledValidee . '>Remonter les notes</button>';
                            }
                            echo "<button type=\"submit\" name=\"submitAction\" value=\"valider\" onclick=\"return confirm('Voulez-vous vraiment valider les modifications ?\nVous ne pourrez pas les modifier plus tard.\");\" disabled >Valider</button>";
                            echo "<button type=\"submit\" name=\"submitAction\" value=\"enregistrer\" onclick=\"return confirm('Voulez-vous vraiment enregistrer les modifications ?\nVous pourrez les modifier plus tard.\");\" disabled>Enregistrer</button>";

                        }
                    ?>
                </div>
    </form>

<script>
    const form = document.querySelector("form");
                        
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const button = e.submitter;
        console.log(button);
        const formData = new FormData(form);
        formData.set(button.getAttribute("name"), button.getAttribute("value"));
        const loading = document.querySelector("#loading");
        if(!(loading instanceof HTMLElement))
            return;

        loading.style.display = "block";
        await fetch(form.action, {
            method : "POST",
            body : formData
        });

        loading.style.display = "none";
        window.location.href = "?action=SoutenanceEtudiant";
    })

    const inputs = document.querySelectorAll("input[type=number]:not([name=total])");
    const totalField = document.querySelector("input[name=total]");
    function calculerTotal() 
    {
        let total = 0;
        inputs.forEach(input => 
        {
            if (input.value) total += parseFloat(input.value);
        });
        totalField.value = total.toFixed(2);
    }
    inputs.forEach(input => input.addEventListener("input", calculerTotal));


</script>


                                        
                                        



									





</body>
</html>