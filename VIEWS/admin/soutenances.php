<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="/VIEWS/CSS/style.css">
        <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    </head>
    <body>
        <main>

            <form action="index.php" method="GET">
                <input id="action" value="Soutenances" name="action" hidden>
                <select id="filter" name="filter">
                    <option value="date">date</option>
                    <option value="enseignant">enseignant</option>
                    <option value="candidat">candidat</option>
                </select>
                <select id="arr" name="arr">
                    <option value="d_">Ordre décroissant</option>
                    <option value="">Ordre croissant</option>
                </select>
                <input type="submit" value="Appliquer les filtres">
            </form>

            <p class="details-link"><a href="#" id="openPopup">Voir détails des couleurs</a></p>
            <section>
                <table class="student-table">
                    <?php foreach($soutenances as $soutenance) : ?>
                        <?php include __DIR__ . "/Utils/affichageGrille.php"?>
                    <?php endforeach ?>
                </table>
            </section>
        </main>
        <?php include __DIR__ . "/../Template/popup_detail_couleur.html" ?>
    </body>
    <script src="/SCRIPTS/JS/popup.js" type="module"></script>
</html>