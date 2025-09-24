<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Soutenance de stage ou d'alternance</title>
</head>
<body>
  <header>
    <div class="navbar">
      <a href="#">
        <img src="maison-blanc.png" alt="logo de maison" class="home-icone">
      </a>
      <div class="nav-right">
        <span class="prof-name">Nom du prof</span>
      </div>
    </div>
  </header> 
  <h1>Soutenance de stage ou d'alternance</h1>
  <div class="table-container">
    <form>
    <table>
      <thead>
        <tr>
        <th colspan="3" class="section-title">CONTENU (5 pts)</th>
      </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>Contexte et missions</strong></td>
          <td>Présentation claire de l’entreprise et de son secteur d’activité, des enjeux de la structure, et des missions confiées ainsi que de l’utilité du travail réalisé pour l’entreprise.</td>
          <td><input type="number" name="contexte" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
        </tr>
        <tr>
          <td><strong>Choix du point technique et complexité</strong></td>
          <td>Le point technique présenté est pertinent, bien expliqué, avec un bon niveau de complexité.</td>
          <td><input type="number" name="technique" min="0" max="2" step="0.1" placeholder="note"> /2</td>
        </tr>
        <tr>
          <td><strong>Maîtrise du langage professionnel</strong></td>
          <td>L’étudiant utilise un vocabulaire professionnel précis, adapté au domaine d’activité. Il montre qu’il comprend ce qu’il dit et qu’il maîtrise la thématique abordée. Il sait vulgariser les concepts techniques pour un public non expert. Il sait approfondir son propos face à un public expert.</td>
          <td><input type="number" name="langage" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
        </tr>
        <tr>
          <td><strong>Qualité de la démonstration</strong></td>
          <td>La démonstration doit porter sur un livrable finalisé ou un outil utilisé durant le stage. Elle est en lien avec les missions présentées. Les explications sont claires pendant la manipulation. Le discours est accessible, vulgarisé et appuyé d’exemples concrets. La démonstration est intégrée avec fluidité dans la présentation.</td>
          <td><input type="number" name="demo" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
        </tr>
        <tr>
          <td><strong>Développement des compétences et PPP</strong></td>
          <td>La conclusion permet l’identification des compétences techniques et humaines acquises. L’étudiant fait le lien avec son projet professionnel. Une conclusion improvisée sera pénalisée.</td>
          <td><input type="number" name="ppp" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
        </tr>
         </tbody>
  </table>
<br>
<br>
  <table class="evaluation">
    <thead>
        <tr>
        <th colspan="3" class="section-title">FORME (5 pts)</th>
      </tr>
        <tr>
          <td><strong>Qualité du support visuel</strong></td>
          <td>Diapositives lisibles, structurées, illustrées (graphiques, images, schémas légendés), sans surcharge. Cohérence visuelle. Pas de fautes récurrentes ou grossières. Aucun texte seul. La diapo conclusion est structurée.</td>
          <td><input type="number" name="supportVisuel" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
        </tr>
        <tr>
          <td><strong>Exploitation du support</strong></td>
          <td>Le support est utilisé pour illustrer activement les propos (pas un simple décor ni une lecture de texte).</td>
          <td><input type="number" name="exploitation" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
        </tr>
        <tr>
          <td><strong>Communication orale</strong></td>
          <td>Expression fluide, rythme, voix posée, regard, gestuelle, gestion du temps, langage soutenu. Pas d’expression ou de mot familiers.</td>
          <td><input type="number" name="orale" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
        </tr>
        <tr>
          <td><strong>Attitude et maturité</strong></td>
          <td>Posture professionnelle, écoute active, capacité à accueillir les remarques pendant les questions.</td>
          <td><input type="number" name="attitude" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
        </tr>
        <tr>
          <td colspan="2" class="total"><strong>TOTAL</strong></td>
          <td><input type="number" name="total" readonly class="no-spinner" inputmode="none" placeholder="note"> /10</td>
        </tr>
      </tbody>
    </table>
    <div class="button-row">
      <button type="button">Valider</button>
          <button type="submit">Enregistrer</button>
        </div>
        <br>
        <div class="section">
    <div class="section-title-1">Commentaires</div>
    <textarea class="comment-textarea" placeholder="Ajoutez ici vos commentaires ou remarques sur le stage..."></textarea>
    <div class="comment-actions">
        <button type="button" class="accept-button">Accepter</button> 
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