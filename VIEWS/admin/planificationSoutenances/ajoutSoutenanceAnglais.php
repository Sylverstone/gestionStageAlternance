<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="VIEWS/CSS/planifierSoutenances.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Ajout de soutenance</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <section>
            <div id="title">Ajouter une soutenance d'anglais</div>
            <form method="post" class="form-grid">
                <div class="row">
                    <!-- Étudiant -->
                    <div class="cell">
                        <input type="text" placeholder="Nom étudiant" name="nomEtudiant">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Prénom étudiant" name="prenomEtudiant">
                    </div>
                
                    <!-- Enseignant tuteur -->
                    <div class="cell">
                        <input type="text" placeholder="Nom Enseignant" name="nomEnseignantTuteur">
                    </div>
                    <div class="cell">
                        <input type="text" placeholder="Prénom enseignant" name="prenomEnseignantTuteur">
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
                        <input type="number" placeholder="Salle" name="IdSalle">
                    </div>
                </div>
              
                <input type="hidden" value="anglais" name="defenseType">
              
                <div id="button">
                  <button type="submit" id="ajouter">Ajouter</button>
                </div>
              </form>
        </section>
    </main>
</body>
</html>