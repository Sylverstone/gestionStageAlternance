<?php
    $DateAndHour = new DateTime($soutenance["date"]);
    $Date = $DateAndHour->format("d/m/y");

    $hour = $DateAndHour->format("H\hi");
?>


<tr>
    <td><?=$soutenance["candidat"]?></td>
    <td><?=$soutenance["type"]?></td>
    <td><?=$Date?></td>
    <td><?=$hour?></td>
    <td><?=$soutenance["salles"]?></td>
</tr>

