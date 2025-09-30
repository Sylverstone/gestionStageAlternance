<tfoot>
    <tr>
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event)" class="addCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) >= 5 ? "disabled" : ""?>>
                rajouter critère
            </button>
        </td>        
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event,false)" class="rmCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) <= 1 ? "disabled" : ""?>>
                retirer un critère
            </button>
        </td>
    </tr>                        
</tfoot>