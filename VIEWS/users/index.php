<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="VIEWS/CSS/style.css">
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="VIEWS/CSS/stylePageAccueil.css">
    <title>Document</title>
</head>
<body>
    <header>
        <a href="#"><img src="../Images/maison-blanc.png" alt="logo de maison" class="home-icone"></a>
        <span class="prof-name">Nom du prof</span></br>
        <div class = "mid-fix">
            <a href="#pS" class="mini-link">Les prochaines soutenances</a>
            <a href="#Sp" class="mini-link">Les soutenances passées</a>
        </div>
    </header>




    <div class="tempo">
        <h2 id = "pS">Les prochaines soutenances</h2>


    <!-- Bouton popup légende -->
        <div class="link">
            <span><a href="#" id="openPopup">Voir détails des couleurs</a></span>
            <span><a href="#" id="openFiltre"><img src="../Images/filtre.png" alt="logo de filtre" class="filtre-button"></a></span>
        </div>
    </div>
    <div id="popup" class="popup">
        <div class="popup-content">
            <span class="close-btn">&times;</span>

        
            <h3>Les prochaines soutenances</h3>
            <table>
                <tbody>
                    <tr>
                        <td class="cell-green">Second Enseignant</td>
                        <td class="cell-lightblue">BUT3 Stage</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td class="cell-green">Second Enseignant</td>
                        <td class="cell-blue">BUT3 ALTERNANT</td>
                        <td class="text-red">Confidentiel</td>
                    </tr>
                    <tr>
                        <td class="cell-yellow">Enseignant TUTEUR</td>
                        <td class="cell-green">BUT2</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            
            <h3>Les soutenances passées</h3>
            <table>
                <tbody>
                    <tr>
                        <td class="cell-green">Second Enseignant</td>
                        <td class="cell-lightblue">BUT3 Stage</td>
                        <td class="cell-orange">Notes diffusées</td>
                    </tr>
                    <tr>
                        <td class="cell-green">Second Enseignant</td>
                        <td class="cell-blue">BUT3 ALTERNANT</td>
                        <td class="text-blue">Notes remontées</td>
                    </tr>
                    <tr>
                        <td class="cell-yellow">Enseignant TUTEUR</td>
                        <td class="cell-green">BUT2</td>
                        <td class="cell-green-light">Grille validée</td>
                    </tr>
                    <tr>
                        <td class="cell-green">Second Enseignant</td>
                        <td class="cell-green">BUT2</td>
                        <td class="text-red">Saisie en cours<br><b>A VALIDER</b></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    



    <table>
            <tr>
                <td>Nom étudiant</td>
                <td>Type de soutenance</td>
                <td>Date</td>
                <td>Heure</td>
                <td>Salle</td>                    
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
    </table>


    <div class="tempo">
        <h2 id = "Sp">Les soutenances passées</h2>
        <div class="link">
                <span><a href="#" id="openPopup">Voir détails des couleurs</a></span>
                <span><a href="#" id="openFiltre"><img src="../Images/filtre.png" alt="logo de filtre" class="filtre-button"></a></span>
        </div>
    </div>



    <div id="filtre" class="filtre">
        <div class="filtre-content">
            <span class="close-filtre">&times;</span>

            <p class="filtre-title"><strong>Filtres</strong></p>

            <form method="POST">
                <div class="filtre-checkbox">
                    <input type="checkbox" name="portfolio" values="portfolio">
                    <label for="portfolio">Portfolio</label>
                    <input type="checkbox" name="stage" values="stage">
                    <label for="stage">Stage</label>
                    <input type="checkbox" name="anglais" values="anglais">
                    <label for="anglais">Anglais</label></br>
                    <input type="checkbox" name="3Annee" values="3Annee">
                    <label for="3Annee">3<sup>e</sup> année</label>
                    <input type="checkbox" name="2Annee" values="2Annee">
                    <label for="2Annee">2<sup>e</sup> année</label></br>
                    <input type="checkbox" name="PCV" values="PCV">
                    <label for="PCV">Passé et à compléter ou valider</label></br>
                </div>
                <div class="filtre-bottom">
                    <input type="text" id="recherche" name="recherche" placeholder="Rechercher par nom"></br>
                    <input type="submit" value = "Confirmer">
                </div>
            </form>
        </div>
    </div>



        <table>
            <tr>
                <td>Nom étudiant</td>
                <td>Type de soutenance</td>
                <td>Statut évaluation</td>
                <td>Date</td>
                <td>Heure</td>                    
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
            <tr>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
                <td>php</td>
            </tr>
        </table>

        
        <script src = "../../SCRIPTS/JS/popup.js" defer></script>
</body>
</html>