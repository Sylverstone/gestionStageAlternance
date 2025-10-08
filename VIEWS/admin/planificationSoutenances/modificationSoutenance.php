<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="VIEWS/CSS/planifierSoutenances.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Modifier Soutenance</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <!--tableau 
            <table>
            <tr>
                <th>Heure</th>
                <?php foreach($salleTest as $test): ?>
                    <th><?=$test ?></th>
                <?php endforeach?>
            </tr>
            <?php foreach ($result as $heure => $salles): ?>
                <tr>
                <td><?= htmlspecialchars($heure) ?></td>
                <?php foreach ($salleTest as $salle): ?>
                    <td>
                    <?php if (isset($salles[$salle])): 
                            $data = $salles[$salle]; ?>
                            <b><?= htmlspecialchars($data['etudiant']) ?></b><br>
                            <?= htmlspecialchars($data['enseignantTuteur']) ?><br>
                            <?= htmlspecialchars($data['enseignantSecond']) ?><br>
                            <i><?= htmlspecialchars($data['entreprise']) ?></i>
                <?php endif; ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
            </table>-->

            <!--formulaire -->
            <div id="title">Modifier la soutenance de stage de <?=$candidat?></div>
            <form method="POST" class="form-grid">
                <div class="row">
                    <!-- Enseignant tuteur -->
                    <div class="cell">
                        <label> Enseignant Tuteur : 
                            <select name="EnseignantTuteur">
                                <?php foreach($professeur as $p): ?>
                                        <option value= "<?=$p['Nom'] . $p['Prenom']?>" <?= ($info["EnseignantTuteur"] == $p['ID']) ? 'selected' : '' ?>> <?= $p['Nom'] .' '. $p['Prenom']?> </option>
                                <?php endforeach; ?>
                            </select> 
                        </label>   
                    </div>           
                    <!-- Second Enseignant -->
                    <div class="cell">
                        <label> Second Enseignant :
                            <select name="SecondEnseignant">
                                <?php foreach($professeur as $p): ?>
                                        <option value= "<?=$p['Nom'] . $p['Prenom']?>" <?= ($info["EnseignantSecond"] == $p['ID']) ? 'selected' : '' ?>> <?= $p['Nom'] .' '. $p['Prenom']?> </option>
                                <?php endforeach; ?>
                            </select>
                        </label>      
                    </div>
                </div>

                <div class="row">
                    <!-- Date -->
                    <div class="cell">
                        <input type="date" name="date" value= "<?= $info['date'] ?>">
                    </div>
                
                    <!-- Heure -->
                    <div class="cell">
                    <label> Heure de début <input type="time" value= "<?= $info["heure"] ?>" name="heure"></label>
                    </div>
                
                    <!-- Salle -->
                    <div class="cell">
                        <Label>Salle : 
                        <select name ="IdSalle">
                            <?php foreach($salle_p as $s): ?>
                                <option value= <?=$s['id']?> <?= ($info["IdSalle"] == $s['id']) ? 'selected' : '' ?>> <?= $s['id']?> </option>
                            <?php endforeach; ?>
                        </select>
                        </label>
                    </div>
                
                    <!-- Ligne 2 -->
                     <div class="cell">
                        <label><input type="checkbox" value= 1  name="confidentiel" <?= ($info["Confidentiel"]) ? 'checked' : '' ?>> Confidentiel ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value= 1   name="maitreStage" <?= ($info["PresenceMaitre"]) ? 'checked' : '' ?>> Presence du maitre de stage ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value= 1 onclick="changeAlternant(this)"  name="but3" <?= ($info["but3"]) ? 'checked' : '' ?>> Cocher si BUT3</label>
                    </div> 
                    <div class="cell">
                        <label><input type="checkbox" value= 1 id="alternant" name="alternanceBUT3" <?= ($info["Alternance"]) ? 'checked' : ''?> <?= ($info["but3"]) ? '' : 'disabled' ?> > Cocher si alternant</label>
                    </div>
              
                    <div class="cell">
                        <input type="text" value= <?=$info['Sujet']?> name="Sujet">
                    </div>
                </div>
                <div class="row">
                    <div class="cell">
                        <input type="text"   name="nomMaitreStageApp" value= <?= ($info['Sujet']) ?>>
                    </div>
                    <div class="cell">
                        <input type="text" value= <?=$info['EntrepriseNom']?> name="nomEntreprise">
                    </div>
                    <div class="cell">
                        <input type="text" value= <?=$info['EntrepriseVille']?> name="villeE">
                    </div>
                    <div class="cell">
                        <input type="number" value= <?= $info['EntrepriseCode'] ?> name="codePostal">
                    </div>
                </div>
              
                <input type="hidden" value="Stage" name="defenseType">
                <input type="hidden" name="IdEtudiant" value="<?= htmlspecialchars($_GET['idEtu'] ?? '') ?>">
                <input type="hidden" name ="IdEval" value= <?= $info["IdStage"]?>>
                <input type="hidden" name ="IdEntreprise" value= <?= $info["IdEntreprise"] ?>>

                <div id="button">
                  <button type="submit" id="ajouter">Modifier</button>
                </div>
              </form>
             
        </section>
    </main>
    <script>
        function changeAlternant(elt)
        {
            const value = elt.checked;
            console.log(value);
            const alternant = document.querySelector("#alternant");
            alternant.disabled = !(value === true)
            if(alternant.disabled)
                alternant.checked = false;
        }
    </script>
</body>
</html>