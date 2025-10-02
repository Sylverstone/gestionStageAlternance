<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/styleAnalyse.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Page Paramètre</title>
</head>
<body >

    <?php $nav  = true; include __DIR__ . "/../Template/nav.php"; ?>
    <div class="button">
        <form>
            <h2>Analyse des données</h2>
            <div class="top">
                <button id="openBUT2">BUT2</button>
                <button id="openBUT3">BUT3</button>
            </div>





            <!-- colorer les deux boutons en meme temps -->
            <!-- arrondir les coins du tableau -->




            <div id="BUT2" class="BUT2">
                <div class="content">
                    <button id="openProfBUT2">Professeurs</button>
                    <button id="openPromoBUT2">Promos</button>
                    <button id="openStageBUT2">Lieux de stage</button>
                </div>
            </div>





            <div id="BUT3" class="BUT3">
                <div class="content">
                    <button id="openProfBUT3">Professeurs</button>
                    <button id="openPromoBUT3">Promos</button>
                    <button id="openStageBUT3">Lieux de stage</button>
                </div>
            </div>



            <div id="ProfBUT2" class="ProfBUT2">
                <div class="content">
                    <table>
                        <tr>
                            <td>Professeurs</td>
                            <td>Moyenne Portfolio</td>
                            <td>Moyenne Stage</td>
                            <td>Moyenne Rapport</td>
                        </tr>
                    <?php foreach ($profBUT2 as $prof): ?>
                        <tr>
                            <td><?= htmlspecialchars($prof['Professeur']) ?></td>
                            <td><?= number_format($prof['MoyennePortfolio'], 2) ?></td>
                            <td><?= number_format($prof['MoyenneStage'], 2) ?></td>
                            <td><?= number_format($prof['MoyenneRapport'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div id="PromoBUT2" class="PromoBUT2">
                <div class="content">
                    <table>
                        <tr>
                            <td>Année</td>
                            <td>Moyenne Portfolio</td>
                            <td>Moyenne Stage</td>
                            <td>Moyenne Rapport</td>
                            <td>Moyenne Général</td>
                        </tr>
                    <?php foreach ($promBUT2 as $prom): ?>
                        <tr>
                            <td><?= htmlspecialchars($prom['Annee']) ?></td>
                            <td><?= number_format($prom['MoyennePortfolio'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneStage'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneRapport'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneGenerale'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div id="StageBUT2" class="StageBUT2">
                <div class="content">
                    <table>
                        <tr>
                            <td>Département</td>
                            <td>Nombre de stage</td>
                        </tr>
                    <?php foreach ($depBUT2 as $dep): ?>
                        <tr>
                            <td><?= htmlspecialchars($dep['Departement']) ?></td>
                            <td><?= $dep['NombreStages'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>






            <div id="ProfBUT3" class="ProfBUT3">
                <div class="content">
                    <table>
                        <tr>
                            <td>Professeurs</td>
                            <td>Moyenne Portfolio</td>
                            <td>Moyenne Stage</td>
                            <td>Moyenne Rapport</td>
                            <td>Moyenne Anglais</td>
                        </tr>
                    <?php foreach ($profBUT3 as $prof): ?>
                        <tr>
                            <td><?= htmlspecialchars($prof['Professeur']) ?></td>
                            <td><?= number_format($prof['MoyennePortfolio'], 2) ?></td>
                            <td><?= number_format($prof['MoyenneStage'], 2) ?></td>
                            <td><?= number_format($prof['MoyenneRapport'], 2) ?></td>
                            <td><?= number_format($prof['MoyenneAnglais'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div id="PromoBUT3" class="PromoBUT3">
                <div class="content">
                    <table>
                        <tr>
                            <td>Année</td>
                            <td>Moyenne Portfolio</td>
                            <td>Moyenne Stage</td>
                            <td>Moyenne Rapport</td>
                            <td>Moyenne Anglais</td>
                            <td>Moyenne Général</td>
                        </tr>
                    <?php foreach ($promBUT3 as $prom): ?>
                        <tr>
                            <td><?= htmlspecialchars($prom['Annee']) ?></td>
                            <td><?= number_format($prom['MoyennePortfolio'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneStage'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneRapport'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneAnglais'], 2) ?></td>
                            <td><?= number_format($prom['MoyenneGenerale'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>

            <div id="StageBUT3" class="StageBUT3">
                <div class="content">
                    <table>
                        <tr>
                            <td>Département</td>
                            <td>Nombre de stage</td>
                        </tr>
                    <?php foreach ($depBUT3 as $dep): ?>
                        <tr>
                            <td><?= htmlspecialchars($dep['Departement']) ?></td>
                            <td><?= $dep['NombreStages'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </table>
                </div>
            </div>



        </form>
    </div>

        <script src = "/SCRIPTS/JS/popupTableauAnalyse.js" defer></script>
</body>
</html>