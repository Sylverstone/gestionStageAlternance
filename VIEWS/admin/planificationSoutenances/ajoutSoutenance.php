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
            <div id="title">Ajouter une soutenance de stage</div>
                <form method="post">
                    <table>
                        <tr>
                            <!--Etudiant-->
                            <td><input type="text" placeholder="Nom étudiant" name="nomEtudiant"></td>
                            <td><input type="text" placeholder="Prénom étudiant" name="prenomEtudiant"></td>
                            <!--Enseignant tuteur-->
                            <td><input type="text" placeholder="Nom Enseignant tuteur" name="nomEnseignantTuteur"></td>
                            <td><input type="text" placeholder="Prénom enseignant tuteur" name="prenomEnseignantTuteur"></td>
                            <!--Second Enseignant-->
                            <td><input type="text" placeholder="Nom second enseignant" name="nomSecondEnseignant"></td>
                            <td><input type="text" placeholder="Prénom second enseignant" name="prenomSecondEnseignant"></td>
                            <!--Date-->
                            <td><input type="date" name="date"></td>
                            <!--Heure-->
                            <td><input type="time" name="heure"></td>
                            <!--Salle-->
                            <td><input type="number" placeholder="Salle" name="IdSalle"></td>
                        </tr>
                        <tr>
                            <!--BUT3 ou 2 ?-->
                            <td><label>Cocher si BUT3, sinon BUT2</label><input type="checkbox" name="but3sinon2"></td>
                            <!--Alternant ?-->
                            <td><label>Cocher si alternant</label><input type="checkbox" name="alternanceBUT3"></td>
                            <!--Sujet-->
                            <td><input type="text" placeholder="Sujet" name="sujet"></td>
                            <!--Maître de stage-->
                            <td><input type="text" placeholder="Maître de stage" name="nomMaitreStageApp"></td>
                            <!--Entreprise-->
                            <td><input type="text" placeholder="Entreprise" name="nomEntreprise"></td>
                            <!--Ville Entreprise-->
                            <td><input type="text" placeholder="Ville" name="villeE"></td>
                            <!--code postal-->
                            <td><input type="number" placeholder="Code postal" name="codePostal"></td>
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