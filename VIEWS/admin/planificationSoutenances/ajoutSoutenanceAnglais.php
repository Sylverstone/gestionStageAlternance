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
    <title>Ajout de soutenance Anglais</title>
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
                    error("Une erreur a eu lieu.<br/> L'un des enseignants est peut-être prit sur ce créneau, ou l'enseignant tuteur est le même que le second");
                    break;
            } 
        ?>
        <section>
            <div id="title">Ajouter la soutenance d'anglais de <?=$candidat?></div>
            <form method="post" class="form-grid">
                <input type="hidden" name="idEtudiant" value="<?=$id?>"/>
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
                        <input type="date" name="date">
                    </div>
                
                    <!-- Heure -->
                    <div class="cell">
                        <input type="time" name="heure">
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
                </div>
              
                <input type="hidden" value="Anglais" name="defenseType">
                <input type="hidden" name="IdEtudiant" value="<?= htmlspecialchars($_GET['idEtu'] ?? '') ?>">
                <div id="button">
                  <button type="submit" id="ajouter">Ajouter</button>
                </div>
              </form>
        </section>
    </main>
</body>
</html>