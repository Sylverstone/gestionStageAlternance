<?php
    require_once "Utils/Status.php";
?>
<!--Code HTML de la page-->
<!DOCTYPE HTML>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Soutenances - <?= $FullName ?></title>
        <link rel="stylesheet" href="/VIEWS/CSS/stylePageB.css">
        <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
        <link rel="stylesheet" href="/VIEWS/CSS/shared.css">
    </head>
    <body>
        <header>
            <?php include __DIR__ . "/../Template/nav.php" ?>
        </header>
        <main>
        <p class="details-link"><a href="#" id="openPopup">Voir le détail des couleurs</a></p>

                <!--Gestion de la couleur des cellules en fonction du statut du prof-->
                    <?php
                        $CellTeacherClass = '';
                        $TextTeacherStatus = '';
                        switch($teacherInfo->getTeacherStatus())
                        {
                            case ETeacherStatus::Tuteur:
                                $CellTeacherClass = 'cell-yellow';
                                $TextTeacherStatus = "l’enseignant·e tuteur·trice";
                                break;
                            case ETeacherStatus::SecondEnseignant:
                                $CellTeacherClass='cell-green';
                                $TextTeacherStatus = "le ou la second·e enseignant·e";
                                break;
                            case ETeacherStatus::Anglais:
                                $CellTeacherClass='cell-lightred';
                                $TextTeacherStatus = "l’enseignant·e d’anglais";
                                break;
                        }
                    ?>
                    <!--Gestion de la couleur des cellules et du texte en fonction du type de soutenance-->
                    <?php
                        $CellInternshipClass = 'cell-lightblue';
                        $TextInternshipType = 'Soutenance de stage';
                        $CellPortfolioClass = 'cell-green';
                        $TextPortfolioType = 'Soutenance du portfolio';
                        $CellEnglishClass = 'cell-blue';
                        $TextEnglishType = 'Soutenance de stage en anglais';
                    ?>
                    <!--Gestion de la couleur des cellules et du texte en fonction du statut de la soutenance passée-->
                    <?php
                                $CellInternshipStatusClass = '';
                                $TextInternshipStatus = '';
                                $CellPortfolioStatusClass = '';
                                $TextPortfolioStatus = '';
                                $CellEnglishStatusClass = '';
                                $TextEnglishStatus = '';

                                switch($StudentDataInternship->getNoteStatus())
                                {
                                    case ENoteStatus::Bloquee:
                                        $CellInternshipStatusClass = 'text-orange';
                                        $TextInternshipStatus = 'Note validée - À REMONTER';
                                        break;
                                    case ENoteStatus::Diffusee:
                                        $CellInternshipStatusClass = 'text-green';
                                        $TextInternshipStatus = 'Note diffusée à l\'étudiant·e';
                                        break;
                                    case ENoteStatus::Remontee:
                                        $CellInternshipStatusClass = 'text-blue';
                                        $TextInternshipStatus = 'Note remontée au secrétariat';
                                        break;
                                    case ENoteStatus::Saisie:
                                        $CellInternshipStatusClass = 'text-red';
                                        $TextInternshipStatus = 'Saisie en cours - À VALIDER';
                                        break;

                                    case ENoteStatus::Validee:
                                        $CellInternshipStatusClass = 'text-orange';
                                        $TextInternshipStatus = 'Note validée - À REMONTER';
                                        break;
                                }

                                switch($StudentDataPortfolio->getNoteStatus())
                                {
                                    case ENoteStatus::Bloquee:
                                        $CellPortfolioStatusClass = 'text-orange';
                                        $TextPortfolioStatus = 'Note validée - À REMONTER';
                                        break;
                                    case ENoteStatus::Diffusee:
                                        $CellPortfolioStatusClass = 'text-green';
                                        $TextPortfolioStatus = 'Note diffusée à l\'étudiant·e';
                                        break;
                                    case ENoteStatus::Remontee:
                                        $CellPortfolioStatusClass = 'text-blue';
                                        $TextPortfolioStatus = 'Note remontée au secrétariat';
                                        break;
                                    case ENoteStatus::Saisie:
                                        $CellPortfolioStatusClass = 'text-red';
                                        $TextPortfolioStatus = 'Saisie en cours - À VALIDER';
                                        break;
                                }

                                if($StudentDataEnglish != NULL)
                                    switch($StudentDataEnglish->getNoteStatus())
                                    {
                                        case ENoteStatus::Bloquee:
                                            $CellEnglishStatusClass = 'text-orange';
                                            $TextEnglishStatus = 'Note validée - À REMONTER';
                                            break;
                                        case ENoteStatus::Diffusee:
                                            $CellEnglishStatusClass = 'text-green';
                                            $TextEnglishStatus = 'Note diffusée à l\'étudiant·e';
                                            break;
                                        case ENoteStatus::Remontee:
                                            $CellEnglishStatusClass = 'text-blue';
                                            $TextEnglishStatus = 'Note remontée au secrétariat';
                                            break;
                                        case ENoteStatus::Saisie:
                                            $CellEnglishStatusClass = 'text-red';
                                            $TextEnglishStatus = 'Saisie en cours - À VALIDER';
                                            break;
                                    }
                    ?>
            <p class="no-presentation"><?= $teacherInfo->getTeacherName() . ", vous êtes " . $TextTeacherStatus . " pour l'étudiant·e " . htmlspecialchars($StudentDataInternship->getStudent()) . "." ?><?=$EnglishExist ? "<br />Et vous êtes aussi son professeur d'anglais" : ""?></p>
            <!--Gestion des soutenances à venir-->
            <section>
                <h3>Ses prochaines soutenances</h3>
                <?php if($hasUpcoming):?>
                    <table class="student-table">
                        <thead>
                            <tr>
                                <th class="cell-lightgray">Etudiant·e</th>
                                <th class="cell-lightgray">Type de soutenance</th>  
                                <th class="cell-lightgray">Entreprise</th>
                                <th class="cell-lightgray">Maître de stage : présence</th>
                                <th class="cell-lightgray">Date</th>
                                <th class="cell-lightgray">Heure</th>
                                <th class="cell-lightgray">Salle</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(strtotime($StudentDataInternship->getPresentationDate()) > $CurrentDate):?>
                                <tr>
                                    <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataInternship->getStudent()) ?></td>
                                    <td class="<?= $CellInternshipClass?>"><?= $TextInternshipType?></td>
                                    <td class ="cell-lightgray"><?= $StudentDataInternship->getCompanyName() ?></td>
                                    <td class="cell-lightgray"><?= $StudentDataInternship->getInternshipSupervisor() . " : " . ($StudentDataInternship->getIsSupervisorPresent() ? "Présent" : "Absent") ?></td>
                                    <td class="<?= $StudentDataInternship->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataInternship->getPresentationDate() ?></td>
                                    <td class="<?= $StudentDataInternship->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataInternship->getPresentationTime() ?></td>
                                    <td class="<?= $StudentDataInternship->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataInternship->getPresentationRoom() ?></td>
                                </tr>
                            <?php endif;?>
                            <?php if(strtotime($StudentDataPortfolio->getPresentationDate()) > $CurrentDate):?>
                                <tr>
                                    <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataPortfolio->getStudent()) ?></td>
                                    <td class="<?= $CellPortfolioClass?>"><?= $TextPortfolioType?></td>
                                    <td class ="cell-lightgray"><?= $StudentDataPortfolio->getCompanyName() ?></td>
                                    <td class="cell-lightgray"><?= $StudentDataPortfolio->getInternshipSupervisor() . " : " . ($StudentDataPortfolio->getIsSupervisorPresent() ? "Présent" : "Absent") ?></td>
                                    <td class="<?= $StudentDataPortfolio->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataPortfolio->getPresentationDate() ?></td>
                                    <td class="<?= $StudentDataPortfolio->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataPortfolio->getPresentationTime() ?></td>
                                    <td class="<?= $StudentDataPortfolio->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataPortfolio->getPresentationRoom() ?></td>
                                </tr>
                            <?php endif;?>
                            <?php if($StudentDataEnglish != NULL && strtotime($StudentDataEnglish->getPresentationDate()) > $CurrentDate):?>
                                <tr>
                                    <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataEnglish->getStudent()) ?></td>
                                    <td class="<?= $CellEnglishClass?>"><?= $TextEnglishType?></td>
                                    <td class ="cell-lightgray"><?= $StudentDataEnglish->getCompanyName() ?></td>
                                    <td class="cell-lightgray"><?= $StudentDataEnglish->getInternshipSupervisor() . " : " . ($StudentDataEnglish->getIsSupervisorPresent() ? "Présent" : "Absent") ?></td>
                                    <td class="<?= $StudentDataEnglish->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataEnglish->getPresentationDate() ?></td>
                                    <td class="<?= $StudentDataEnglish->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataEnglish->getPresentationTime() ?></td>
                                    <td class="<?= $StudentDataEnglish->getIsPresentationConfidential() ? "text-red" : "text-blue"?>"><?= $StudentDataEnglish->getPresentationRoom() ?></td>
                                </tr>
                            <?php endif;?>
                        </tbody>
                    </table>
                    <!--Gestion des liens apparants, en fonction du statut de l'enseignant-->
                    <section class="buttons-section">
                        <?php if($teacherInfo->getTeacherStatus() === ETeacherStatus::SecondEnseignant)
                        {
                            if($hasUpcomingPortfolio)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de portfolio</a>";
                            }
                            if($hasUpcomingInternship)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::DefenseInternship->value . "&idType=$IdEvalSoutenance&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de soutenance de stage</a>";
                            }
                        }?>
                        <?php if($teacherInfo->getTeacherStatus() === ETeacherStatus::Tuteur)
                        {
                            if($hasUpcomingPortfolio)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de portfolio</a>";
                            }
                            if($hasUpcomingInternship)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::DefenseInternship->value . "&idType=$IdEvalSoutenance&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de soutenance de stage</a>";

                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::RapportInternship->value . "&idType=$idEvalRapport&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille d\'évaluation du rapport de stage</a>";
                                
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::EvaluationStage->value . "&idType=$IdEvalStage&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille d\'évaluation du stage</a>";
                            }

                        }?>
                        <?php if($EnglishExist)
                        {
                            if($hasUpcomingEnglish)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::English->value . "&idType=$IdEvalAnglais&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de soutenance de stage en anglais</a>";
                            }
                        }?>
                    </section>
                <?php else:?>
                        <p class="no-presentation">Aucune soutenance à venir...</p>
                <?php endif;?>
            </section>

            <!--Gestion des soutenances passées-->
            <section>
            <h3>Ses soutenances passées</h3>
            <?php if($hasPast):?>
                <table class="student-table">
                    <thead>
                        <tr>
                            <th class="cell-lightgray">Etudiant·e</th>
                            <th class="cell-lightgray">Type de soutenance</th>
                            <th class="cell-lightgray">Entreprise</th>
                            <th class="cell-lightgray">Statut</th>
                            <th class="cell-lightgray">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(strtotime($StudentDataInternship->getPresentationDate()) < $CurrentDate):?> 
                            <tr>
                                <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataInternship->getStudent()) ?></td>
                                <td class="<?= $CellInternshipClass?>"><?= $TextInternshipType?></td>
                                <td class ="cell-lightgray"><?= $StudentDataInternship->getCompanyName() ?></td>
                                <td class="<?= $CellInternshipStatusClass?>"><?= $TextInternshipStatus?></td>
                                <td class="text-blue">Soutenance réalisée le <?= $StudentDataInternship->getPresentationDate()?> à <?= $StudentDataInternship->getPresentationTime()?></td>
                            </tr>
                        <?php endif;?>
                        <?php if(strtotime($StudentDataPortfolio->getPresentationDate()) < $CurrentDate):?>
                            <tr>
                                <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataPortfolio->getStudent()) ?></td>
                                <td class="<?= $CellPortfolioClass?>"><?= $TextPortfolioType?></td>
                                <td class ="cell-lightgray"><?= $StudentDataPortfolio->getCompanyName() ?></td>
                                <td class="<?= $CellPortfolioStatusClass?>"><?= $TextPortfolioStatus?></td>
                                <td class="text-blue">Soutenance réalisée le <?= $StudentDataPortfolio->getPresentationDate()?> à <?= $StudentDataPortfolio->getPresentationTime()?></td>
                            </tr>
                        <?php endif;?>
                        <?php if($StudentDataEnglish != NULL && strtotime($StudentDataEnglish->getPresentationDate()) < $CurrentDate):?>
                                <tr>
                                <td class="<?= $CellTeacherClass?>"><?= htmlspecialchars($StudentDataEnglish->getStudent()) ?></td>
                                <td class="<?= $CellEnglishClass?>"><?= $TextEnglishType?></td>
                                <td class ="cell-lightgray"><?= $StudentDataEnglish->getCompanyName() ?></td>
                                <td class="<?= $CellEnglishStatusClass?>"><?= $TextEnglishStatus?></td>
                                <td class="text-blue">Soutenance réalisée le <?= $StudentDataEnglish->getPresentationDate()?> à <?= $StudentDataEnglish->getPresentationTime()?></td>
                                </tr>
                            <?php endif;?>
                    </tbody>
                </table>
                <!--Gestion des liens apparants, en fonction du statut des soutenances et de l'enseignant-->
                <section class="buttons-section">
                        <?php
                        if($teacherInfo->getTeacherStatus() === ETeacherStatus::SecondEnseignant)
                        {
                            if($hasPastPortfolio)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de portfolio</a>";
                            }
                            if($hasPastInternship)
                            {
                                echo "<a href=\"?action=fakepost&type=" . ETypePresentation::DefenseInternship->value . "&idType=$IdEvalSoutenance&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de soutenance de stage</a>";  
                            }
                        }
            
                        if($teacherInfo->getTeacherStatus() === ETeacherStatus::Tuteur)
                        {
                            if($hasPastPortfolio)
                            {
                                if($StudentDataPortfolio->getNoteStatus() === ENoteStatus::Saisie)
                                {
                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de portfolio</a>"; 
                                }
                                else
                                {
                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de portfolio (Lecture seule)</a>";
                                }
                                
                            }
                            if($hasPastInternship)
                            {
                                if($StudentDataInternship->getNoteStatus() === ENoteStatus::Saisie)
                                {
                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::RapportInternship->value . "&idType=$idEvalRapport&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille d\'évaluation du rapport de stage</a>";

                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::DefenseInternship->value . "&idType=$IdEvalSoutenance&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de soutenance de stage</a>";

                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::EvaluationStage->value . "&idType=$IdEvalStage&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille d\'évaluation du stage</a>";
                                    
                                }
                                else
                                {
                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::RapportInternship->value . "&idType=$idEvalRapport&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille d\'évaluation du rapport de stage (Lecture seule)</a>";

                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::DefenseInternship->value . "&idType=$IdEvalSoutenance&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de soutenance de stage (Lecture seule)</a>";

                                    echo "<a href=\"?action=fakepost&type=" . ETypePresentation::EvaluationStage->value . "&idType=$IdEvalStage&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille d\'évaluation du stage (Lecture seule)</a>";
                                } 
                            }
                        }?>
                        <?php if($EnglishExist)
                        {
                            if($hasPastEnglish && $EnglishExist)
                            {
                                if($StudentDataEnglish != NULL && $StudentDataEnglish->getNoteStatus() === ENoteStatus::Saisie)
                                {
                                    echo"<a href=\"?action=fakepost&type=" . ETypePresentation::English->value . "&idType=$IdEvalAnglais&modification=1&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Saisir et valider la grille de soutenance du stage en anglais</a>";
                                }
                                else
                                {
                                    echo"<a href=\"?action=fakepost&type=" . ETypePresentation::English->value . "&idType=$IdEvalAnglais&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de soutenance du stage en anglais (Lecture seule)</a>";
                                }
                            }
                        }?>
                    </section>
                <?php else:?>
                    <p class="no-presentation">Aucune soutenance passée...</p>
                <?php endif;?>
            </section>
            
        </main>

        <div id="popup" class="popup">
            <div class="popup-content wide">
                <span class="close-btn">&times;</span>

            
                <h3>Les prochaines soutenances</h3>
                <table class="popup-table">
                    <tbody>
                        <tr>
                            <td class="cell-green">Second·e Enseignant·e</td>
                            <td class="cell-lightblue">BUT2 - Stage</td>
                            <td></td>
                            <td></td>
                            <td class="text-blue">Non confidentielle</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="cell-lightred">Enseignant·e d'anglais</td>
                            <td class="cell-blue"> BUT3 - Stage Anglais</td>
                            <td></td>
                            <td></td>
                            <td class="text-red">Confidentielle</td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="cell-yellow">Enseignant·e TUTEUR·TRICE</td>
                            <td class="cell-green">BUT2 - Portfolio</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                
                <h3>Les soutenances passées</h3>
                <table class="popup-table">
                    <tbody>
                        <tr>
                            <td class="cell-green">Second·e Enseignant·e</td>
                            <td class="cell-lightblue">BUT2 - Stage</td>
                            <td></td>
                            <td class="text-orange">Note validée - À REMONTER</td>
                            <td></td>
                        </tr>
                        <tr>
                        <td class="cell-lightred">Enseignant·e d'anglais</td>
                            <td class="cell-blue">BUT3 - Stage anglais</td>
                            <td></td>
                            <td class="text-blue">Note remontée au secrétariat</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="cell-yellow">Enseignant·e TUTEUR·TRICE</td>
                            <td class="cell-green">BUT2 - Portfolio</td>
                            <td></td>
                            <td class="text-green">Note diffusée à l'étudiant·e</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="cell-green">Second·e Enseignant·e</td>
                            <td class="cell-green">BUT2 - Portfolio</td>
                            <td></td>
                            <td class="text-red">Saisie en cours - À VALIDER</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            const popup = document.getElementById("popup");
            const openBtn = document.getElementById("openPopup");
            const closeBtn = document.querySelector(".close-btn");

            openBtn.addEventListener("click", (e) => {
                e.preventDefault();
                popup.style.display = "flex";
            });

            closeBtn.addEventListener("click", () => {
                popup.style.display = "none";
            });

            window.addEventListener("click", (e) => {
                if (e.target === popup) {
                    popup.style.display = "none";
                }
            });
        </script>
    </body>
</html>