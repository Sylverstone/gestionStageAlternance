
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les prochaines soutenances</title>
    <link rel="stylesheet" href="/VIEWS/CSS/stylePageSalle.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css">
    <link rel="stylesheet" href="/VIEWS/CSS/_navAdmin.css">
  </head>

  <?php if (isset($_GET['error']) && $_GET['error'] === 'cannot_delete'): ?>
    <div id="popupError" class="popup" style="display:flex;">
        <div class="popup-content">
            <h2>Suppression impossible</h2>
            <p>La salle <strong><?= htmlspecialchars($_GET['id']) ?></strong> ne peut pas être supprimée car elle contient des soutenances à venir.</p>
            <button id="closeError" class="Btn">OK</button>
        </div>
    </div>

    <script>
    document.getElementById('closeError').addEventListener('click', function() {
        document.getElementById('popupError').style.display = 'none';
        const url = new URL(window.location.href);
        url.searchParams.delete('error');
        url.searchParams.delete('id');
        window.history.replaceState({}, document.title, url);
    });
    </script>
  <?php endif; ?>

  <body>
    <header>
      <?php $nav = true ?>
      <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    </main>
    <main>
      <div class="table-container" id="scrollTable">
        <table class="student-table">
          <thead>
            <tr>
              <th>Salle</th>
              <th>Nombre de soutenance prévu</th>
              <th>Supprimer une salle</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($list as $salle): ?>
            <tr>
              <th><?= htmlspecialchars($salle['IdSalle']) ?></th>
              <th><?= htmlspecialchars($salle['nb_evenements']) ?></th>
              <th>
                <form method="post" action="index.php?action=SupprimerSalle&id=<?= urlencode($salle['IdSalle']) ?>" style="margin:0;">
                  <input id = "Delete" type="submit" value="Supprimer" class="Btn confirm-delete-btn" <?=$salle['nb_evenements'] > 0 ? "disabled" : ""?>>
                </form>
              </th>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Popup de confirmation de suppression -->
      <div id="popupConfirmDelete" class="popup" style="display:none;">
        <div class="popup-content">
          <h2>Confirmer la suppression</h2>
          <p>Voulez-vous vraiment supprimer cette salle ?</p>
          <button id="confirm" class="Btn">Confirmer</button>
          <button id="cancel" class="Btn">Annuler</button>
        </div>
      </div>


    <section class="buttongroup">
        <p id="openSalle"><a href="#" class="Btn">Ajouter une salle</a></p>
    </section>

    <div id="popupSalle" class="popup">
        <div class="popup-content">
            <h2>Ajouter une salle</h2>
            <form method="post" action="index.php?action=AjouterSalle">
              <input type="text" name="nom_text" placeholder="Insérer un nom" class="input-field" required>
              <button type="submit" onclick="return confirm('Vous confirmez l\'ajout de la salle ?')" class="Btn">Confirmer</button>
            </form>
        </div>
    </div>

    <script>
              const popupSalle = document.getElementById("popupSalle");
          const openSalle = document.getElementById("openSalle");

          openSalle.addEventListener("click", () => {
              popupSalle.style.display = "flex";
          });

          window.addEventListener("click", (e) => {
              if (e.target === popupSalle) {
                  popupSalle.style.display = "none";
              }
          });

          
      document.addEventListener('DOMContentLoaded', function () {
        // Confirmation suppression salle
        let formToDelete = null;
        const popupConfirmDelete = document.getElementById('popupConfirmDelete');
        const confirmDeleteBtn = document.getElementById('confirm');
        const cancelDeleteBtn = document.getElementById('cancel');
        const deleteButtons = document.querySelectorAll('.confirm-delete-btn');

        deleteButtons.forEach(function(btn) {
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            formToDelete = btn.closest('form');
            popupConfirmDelete.style.display = 'flex';
          });
        });

        confirmDeleteBtn.addEventListener('click', function() {
          popupConfirmDelete.style.display = 'none';
          if (formToDelete) {
            formToDelete.submit();
          }
        });

        cancelDeleteBtn.addEventListener('click', function() {
          popupConfirmDelete.style.display = 'none';
          formToDelete = null;
        });


      });
    </script>
  </body>
</html>