<?php
    require_once "Utils/Status.php";
?>
<!--Code HTML de la page-->
<!DOCTYPE HTML>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Soutenances - <?= $StudentName ?></title>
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
                        $TextInternshipType = 'Stage';
                        $CellEnglishClass = 'cell-blue';
                        $TextEnglishType = 'Soutenance de stage en anglais';
                    ?>
                    <!--Gestion de la couleur des cellules et du texte en fonction du statut de la soutenance passée-->
                    <?php
                                $CellInternshipStatusClass = '';
                                $TextInternshipStatus = '';
                                $CellEnglishStatusClass = '';
                                $TextEnglishStatus = '';

                                switch($StudentDataInternship->getNoteStatus())
                                {
                                    case ENoteStatus::Bloquee:
                                        $CellInternshipStatusClass = 'text-orange';
                                        if($isBut3 && $StudentDataEnglish != NULL && $StudentDataEnglish->getNoteStatus() === ENoteStatus::Bloquee)
                                            $TextInternshipStatus = 'Note validée - À REMONTER';
                                        else if(!$isBut3)
                                            $TextInternshipStatus = 'Note validée - À REMONTER';
                                        else
                                            $TextInternshipStatus = 'Note validée - Anglais à valider';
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
                                        if($isBut3 && $StudentDataEnglish != NULL && $StudentDataEnglish->getNoteStatus() === ENoteStatus::Bloquee)
                                            $TextInternshipStatus = 'Note validée - À REMONTER';
                                        else if(!$isBut3)
                                            $TextInternshipStatus = 'Note validée - À REMONTER';
                                        else
                                            $TextInternshipStatus = 'Note validée - Anglais à valider';
                                        break;
                                
                                }

                                if($StudentDataEnglish != NULL)
                                    switch($StudentDataEnglish->getNoteStatus())
                                    {
                                        case ENoteStatus::Bloquee:
                                            $CellEnglishStatusClass = 'text-orange';

                                            /**@var CStudentGridInfos $StudentDataInternship */
                                            
                                            $TextEnglishStatus = $StudentDataInternship->getNoteStatus() === ENoteStatus::Bloquee ? 'Note validée - À REMONTER' : "Note validée - Stage à valider";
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
                                        
                                        case ENoteStatus::Validee:
                                            $CellEnglishStatusClass = "text-green";
                                            $TextEnglishStatus = $StudentDataInternship->getNoteStatus() === ENoteStatus::Bloquee ? 'Note validée - À REMONTER' : "Note validée - Stage à valider";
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
                                <th class="cell-lightgray">Type</th>  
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
                            <th class="cell-lightgray">Type</th>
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
                                        <!--            $PortfolioStatus = $data['Statut Portfolio'];
                                        $StageStatus = $data['StatutStage'];
                                        // Informations sur le rapport de stage
                                        $StatusRapport = $data['Statut Rapport de Stage'];
                                        $StatusSoutenance = $data["Statut Soutenance Stage"];
                                        $StatusAnglais = $data["Statut Soutenance Anglais"];-->
                <section class="buttons-section">
                        <?php if($teacherInfo->getTeacherStatus() === ETeacherStatus::SecondEnseignant) : ?>
                            <?php if($hasPastPortfolio) : ?>
                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::Portfolio->value?>" />
                                    <input type="hidden" name="idType" value="<?=$IdEvalPortfolio?>" />
                                    <input type="hidden" name="modification" value="0" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="Consulter la grille de portfolio" />
                                </form>
                                <!--<a href=\"?action=fakepost&type=" . ETypePresentation::Portfolio->value . "&idType=$IdEvalPortfolio&modification=0&nextAction=grille&IdEtudiant=$IdStudent\" class=\"action-btn\">Consulter la grille de portfolio</a>-->
                            <?php endif; ?>
                            <?php if($hasPastInternship) : ?>
                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::DefenseInternship->value?>" />
                                    <input type="hidden" name="idType" value="<?=$IdEvalSoutenance?>" />
                                    <input type="hidden" name="modification" value="0" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="Consulter la grille de soutenance de stage" />
                                </form>                            
                            <?php endif;?>

                        <?php elseif($teacherInfo->getTeacherStatus() === ETeacherStatus::Tuteur) : ?>
                            <?php if($hasPastPortfolio) : ?>
                                <?php if($StudentDataPortfolio->getNoteStatus() === ENoteStatus::Saisie) : ?>
                                    <form method="POST" action="?action=grille">
                                        <input type="hidden" name="type" value="<?=ETypePresentation::Portfolio->value?>" />
                                        <input type="hidden" name="idType" value="<?=$IdEvalPortfolio?>" />
                                        <input type="hidden" name="modification" value="1" />
                                        <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                        <input class="action-btn" type="submit" value="Saisir et valider la grille de portfolio" />
                                    </form>                                   
                                <?php else : ?>
                                    <form method="POST" action="?action=grille">
                                        <input type="hidden" name="type" value="<?=ETypePresentation::Portfolio->value?>" />
                                        <input type="hidden" name="idType" value="<?=$IdEvalPortfolio?>" />
                                        <input type="hidden" name="modification" value="0" />
                                        <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                        <input class="action-btn" type="submit" value="Consulter la grille de portfolio (Lecture seule)" />
                                    </form>  
                                <?php endif; ?>
                            <?php endif;?>
                            <?php if($hasPastInternship) : ?>
                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::RapportInternship->value?>" />
                                    <input type="hidden" name="idType" value="<?=$idEvalRapport?>" />
                                    <input type="hidden" name="modification" value="<?=$StatusRapport === ENoteStatus::Saisie || ($StatusRapport !== ENoteStatus::Saisie && $StageStatus === ENoteStatus::Saisie) ? "1" : "0"?>" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="<?php if($StatusRapport === ENoteStatus::Saisie)
                                                                                            echo "Saisir et valider la grille d'évaluation du rapport de stage";
                                                                                        elseif($StageStatus === ENoteStatus::Saisie)
                                                                                            echo "Consulter ou modifier la grille d'évaluation du rapport de stage";
                                                                                        else
                                                                                            echo "Consulter la grille d'évaluation du rapport de stage"?>" />
                                </form>

                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::DefenseInternship->value?>" />
                                    <input type="hidden" name="idType" value="<?=$IdEvalSoutenance?>" />
                                    <input type="hidden" name="modification" value="<?=$StatusSoutenance === ENoteStatus::Saisie || ($StatusSoutenance !== ENoteStatus::Saisie && $StageStatus === ENoteStatus::Saisie) ? "1" : "0"?>" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="<?php if($StatusSoutenance === ENoteStatus::Saisie)
                                                                                            echo "Saisir et valider la grille de soutenance de stage";
                                                                                        elseif($StageStatus === ENoteStatus::Saisie)
                                                                                            echo "Consulter ou modifier la grille de soutenance de stage";
                                                                                        else
                                                                                            echo "Consulter la grille de soutenance de stage"?>" />
                                </form>

                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::EvaluationStage->value?>" />
                                    <input type="hidden" name="idType" value="<?=$IdEvalStage?>" />
                                    <input type="hidden" name="modification" value="<?=$StageStatus === ENoteStatus::Saisie && ($StatusRapport == ENoteStatus::Validee && $StatusSoutenance == ENoteStatus::Validee) ? "1" : "0"?>" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="<?php if($StageStatus === ENoteStatus::Saisie && ($StatusRapport == ENoteStatus::Validee && $StatusSoutenance == ENoteStatus::Validee))
                                                                                            echo "Saisir et valider la grille d'évaluation du stage";
                                                                                        else
                                                                                            echo "Consulter la grille d'évaluation du stage"?>" />
                                </form>
                            <?php endif;?>
                        <?php endif; ?>
                        <?php if($EnglishExist) : ?>
                            <?php if($hasPastEnglish) : ?>
                                <form method="POST" action="?action=grille">
                                    <input type="hidden" name="type" value="<?=ETypePresentation::English->value?>" />
                                    <input type="hidden" name="idType" value="<?=$IdEvalAnglais?>" />
                                    <input type="hidden" name="modification" value="<?=$StudentDataEnglish != NULL && $StudentDataEnglish->getNoteStatus() === ENoteStatus::Saisie ? "1" : "0"?>" />
                                    <input type="hidden" name="IdEtudiant" value="<?=$IdStudent?>" />
                                    <input class="action-btn" type="submit" value="<?php if($StudentDataEnglish != NULL && $StudentDataEnglish->getNoteStatus() === ENoteStatus::Saisie ? "1" : "0")
                                                                                            echo "Saisir et valider la grille de soutenance du stage en anglais";
                                                                                        else
                                                                                            echo "Consulter la grille de soutenance du stage en anglais (Lecture seule)"?>" />
                                </form>                                
                            <?php endif; ?>
                        <?php endif; ?>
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
            window.addEventListener("pageshow", function(event) {
                // L'événement est déclenché même quand la page vient du cache
                if (event.persisted) {
                    // Si persisted = true => page chargée depuis le cache
                    window.location.reload();
                }
            });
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