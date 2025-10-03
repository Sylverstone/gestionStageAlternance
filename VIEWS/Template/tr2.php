<tr>
    <td>
        <strong><?=$grille["descCourte"]?></strong>
        
    </td>
    <td>
        <p><?=$grille["descLongue"]?></p>
    </td>
    <td>
        <?php 
            $noteTemp = $this->m_gridModel->getNoteCritere($grille['IdCritere'],$type,$idEval);

            
            if($type == 'STAGE')
            {
                $calcul = ($grille['noteMaxCritere'] * $noteRapp) / $noteMaxRapp;
                echo "<input hidden name=\"notes[{$grille['IdCritere']}]\" value=\"$calcul\" />";
            }

            if ($canModif)
                {
                    if ($type == 'STAGE' && $grille["descCourte"] == "Evaluation du rapport de stage")
                        echo "<input type=\"number\" name=\"notes[".$grille['IdCritere']."]\" value=\"".($grille["noteMaxCritere"] * $noteRapp) / $noteMaxRapp."\" min=\"0\" max=\"".$grille['noteMaxCritere']."\" step=\"0.25\" placeholder=\"note\" > /".$grille['noteMaxCritere'];
                    elseif ($type == 'STAGE' && $grille["descCourte"] == "Evaluation de la soutenance de stage")
                        echo "<input type=\"number\" name=\"notes[".$grille['IdCritere']."]\" value=\"".($grille["noteMaxCritere"] * $noteSout) / $noteMaxSout."\" min=\"0\" max=\"".$grille['noteMaxCritere']."\" step=\"0.25\" placeholder=\"note\" > /".$grille['noteMaxCritere'];
                    else
                        echo "<input type=\"number\" name=\"notes[".$grille['IdCritere']."]\" value=\"".$noteTemp."\" min=\"0\" max=\"".$grille['noteMaxCritere']."\" step=\"0.25\" placeholder=\"note\" required> /".$grille['noteMaxCritere'];
                    
                }
            else
                echo "<input type=\"number\" name=\"notes[".$grille['IdCritere']."]\" value=\"".$noteTemp."\" min=\"0\" max=\"".$grille['noteMaxCritere']."\" step=\"0.25\" placeholder=\"note\" disabled> /".$grille['noteMaxCritere'];
        ?>
        
    </td>
</tr>