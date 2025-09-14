<?php
    
    session_start();
    function session_is_valid()
    {
        return count($_SESSION);
    }

    require_once "./CONTROLLERS/AdminController.php";
    require_once "./CONTROLLERS/UserController.php";
    require_once "./CONFIG/connection.php";
    require_once "./Utils/admin.php";

    
    $pdo = getPDO();

    $userController = new CUserController($pdo);
    $adminController = new CAdminController($pdo);

    $action = $_GET["action"] ?? "";


    if(!session_is_valid() && $action != "login")
    {
        header("Location: ?action=login");
        exit;
    }
    else if(session_is_valid())
        echo "Session is valid" . print_r($_SESSION);

    switch($action)
    {
        case "Soutenances":
            $adminController->Soutenances();
            break;

        case "login":
            $userController->login();
            break;

        case "test":
            echo $_POST["date_h"];
            break;

        case "logout":
            session_unset();
            session_destroy();
            header("Location: ?action=login");
            break;
            
        default :
            if(can_access_admin())
                $adminController->AdminIndex();
            else
                $userController->index();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>