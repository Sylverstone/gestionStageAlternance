<?php
    require_once "./CONTROLLERS/mainController.php";

    $c = new CMainController("pdo");

    $action = $_GET["action"] ?? "";

    switch($action)
    {
        case "2":
            $c->showPage2();
            break;
        default :
            $c->pub();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>