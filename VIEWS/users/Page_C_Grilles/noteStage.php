<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Évaluation de Stage</title>
    <link rel="stylesheet" href="/VIEWS/CSS/Page_C_Grilles/noteStage.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
</head>
<body>
    <header>
        <?php include __DIR__ . "/../../Template/nav.php"; ?>
    </header>

    <h1>Évaluation de Stage</h1>
    <div class="container">
        <div class="header">
            <div class="input-row">
                <span class="label">Entreprise</span>
                <input type="text" name="entreprise" placeholder="Entreprise" class="input-field">
            </div>
            <div class="input-row">
                <span class="label">Étudiant</span>
                <input type="text" name="etudiant" placeholder="Étudiant" class="input-field">
            </div>
            <div class="input-row">
                <span class="label">Enseignant tuteur</span>
                <input type="text" name="enseignant" placeholder="Enseignant tuteur" class="input-field">
            </div>
        </div>
        <div class="section">
            <div class="section-title">Évaluation du stage par l'entreprise</div>
            <div class="section-subtitle">UNIQUEMENT par l'enseignant responsable du suivi du stage</div>
            <div class="section-subtitle"><em>respecter l'évaluation qualitative de l'entreprise</em></div>
            <div class="note-box">Note …/10</div>
        </div>
        <div class="section">
            <div class="section-title">Évaluation du stage</div>
            <div class="section-subtitle">Fixée par les membres du jury.</div>
            <div class="section-subtitle"><em>À titre indicatif : ci-dessous les critères d'évaluation</em></div>

            <div class="criteria">
                <div class="criteria-title">Le niveau de travail demandé par l'entreprise était :</div>
                <table class="criteria-table">
                    <tr>
                        <td>Insuffisant</td>
                        <td>Très Facile</td>
                        <td>Facile</td>
                        <td>Classique</td>
                        <td>Difficile</td>
                        <td>Très difficile</td>
                    </tr>
                    <tr>
                        <td>0</td>
                        <td>1</td>
                        <td>2</td>
                        <td>3</td>
                        <td>4</td>
                        <td>5</td>
                    </tr>
                </table>
            </div>

            <div class="criteria">
                <div class="criteria-title">La qualité / quantité du travail fourni par le stagiaire était :</div>
                <table class="criteria-table">
                    <tr>
                        <td>Très Insuffisant</td>
                        <td>Insuffisant</td>
                        <td>Moyen</td>
                        <td>Bon</td>
                        <td>Très bon</td>
                        <td>Exceptionnel</td>
                    </tr>
                    <tr>
                        <td>0</td>
                        <td>1</td>
                        <td>2</td>
                        <td>3</td>
                        <td>4</td>
                        <td>5</td>
                    </tr>
                </table>
            </div>

            <div class="note-box">Note …/10</div>
        </div>
        <div class="section">
            <div class="section-title">Évaluation du rapport de stage</div>
            <div class="section-subtitle">UNIQUEMENT par l'enseignant responsable du suivi du stage</div>
            <div class="note-box">Note …/10</div>
        </div>
        <div class="section">
            <div class="section-title">Évaluation de la soutenance de stage</div>
            <div class="section-subtitle">Fixée par les membres du jury.</div>
            <div class="section-subtitle"><em>À titre indicatif : ci-dessous les critères d'évaluation</em></div>
            <div class="section-subtitle">Qualité des supports de présentation, de la présentation orale, le temps imposé, pertinence du contenu, réaction aux questions, ...</div>
            <div class="note-box">Note …/10</div>
        </div>
        <div class="final-note-section">
            <div class="final-note-title">Note finale</div>
            <div class="final-note-description">Somme des notes /2</div>
            <div class="final-note-description"><em>Somme des notes /1.5 si pas de note entreprise</em></div>
            <div class="final-note-box">
                <div class="final-note-label">Note de stage / 20</div>
            </div>
        </div>
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-title">Entreprise</div>
            </div>
            <div class="signature-box">
                <div class="signature-title">Enseignant Tuteur</div>
            </div>
            <div class="signature-box">
                <div class="signature-title">2nd enseignant du jury</div>
            </div>
        </div>

        <div class="signature-label">Signatures</div>
        <br>
        <br>  
    <div class="section">
    <div class="section-title">Commentaires</div>
    <textarea class="comment-textarea" placeholder="Ajoutez ici vos commentaires ou remarques sur le stage..."></textarea>
    <div class="comment-actions">
        <button class="accept-button">Accepter</button> 
</div>
</div>
</body>
</html>
