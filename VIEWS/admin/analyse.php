<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/stylePageAnalyse.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/shared.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">
    <title>Page Paramètre</title>
</head>
<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php"?>
    </header>

    <div class="button">
        <form>
            <h2>Analyse des données</h2>
            <div class="top">
                <button type="button" id="openBUT2">BUT2</button>
                <button type="button" id="openBUT3">BUT3</button>
            </div>

            <!-- colorer les deux boutons en meme temps -->
            <!-- arrondir lees coins du tableau -->
            <div id="BUT2" class="BUT2">
                <div class="content">
                    <button type="button" id="openProfBUT2">Professeurs</button>
                    <button type="button" id="openPromoBUT2">Promos</button>
                    <button type="button" id="openStageBUT2">Lieux de stage</button>
                </div>
            </div>

            <div id="BUT3" class="BUT3">
                <div class="content">
                    <button type="button" id="openProfBUT3">Professeurs</button>
                    <button type="button" id="openPromoBUT3">Promos</button>
                    <button type="button" id="openStageBUT3">Lieux de stage</button>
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
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                         <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                         <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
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
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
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
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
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
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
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
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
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
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>
                </div>
            </div>



        </form>
    </div>

        <script src = "../../SCRIPTS/JS/popupTableauAnalyse.js" defer></script>
</body>
</html>