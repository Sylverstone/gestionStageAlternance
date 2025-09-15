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

    try
    {
        $pdo = getPDO();
    }
    catch(Exception $e)
    {
        exit;
    }
    

    $userController = new CUserController($pdo);
    $adminController = new CAdminController($pdo);

    $action = $_GET["action"] ?? "";


    if(!session_is_valid() && $action != "login")
    {
        header("Location: ?action=login");
        exit;
    }
    else if(session_is_valid())
    {
        if(time() - $_SESSION["start_time"] > 18000 && $action != "logout")
        {
            //connecté depuis 5h, session expiré, on QUIT
            header("Location:?action=logout");
            exit;
        }
    }
        

    switch($action)
    {
        case "Soutenances":
            $adminController->Soutenances();
            break;

        case "login":
            $userController->login();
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