
<?php 
    require_once "./Utils/errorCode.php";
    require_once "./VIEWS/Template/error.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="VIEWS/CSS/planifierSoutenances.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
    <title>Ajout de soutenance Stage</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <?php
            switch($errorCode)
            {
                case errorCode::UnknowError:
                    error("Une erreur a eu lieu<br />L'un des enseignants est peut-être prit sur ce créneau, ou l'enseignant tuteur est le même que le second");
                    break;
            } 
        ?>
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
            </table>
             -->

            <!--formulaire -->
            <div id="title">Ajouter la soutenance de stage de <?=$candidat?></div>
            <form method="POST" class="form-grid">
                <input type="hidden" name="idEtudiant" value="<?=$id?>"/>
                <div class="row">
                    <!-- Enseignant tuteur -->
                    <div class="cell">
                        <label> Enseignant Tuteur : 
                            <select name="EnseignantTuteur">
                                <?php foreach($professeur as $p): ?>
                                    <option value= <?=$p['Nom'] . $p['Prenom']?> > <?= $p['Nom'] .' '. $p['Prenom']?> </option>
                                <?php endforeach; ?>
                            </select> 
                        </label>   
                    </div>           
                    <!-- Second Enseignant -->
                    <div class="cell">
                        <label> Second Enseignant :
                            <select name="SecondEnseignant">
                                <?php 
                                $i = 0;
                                foreach($professeur as $p): ?>
                                    <option value= <?=$p['Nom'] . $p['Prenom']?> <?=$i === 1 ? "selected" : ""?>> <?= $p['Nom'] .' '. $p['Prenom']?> </option>
                                    <?php $i++?>
                                <?php endforeach; ?>
                            </select>
                        </label>      
                    </div>
                </div>

                <div class="row">
                    <!-- Date -->
                    <div class="cell">
                        <input type="date" name="date">
                    </div>
                
                    <!-- Heure -->
                    <div class="cell">
                    <label> Heure de début <input type="time" placeholder="Heure de début" name="heure"></label>
                    </div>
                
                    <!-- Salle -->
                    <div class="cell">
                        <Label>Salle : 
                        <select name ="IdSalle">
                            <?php foreach($salle_p as $s): ?>
                                <option value= <?=$s['id']?>> <?= $s['id']?> </option>
                            <?php endforeach; ?>
                        </select>
                        </label>
                    </div>
                
                    <!-- Ligne 2 -->

                     <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="confidentiel"> Confidentiel ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="maitreStage"> Presence du maitre de stage ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value="false" onchange="changeAlternant(this)" name="but3" value="1"> Cocher si but3</label>
                    </div>
                    <div class="cell">
                        <label><input  id="alternant" type="checkbox" value="false" name="alternanceBUT3" disabled> Cocher si alternant</label>
                    </div>

         

                    <div class="cell">
                        <input type="text" placeholder="Sujet (non obligatoire)" name="sujet">
                    </div>
                </div>
                <div class="row">
                    <div class="cell">
                        <input type="text" placeholder="Maître de stage" name="nomMaitreStageApp">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Entreprise" name="nomEntreprise">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Ville" name="villeE">
                    </div>
                    <div class="cell">
                        <input type="number" placeholder="Code postal" name="codePostal">
                    </div>
                </div>
              
                <input type="hidden" value="Stage" name="defenseType">
                <input type="hidden" name="IdEtudiant" value="<?= htmlspecialchars($_GET['idEtu'] ?? '') ?>">
                <div id="button">
                  <button type="submit" id="ajouter">Ajouter</button>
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
    <!--<script>
        document.getElementsByClassName('form-grid').addEventListener('submit', function(event) {
            //les checkbox ne renvoient plus true ou null, mais true ou false
            document.getElementById('hiddenConf').value = document.getElementById('confidentiel').checked ? 1 : 0;
            document.getElementById('hiddenPres').value = document.getElementById('presenceMaitre').checked ? 1 : 0;
            document.getElementById('hiddenBUT').value = document.getElementById('BUT3ou2').checked ? 1 : 0;
            document.getElementById('hiddenAlt').value = document.getElementById('alternant').checked ? 1 : 0;
        });
    </script>-->
</body>
</html>