<?php
    $DateAndHour = new DateTime($soutenance["date"]);
    $Date = $DateAndHour->format("d/m/y");

    $hour = $DateAndHour->format("H\hi");
    
    $texteTD3 = $expired ?? false ? match($soutenance["statut"]){
        "SAISIE" => "Saisie en cours",
        "DIFFUSEE" => "Notes diffusées",
        "REMONTEE" => "Notes remontées",
        "VALIDEE" => "Grilles validées",
        "BLOQUEE" => "Grilles bloquées"
    } : $Date;

    $classTd3 = $texteTD3 === "Notes diffusées" ? "fond-orange" : "";
    $classRole = $soutenance["role"] === "Tuteur" ? "fond-jaune" : "fond-vert";
    $presence = $soutenance['maitreStagePresent'] ? "Présent" : "Absent";
    
    $but3 = $soutenance["but3"];
    $alternance = $soutenance["alternance"];
    $IdEtudiant = $soutenance["IdEtudiant"];

    $bgEntreprise = $but3 == 1 ? ($alternance == 1 ? "fondB3-alternance" : "fondB3-stage"): "fond-stage"
    ;$typeStr = $bgEntreprise === "fondB3-alternance" ? "Alternance" : ($but3 == 1 ? "Stage de 3ème année" : "Stage de 2ème année");
?>


<tr>
    <!--<td class="cliquable <?=$classRole?> hover-text-white" onclick="window.location.href='?action=SoutenanceEtudiant'"><a href="?action=SoutenanceEtudiant&id=<?=$IdEtudiant?>"><?=$soutenance["candidat"]?></a></td>-->
    <td class="cliquable <?=$classRole?> hover-text-white">
        <form action="?action=SoutenanceEtudiant" method="POST">
            <input hidden name="idEtudiant" value="<?=$IdEtudiant?>"/>
            <input type="submit" class="nomEleve" value="<?=$soutenance["candidat"]?>"/>
        </form>
    </td>
    <td class="<?=$classRole?>"><?=$soutenance["role"]?></td>
    <td class="<?=$bgEntreprise?>"><?=$soutenance["Entreprise"]?></td>
    <td class="<?=$bgEntreprise?>"><?=$typeStr?></td>
    <?php if(!($expired ?? false)) : ?>        
        <td><?="{$soutenance["maitreStage"]} : $presence"?></td>
    <?php endif; ?>
    <td class="<?=$classTd3?>"><?=$texteTD3?></td>
    <td><?php echo $expired ?? false ? "Soutenance effectué le $Date": $hour?></td>
    <td><?php echo $expired ?? false ? $hour : $soutenance["salles"]?></td>
</tr>

