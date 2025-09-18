<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/stylesSupprimerEtudiant.css">
    <title>Document</title>
</head>
<body>
    
    <header>
            <a href="#">
            <img src="Images/maison-verte.webp" alt="logo de maison" class="home-icone">
            </a>
                <span class="prof-name">Nom du prof</span>
    </header>

    <main>
        <h2>Rechercher un étudiant pour le retirer</h2>
        
        <form method="get" action="">
            <input class="recherche" type="text" placeholder="Nom de l'étudiant" id="nomEtu" name="nomEtu">
            <input alt="Bouton loupe - recherce" class="button" type="image" src="images/LoupeRecherche.webp">
        </form>


        <div class="liste">
            <p>Résultats</p>
            <ul>
                <li>NOM Prenom email <a href="">Retirer</a></li>
                <li>NOM Prenom email <a href="">Retirer</a></li>
                <li>NOM Prenom email <a href="">Retirer</a></li>
                <li>NOM Prenom email <a href="">Retirer</a></li>
            </ul>
        </div>

        <a href="AjouterEtudiant.html">Ajouter un étudiant</a>
    </main>

</body>
</html>