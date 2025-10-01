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
        ?>
        <input type="number" name="notes[<?= $grille['IdCritere'] ?>]" value="<?= $noteTemp ?>" min="0" max="<?=$grille["noteMaxCritere"]?>" step="0.25" placeholder="note" required> /<?=$grille["noteMaxCritere"]?>
    </td>
</tr>