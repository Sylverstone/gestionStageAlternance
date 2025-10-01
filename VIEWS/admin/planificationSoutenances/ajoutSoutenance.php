<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="VIEWS/CSS/planifierSoutenances.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Ajout de soutenance Stage</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <table>
            <tr>
                <th>Heure</th>
                <!--faire un foreach-->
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
            <div id="title">Ajouter une soutenance de stage</div>
            <form method="POST" class="form-grid">
                <div class="row">
                    <!-- Étudiant -->
                    <!--<div class="cell">
                        <input type="text" placeholder="Nom étudiant" name="nomEtudiant" value = >
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Prénom étudiant" name="prenomEtudiant">
                    </div>-->
                
                    <!-- Enseignant tuteur -->
                    <div class="cell">
                        <input type="text" placeholder="Nom Enseignant tuteur" name="nomEnseignantTuteur">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Prénom enseignant tuteur" name="prenomEnseignantTuteur">
                    </div>
                
                    <!-- Second Enseignant -->
                    <div class="cell">
                        <input type="text" placeholder="Nom second enseignant" name="nomSecondEnseignant">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Prénom second enseignant" name="prenomSecondEnseignant">
                    </div>
                </div>

                <div class="row">
                    <!-- Date -->
                    <div class="cell">
                        <input type="date" name="date">
                    </div>
                
                    <!-- Heure -->
                    <div class="cell">
                     <select name="heure">
                            <option value= 08 30>8h30</option>
                            <option value= 9 30>9h30</option>
                            <option value= 10 30>10h30</option>
                            <option value= 11 30>11h30</option>
                            <option value= 14>14h</option>
                            <option value= 15>15h</option>
                            <option value= 16>16h</option>
                            <option value= 17>17h</option>
                    </select>
                        <!--test-->
                    </div>
                
                    <!-- Salle -->
                    <div class="cell">
                        <input type="number" placeholder="Salle" name="IdSalle">
                    </div>
                
                    <!-- Ligne 2 -->

                     <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="confidentiel"> Confidentiel ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="maitreStage"> Presence du maitre de stage ?</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="but3sinon2"> Cocher si BUT3, sinon BUT2</label>
                    </div>
                    <div class="cell">
                        <label><input type="checkbox" value="false" onchange="this.value=this.checked" name="alternanceBUT3"> Cocher si alternant</label>

                    </div>
                
                    <div class="cell">
                        <input type="text" placeholder="Sujet" name="sujet">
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
              
                <input type="hidden" value="stage" name="defenseType">
                <input type="hidden" name="IdEtudiant" value="<?= htmlspecialchars($_GET['idEtu'] ?? '') ?>">
                <div id="button">
                  <button type="submit" id="ajouter">Ajouter</button>
                </div>
              </form>
             
        </section>
    </main>
    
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