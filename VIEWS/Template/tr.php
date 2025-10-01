<tr>
    <td>
        <textarea name="<?=$sectionId?>CritereEval<?=$iter?>" IdCritere="<?=$data["IdCritere"]?>" rows="5" cols="30" sectionName="<?=$data["titre"]?>"><?=$data["descCourte"]?></textarea>
    </td>
    <td>
        <textarea name="<?=$sectionId?>DescriptionCritereEval<?=$iter?>" rows="5" cols="40"><?=$data["descLongue"]?></textarea>
    </td>
    <td>
        <input type="number" name="<?=$sectionId?>NoteCritereEval<?=$iter?>" value="<?=$data["noteMaxCritere"]?>" min="0.5" step="0.25" onchange="ChangePoint(event)">
    </td>
    <input name="<?=$sectionId?>IdCritere<?=$iter?>" type="hidden" value="<?=$data["IdCritere"]?>" />
</tr>