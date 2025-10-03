<?php

include __DIR__ . "/shared.php";

if(canAccessAdmin())
{
    error_log("Updating");
    $type = ETypePresentationToStr(ETypePresentation::tryFrom($_POST["type"]));
    if(!$type)
    {
        echo "";
        exit;
    }
    $GrilleData = $_SESSION["GrilleData"];
    $copyTemp = array_slice($m_templateNewCritere, 0);

    array_pop($GrilleData[$_POST["sectionName"]]);
    $_SESSION["GrilleData"] = $GrilleData;
    include __DIR__ . "/../Template/form.php";
    
}
else
{
    echo "";
}