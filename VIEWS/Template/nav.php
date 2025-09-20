<?php
    require_once __DIR__ . "/../../Utils/maitreDesStages.php";
?>
<nav>
    <aside id="link">
        <a href="/">
            <img src="VIEWS/Images/<?=$nav ?? false ? "maison-verte.webp" : "maison-blanc.png"?>" alt="logo de maison" class="home-icone" />
        </a>
        <a href="?action=parametre">
            <img src="VIEWS/Images/<?=$nav ?? false ? "param_vert.png" : "param.png"?>" alt="logo param" class="param-icone" />
        </a>
        <a href="?action=logout">
            <img src="VIEWS/Images/<?=$nav ?? false ? "logout_vert.png" : "logout.png"?>" alt="logo - logout" class="logout-icone"/>
        </a>
    </aside>
    <aside class="prof-name-field">
        <span><?=$_SESSION["nom"]?></span>
        <?php
            if(isInternshipMaster())
            {
                echo "
                <div id=\"Switcher\">
                    <img id=\"Enseignant\" alt=\"Aller en mode enseignant - Button\" src=\"VIEWS/Images/admin.svg\"/>
                    <img id=\"Admin\" alt=\"Aller en mode admin - Button\" src=\"VIEWS/Images/enseignant.svg\"/>
                </div>";
            }
        ?>
    </aside>
    <script>
        (() => {
            const Switcher = document.querySelector("#Switcher");
            let [SwitcherImg, SwitcherImg2] = document.querySelectorAll("#Enseignant, #Admin");

            if(!(SwitcherImg instanceof HTMLImageElement || SwitcherImg2 instanceof HTMLImageElement))
                return;

            if(!(Switcher instanceof HTMLDivElement))
                return;

            function onClickOnEnseignant(event,link = true){
                event && event.preventDefault();
                if(!(SwitcherImg instanceof HTMLImageElement))
                    return;

                if(window.getComputedStyle(SwitcherImg).getPropertyValue("opacity") == "1")
                {
                    SwitcherImg.classList.add("switchToEnseignantMode");
                    SwitcherImg.classList.add("fade-out");

                    if(!(Switcher instanceof HTMLDivElement))
                        return;


                    setTimeout(() => {
                        SwitcherImg2.classList.add("fade-in");
                    }, 0.5 * 1000);

                    //1.5 car 0.5 + 1 
                    setTimeout(() => {
                        SwitcherImg2.classList.remove("fade-in");
                    }, 1.5 * 1000);

                    setTimeout(() => {
                        SwitcherImg.style.opacity="0";
                        SwitcherImg2.style.opacity="1";
                    }, .9 * 1000);

                    setTimeout(() => {
                        SwitcherImg.classList.remove("switchToEnseignantMode");
                        SwitcherImg.classList.remove("fade-out");
                        if(link)
                            window.location.href = "index.php?action=Switch&to=Enseignant";
                    }, 1 * 1000);

                }
            }

            <?php 
                if($_SESSION["mode"] == "Enseignant")
                {
                    echo "
                        SwitcherImg2.style.opacity=\"1\";
                        SwitcherImg.style.opacity=\"0\";
                    ";
                }
            ?>

            SwitcherImg2.onclick = function(event){
                event.preventDefault();

                if(!(SwitcherImg2 instanceof HTMLImageElement))
                    return;

                if(window.getComputedStyle(SwitcherImg2).getPropertyValue("opacity") == "1")
                {
                    SwitcherImg2.classList.add("switchToAdminMode");
                    SwitcherImg2.classList.add("fade-out");
         
                    if(!(Switcher instanceof HTMLDivElement))
                        return;

    
                    
                    setTimeout(() => {
                        SwitcherImg.classList.add("fade-in");
                    }, 0.5 * 1000);

                    //1.5 car 0.5 + 1 
                    setTimeout(() => {
                        SwitcherImg.classList.remove("fade-in");
                    }, 1.5 * 1000);

                    setTimeout(() => {
                        SwitcherImg2.style.opacity="0";
                        SwitcherImg.style.opacity="1";
                    }, .9 * 1000);

                    setTimeout(() => {
                        SwitcherImg2.classList.remove("switchToAdminMode");
                        SwitcherImg2.classList.remove("fade-out");    
                        window.location.href = "index.php?action=Switch&to=Admin";

                    }, 1 * 1000);
                }
            }

            SwitcherImg.onclick = (event) => onClickOnEnseignant(event);
            
        })();
    </script>
</nav>