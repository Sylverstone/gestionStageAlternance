<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutenances Management</title>
    <link rel="stylesheet" href="/VIEWS/CSS/soutenances.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
</head>

<body>
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../Template/nav.php" ?>
    </header>
    
    <main>
        <a href="">Voir detail des couleurs</a>
        <table>
            <thead>
                <tr>
                    <th onclick="filterResult('candidat', this)">Nom étudiant</th>
                    <th onclick="filterResult('type', this)">Type de soutenance</th>
                    <th onclick="filterResult('entreprise', this)">Entreprise</th>
                    <th onclick="filterResult('enseignant', this)">Enseignant</th>
                    <th onclick="filterResult('maitreStage', this)" >Maitre de stage</th>
                    <th onclick="filterResult('date', this)">Date</th>
                    <th noclick>Heure</th>
                    <th onclick="filterResult('salle', this)" >Salle</th>
                    <th><img src="VIEWS/Images/filter-icone.png" /></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($soutenances as $soutenance) :?>
                    <?php include __DIR__ . "/Utils/affichageGrille.php"; ?>
                <?php endforeach ?>
            </tbody>
        </table>

        <section id="form">
            <form method="POST">
                <h2>Filtres</h2>
                <ul>
                    <li>
                        <input type="date" name="datetime" id="datetime" placeholder="date"/>
                    </li>
                    <li class="check">
                        <input type="checkbox" name="portfolio" id="portfolio" />
                        <label for="portfolio">portfolio</label>
                        <input type="checkbox" name="stage" id="stage" />
                        <label for="stage">stage</label>
                        <input type="checkbox" name="anglais" id="anglais" />
                        <label for="anglais">anglais</label>                        
                    </li>
                    <li class="check">
                        <input type="checkbox" name="3annee" id="3annee" />
                        <label for="3annee">3ème année</label>
                        <input type="checkbox" name="2annee" id="2annee" />
                        <label for="2annee">2ème année</label>                    
                    </li>
                    <li class="check">                         
                        <input type="checkbox" id="pcv" name="pcv" />
                        <label for="pcv">passées et à compléter ou à valider</label>
                    </li>
                    <li>
                        <input type="search" id="search" name="search" placeholder="Rechercher..." />
                    </li>                
                    <li>
                        <button type="submit">Appliquer les filtres</button>
                    </li>
                </ul>
            </form>
        </section>
    </main>
    <script src="../../SCRIPTS/JS/popupSoutenances.js" type="text/javascript"></script>
    <script>
        
        const ORDREKEY = "ordre";

        /**
         * @param {string} filtre
         * @param {HTMLElement} elt
         */
        let working = false;

        function filterResult(filtre, elt)
        {
            if(!working)
            {
                working = true;
                if(!(elt instanceof HTMLElement))
                    return;

                let ordres = JSON.parse(localStorage.getItem(ORDREKEY) || "{}");
                console.log(ordres);
                if(!(typeof ordres === "object")) return console.log("ordres is not an object");

                if(!Object.keys(ordres).includes(filtre))
                {
                    ordres[filtre] = "asc";
                }

                const ordre = ordres[filtre];
                console.log(ordre);

                const prefixe = ordre === "asc" ? "" : "d_";
                
                let copyOrdres = structuredClone(ordres);

                copyOrdres[filtre] = ordre === "asc" ? "desc" : "asc";

                localStorage.setItem(ORDREKEY,JSON.stringify(copyOrdres));

                fetch(`?action=filterGrille&filter=${prefixe + filtre}`)
                .then(res => res.text())
                .then(html => {
                    document.querySelector("tbody").innerHTML = html;
                    working = false;
                })
            }

            
            
        }
    </script>
</body>

</html>