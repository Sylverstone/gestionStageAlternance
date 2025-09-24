<?php
    $DateAndHour = new DateTime($soutenance["date"]);
    $Date = $DateAndHour->format("d/m/y");

    $hour = $DateAndHour->format("H\hi");
?>


<tr>
    <td class="cell-yellow" abbr="Candidat"><?=$soutenance["candidat"]?></td>
    <td class="cell-lightblue" abbr="Type de grille"><?=$soutenance["type"]?></td>
    <td class="cell-lightgray" abbr="Entreprise du stage"><?=$soutenance["Entreprise"]?></td>
    <td class="cell-lightgray" abbr="Enseignant"><?=$soutenance["enseignant"]?></td>
    <td class="cell-lightgray <?=$soutenance["maitreStagePresent"] ? "text-green" : "text-red"?>" abbr="Nom du maitre de stage et sa présence à la soutenance"><?php echo $soutenance["maitreStage"] . " : "?><?=$soutenance["maitreStagePresent"] ? "Présent" : "Absent" ?></td>
    <td class="cell-lightgray" abbr="Date"><?=$Date?></td>
    <td class="cell-lightgray" abbr="Heure"><?=$hour?></td>
    <td class="cell-lightgray" abbr="Salle"><?=$soutenance["salles"]?></td>
</tr>
