<?php

include __DIR__ . "/shared.php";

if(canAccessAdmin())
{
    $type = ETypePresentationToStr(ETypePresentation::tryFrom($_GET["type"]));
    if(!$type)
    {
        echo "";
        exit;
    }
    $GrilleData = $_SESSION["GrilleData"];    
    $nbSection = count($GrilleData) + 1;
    $sectionName = "Section {$nbSection}";
    $copyCritere = array_slice($m_templateNewCritere, 0);
    
    $copyCritere["titre"] = $sectionName;

    $GrilleData[$sectionName] = [];
    array_push($GrilleData[$sectionName], $copyCritere);
    $_SESSION["GrilleData"] = $GrilleData;
    
    include __DIR__ . "/../Template/form.php";
    

}
else
    echo "";