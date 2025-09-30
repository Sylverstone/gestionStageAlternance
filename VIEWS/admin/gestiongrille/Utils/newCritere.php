<?php
include __DIR__ . "/shared.php";

if(canAccessAdmin())
{
    $type = ETypePresentationToStr(ETypePresentation::tryFrom($_POST["type"]));
    if(!$type)
    {
        echo "";
        exit;
    }

    $GrilleData = $_SESSION["GrilleData"];
    $copyTemp = array_slice($m_templateNewCritere, 0);

    $copyTemp["titre"] = $_POST["sectionName"];
    array_push($GrilleData[$_POST["sectionName"]],$copyTemp);
    $_SESSION["GrilleData"] = $GrilleData;

    include __DIR__ . "/../Template/form.php";    
}
else
{
    error_log("else");
    echo "";
}