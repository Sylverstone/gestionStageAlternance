<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Rapport de stage ou d'alternance</title>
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
  <h1>Rapport de stage ou d'alternance</h1>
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
            <td><strong>Pertinence de l’introduction et de la conclusion</strong></td>
            <td>Contexte bien posé, objectifs clairs, cheminement annoncé. Conclusion synthétique, bilan et ouverture professionnelle.</td>
            <td><input type="number" name="contexte" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
          </tr>
          <tr>
            <td><strong>Présentation du contexte professionnel</strong></td>
            <td>Entreprise bien décrite (structure, organisation, équipe, missions). Place de l’étudiant clairement identifiée.</td>
            <td><input type="number" name="technique" min="0" max="2" step="0.1" placeholder="note"> /2</td>
          </tr>
          <tr>
            <td><strong>Qualité de l’analyse expérimentale</strong></td>
            <td>Présentation claire des missions, structuration en partie générale et technique. Problèmes identifiés et solutions argumentées.</td>
            <td><input type="number" name="langage" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
          </tr>
          <tr>
            <td><strong>Développement des compétences et PPP</strong></td>
            <td>Compétences techniques et humaines identifiées. Lien explicite avec le projet personnel et professionnel.</td>
            <td><input type="number" name="demo" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
          </tr>
          <tr>
            <td><strong>Utilisation de procédés graphiques et sources pertinentes</strong></td>
            <td>Qualité des procédés graphiques utilisés (captures d’écran, schémas, images, photos) et pertinence de l’explication associée. Présence d’au moins 10 sources de qualité (ouvrages de référence, articles scientifiques, sources spécialisées). Bibliographie structurée et correctement référencée.</td>
            <td><input type="number" name="ppp" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
          </tr>
        </tbody>
      </table>
      <br>
      <br>
      <table>
        <thead>
            <tr>
            	<th colspan="3" class="section-title">FORME (5 pts)</th>
          	</tr>
				</thead>
            <tr>
              <td><strong>Respect de la structure demandée</strong></td>
              <td>Présence de tous les éléments attendus : couverture, page de garde, sommaire, tables des illustrations, pagination, remerciements, illustrations légendées, bibliographie, annexes.</td>
              <td><input type="number" name="supportVisuel" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
            </tr>
            <tr>
              <td><strong>Clarté de la mise en page</strong></td>
              <td>Titres hiérarchisés, alinéas, texte justifié, présentation agréable. Graphiques et tableaux lisibles, bien insérés et numérotés.</td>
              <td><input type="number" name="exploitation" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
            </tr>
            <tr>
              <td><strong>Langue et orthographe</strong></td>
              <td>Orthographe correcte, syntaxe claire, vocabulaire maîtrisé. Pas de fautes récurrentes ou grossières. Un style d’écriture grossièrement robotique est pénalisé</td>
              <td><input type="number" name="orale" min="0" max="1.5" step="0.1" placeholder="note"> /1,5</td>
            </tr>
            <tr>
              <td><strong>Cohérence graphique et rigueur documentaire</strong></td>
              <td>Légendes aux illustrations, renvois aux annexes, index/glossaire si nécessaire. Table des illustrations placées apès le sommaire.</td>
              <td><input type="number" name="attitude" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
            </tr>
            <tr>
              <td><strong>Respect des consignes de rendu</strong></td>
              <td>Longueur du texte (20–25 pages hors annexes), format PDF, poids &lt; 10 Mo, rendu via UCA Suivi Stage.</td>
              <td><input type="number" name="attitude" min="0" max="0.5" step="0.1" placeholder="note"> /0,5</td>
            </tr>
            <tr>
              <td colspan="2" class="total"><strong>TOTAL</strong></td>
              <td><input type="number" name="total" readonly class="no-spinner" inputmode="none" placeholder="note"> /10</td>
            </tr>
          </tbody>
      </table>
      <div class="button-row">
        <button type="submit">Valider</button>
        <button type="submit">Enregistrer</button>
      </div>
      <br>
      <div class="section">
        <div class="section-title-1">Commentaires</div>
        <textarea class="comment-textarea" placeholder="Ajoutez ici vos commentaires ou remarques sur le stage..." name="commentaire"></textarea>
        <div class="comment-actions">
            <button type="button" class="accept-button">Accepter</button> 
        </div>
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