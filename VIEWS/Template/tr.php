<tr>
    <td>
        <textarea name="CritereEval<?=$iter?>" rows="5" cols="30"><?=$data["descCourte"]?></textarea>
    </td>
    <td>
        <textarea name="DescriptionCritereEval<?=$iter?>" rows="5" cols="40"><?=$data["descLongue"]?></textarea>
    </td>
    <td>
        <input type="number" name="NoteCritereEval<?=$iter?>" value="<?=$data["noteMaxCritere"]?>" min=0.5 step="0.25">
    </td>
</tr>