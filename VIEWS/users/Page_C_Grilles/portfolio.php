<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/VIEWS/CSS/Page_C_Grilles/portfolio.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <title>Présentation du portfolio</title>
</head>
<body>
    <header>
        <?php include __DIR__ . "/../../Template/nav.php"; ?>
    </header>

    <h1>Présentation du portfolio</h1>
    <div class="table-container">
    <form>
      <table>
        <thead>
        <tr>
          <th>Critères d’évaluation</th>
          <th>Descriptif</th>
          <th>Points</th>
        </tr>
        </thead>
      <tbody>
        <tr>
          <td><strong>Introduction du portfolio<br>(1 min max)</strong></td>
          <td>Présentation claire de l’organisation générale du portfolio (page, d’accueil, catégories, navigation, types de contenus). Explication du lien entre la construction du portfolio et le projet personnel et professionnel de l’étudiant (PPP).</td>
          <td><input type="number" name="intro" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Qualité et pertinence du portfolio</strong></td>
          <td>Utilisation de visuels pertinents (captures, vidéos, schémas…). Mise en page lisible, hiérarchie claire de l’information, design cohérent avec le projet professionnel.</td>
          <td><input type="number" name="qualite" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Présentation d’un projet spécifique<br>(4 min max)</strong></td>
          <td>Contexte, objectifs, étapes du projet et outils utilisés expliqués de manière synthétique et structurée.</td>
          <td><input type="number" name="projet" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Mise en valeur des compétences</strong></td>
          <td>Capacité à identifier, illustrer et articuler les compétences développées (techniques et humaines), avec un lien explicite au PPP.</td>
          <td><input type="number" name="competences" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Approche réflexive</strong></td>
          <td>Capacité à porter un regard critique sur son expérience : difficultés rencontrées, solutions apportées, leçons tirées.</td>
          <td><input type="number" name="reflexive" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Communication orale</strong></td>
          <td>Posture, gestion du temps, articulation, regard, gestuelle. L’étudiant capte l’attention du jury.</td>
          <td><input type="number" name="orale" min="0" max="3" step="0.1"> /3</td>
        </tr>
        <tr>
          <td><strong>Appui du support pour la mise en valeur</strong></td>
          <td>L’étudiant s’appuie habilement sur son portfolio pour illustrer son propos.</td>
          <td><input type="number" name="support" min="0" max="2" step="0.1"> /2</td>
        </tr>
        <tr>
          <td><strong>BONUS</strong></td>
          <td>Originalité de la présentation ou difficulté dans la réalisation du portfolio</td>
          <td><input type="number" name="bonus" min="0" max="2" step="0.1"> +</td>
        </tr>
        <tr>
          <td colspan="2" class="total"><strong>TOTAL</strong></td>
          <td><input type="number" name="total" readonly class="no-spinner"> /20</td>
        </tr>
      </tbody>
    </table>
    <div class="button-row">
      <button type="button">Valider</button>
      <button type="submit">Enregistrer</button>
    </div>
      <br>
      <div class="section">
    <div class="section-title">Commentaires</div>
    <textarea class="comment-textarea" placeholder="Ajoutez ici vos commentaires ou remarques sur le stage..."></textarea>
    <div class="comment-actions">
        <button class="accept-button">Accepter</button> 
</div>
      </form>
    </div>
    
  <script>
    const inputs = document.querySelectorAll("input[type=number]:not([name=total])");
    const totalField = document.querySelector("input[name=total]");
    function calculerTotal() {
      let total = 0;
      inputs.forEach(input => {
        if (input.value) total += parseFloat(input.value);
      });
      totalField.value = total.toFixed(2);
    }
    inputs.forEach(input => input.addEventListener("input", calculerTotal));
  </script>
</body>
</html>