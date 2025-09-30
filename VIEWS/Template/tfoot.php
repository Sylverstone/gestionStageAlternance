<tfoot>
    <tr>
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event)" class="addCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) >= 5 ? "disabled" : ""?>>
                Rajouter critère
            </button>
        </td>        
        <td>
            <button type="button" onclick="UpdateSectionWithNewRows(event,false)" class="rmCritere cliquable" sectionName="<?=$sectionName?>" <?=count($datas) <= 1 ? "disabled" : ""?>>
                Retirer un critère
            </button>
        </td>
    </tr>                        
</tfoot>