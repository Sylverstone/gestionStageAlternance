<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="VIEWS/CSS/planifierSoutenances.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Modifier Soutenance d'anglais</title>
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
            <div id="title">Modifier la soutenance d'anglais de <?=$candidat?></div>
            <form method="POST" class="form-grid">
                <div class="row">
                    <!-- Enseignant tuteur -->
                    <div class="cell">
                       <label> Enseignant :
                            <select name="Enseignant">
                                <?php foreach($professeur as $p): ?>
                                    <option value= <?=$p['Nom'] . $p['Prenom']?>> <?= $p['Nom'] .' '. $p['Prenom']?> </option>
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
                </div>
                <input type="hidden" value="Anglais" name="defenseType">
                <input type="hidden" name="IdEtudiant" value="<?= htmlspecialchars($_GET['idEtu'] ?? '') ?>">
                <input type="hidden" name ="IdEvalAnglais" value= <?= $info["IdAnglais"]?>>


                <div id="button">
                  <button type="submit" id="ajouter">Modifier</button>
                </div>
              </form>
             
        </section>
    </main>
</body>
</html>