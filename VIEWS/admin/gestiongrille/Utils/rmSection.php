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
    if(count($GrilleData) > 1)
    {
        array_pop($GrilleData);
        $_SESSION["GrilleData"] = $GrilleData;
        include __DIR__ . "/../Template/form.php";
    }
}
else
    echo "";