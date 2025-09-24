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
            <div id="title">Ajouter une soutenance de stage</div>
                <form action="AjouterSoutenance" method="post">
                    <table>
                        <tr>
                        <!--Etudiant-->
                        <td><input type="text" placeholder="Nom étudiant" name="nomEtudiant"></td>
                        <td><input type="text" placeholder="Prénom étudiant" name="prenomEtudiant"></td>
                        <!--Entreprise-->
                        <td><input type="text" placeholder="Entreprise" name="nomEntreprise"></td>
                        <!--Enseignant tuteur-->
                        <td><input type="text" placeholder="Nom Enseignant tuteur" name="nomEnseignantTuteur"></td>
                        <td><input type="text" placeholder="Prénom enseignant tuteur" name="prenomEnseignantTuteur"></td>
                        <!--Second Enseignant-->
                        <td><input type="text" placeholder="Prénom second enseignant" name="prenomSecondEnseignant"></td>
                        <td><input type="text" placeholder="Nom second enseignant" name="nomSecondEnseignant"></td>
                        <!--Maître de stage-->
                        <td><input type="text" placeholder="Maître de stage" name="nomMaitreStageApp"></td>
                        <!--Date-->
                        <td><input type="date" name="date"></td>
                        <!--Heure-->
                        <td><input type="time" name="heure"></td>
                        <!--Salle-->
                        <td><input type="number" placeholder="Salle" name="IdSalle"></td>
                        </tr>
                        <!--Type de soutenance-->
                        <input type="hidden" value="stage" name="defenseType">
                    </table>
                        <br><div id="button"><button type="submit" id="ajouter">Ajouter</button></div>
                </form>
        </section>
    </main>
</body>
</html>