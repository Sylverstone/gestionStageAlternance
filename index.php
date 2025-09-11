<?php
    require_once "./CONTROLLERS/mainController.php";
    require_once "./CONFIG/connection.php";

    $pdo = getPDO();

    $c = new CMainController($pdo);

    $action = $_GET["action"] ?? "";

    switch($action)
    {
        case "admin":
            $c->AdminIndex();
            break;
        default :
            $c->index();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>