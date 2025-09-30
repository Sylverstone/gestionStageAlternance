<tfoot>
    <tr>
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event)" class="addCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) >= 5 ? "disabled" : ""?>>
                New column
            </button>
        </td>        
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event,false)" class="rmCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) <= 1 ? "disabled" : ""?>>
                Remove column
            </button>
        </td>
    </tr>                        
</tfoot>