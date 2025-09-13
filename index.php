<?php
    session_start();
    function sesssion_is_valid()
    {
        return count($_SESSION);
    }

    
    require_once "./CONTROLLERS/mainController.php";
    require_once "./CONFIG/connection.php";

    
    $pdo = getPDO();

    $c = new CMainController($pdo);

    $action = $_GET["action"] ?? "";


    echo session_status() . "<br\>";
    if(!sesssion_is_valid())
        $action = "login";
    else
        echo "Session is valid" . print_r($_SESSION);

    switch($action)
    {
        case "admin":
            $c->AdminIndex();
            break;

        case "Soutenances":
            $c->Soutenances();
            break;

        case "login":
            $c->login();
            break;

        case "test":
            echo $_POST["date_h"];
            break;

        case "destroySession":
            session_unset();
            session_destroy();
            
        default :
            $c->index();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>