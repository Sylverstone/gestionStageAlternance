<?php
    $DateAndHour = new DateTime($soutenance["date"]);
    $Date = $DateAndHour->format("d/m/y");

    $hour = $DateAndHour->format("H\hi");
?>
<!--
<thead class="help-champ">
    <tr>
        <th class="cell-yellow">Candidat</th>
        <th class="cell-lightblue">Type</th>
        <th class="cell-lightgray">Entreprise</th>
        <th class="cell-lightgray text-blue">Enseignant tuteur</th>
        <th class="cell-lightgray text-blue2">Enseignant secondaire</th>
        <th class="cell-lightgray <?=$soutenance["maitreStagePresent"] ? "text-green" : "text-red"?>">Maitre de stage</th>
        <th class="cell-lightgray">Date</th>
        <th class="cell-lightgray">Heure</th>
        <th class="cell-lightgray">Salle</th>
    </tr>
</thead>
-->
<thead>
    <tr>
        <th class="cell-yellow" abbr="Candidat"><?=$soutenance["candidat"]?></th>
        <th class="cell-lightblue" abbr="Type de grille"><?=$soutenance["type"]?></th>
        <th class="cell-lightgray" abbr="Entreprise du stage"><?=$soutenance["Entreprise"]?></th>
        <th class="cell-lightgray text-blue" abbr="Enseignant"><?=$soutenance["enseignant"]?></th>
        <th class="cell-lightgray" abbr="Rôle de l'enseignant"><?=$soutenance["role"]?></th>
        <th class="cell-lightgray <?=$soutenance["maitreStagePresent"] ? "text-green" : "text-red"?>" abbr="Nom du maitre de stage et sa présence à la soutenance"><?php echo $soutenance["maitreStage"] . " : "?><?=$soutenance["maitreStagePresent"] ? "Présent" : "Absent" ?></th>
        <th class="cell-lightgray" abbr="Date"><?=$Date?></th>
        <th class="cell-lightgray" abbr="Heure"><?=$hour?></th>
        <th class="cell-lightgray" abbr="Salle"><?=$soutenance["salles"]?></th>
    </tr>
</thead>
