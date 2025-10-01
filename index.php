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
    require_once "./Utils/Status.php";
    require_once "./CONTROLLERS/ControllerDefenseScheduling.php";
    require_once "./CONTROLLERS/SalleController.php";

    try
    {
        $start = time();
        error_log("getting pdo");
        $pdo = DB::connect();
        error_log("havepdo");
        $time = (time() - $start);
        error_log("Get PDO in $time seconds");
    }
    catch(Exception $e)
    {
        error_log($e);
        exit;
    }


    $userController = new CUserController($pdo);
    $adminController = new CAdminController($pdo);
    $schedulingController = new CControllerDefense($pdo);
    $SalleController = new CSalleController($pdo);

    $action = $_GET["action"] ?? $_POST["action"] ?? "";

    if(!session_is_valid() && $action != "login")
    {
        header("Location: ?action=login");
        exit;
    }
    else if(session_is_valid())
    {
        if(time() - $_SESSION["start_time"] > 7200 && $action != "logout")
        {
            //connecté depuis 2h, session expiré, on QUIT
            header("Location:?action=logout");
            exit;
        }
    }

    if($action != "grille")
    {
        unset(
            $_SESSION["action"],
            $_SESSION["idType"],
            $_SESSION["modification"],
            $_SESSION["IdEtudiant"]
        );
    }
        
    switch($action)
    {

        /**GESTION GRILLE */
        case "Grille":
            $adminController->Grille();
            break;

        case "ChangeGrille":
            $adminController->ChangeGrille();
            break;

        case "addColumn":
            $adminController->UpdateSectionWithNewColumn();
            break;


        case "rmColumn":
            $adminController->RmSectionWithNewColumn();
            break;

        case "addSection":
            $adminController->UpdateGrilleWithNewSection();
            break;

        case "rmSection":
            $adminController->RmGrilleWithNewSection();
            break;
        /**************** */
        /**SALLE*/

        case 'Salles':
            $SalleController->list();
            break;
        case 'AjouterSalle':
            $SalleController->add();
            break;
        case 'SupprimerSalle':
            $SalleController->delete($_GET['id']);

        /*********/

        case "Soutenances":
            $adminController->Soutenances();
            break;

        /**Login/Logout */

        case "login":
            $userController->login();
            break;

        case "logout":
            session_unset();
            session_destroy();
            header("Location: ?action=login");
            break;

        /*************** */
            
        case "Switch":
            $adminController->Switch();
            break;

        /*Gestion étudiant/professeur*/

        case "RetirerProf":
            $adminController->RetirerProf();
            break;

        case "AjouterProf":
            $adminController->AjouterProf();
            break;

        case "RetirerEtu":
            $adminController->RetirerEtu();
            break;
            
        case "AjouterEtu":
            $adminController->AjouterEtu();
            break;

        /******************************/

        case "SoutenanceEtudiant":
            $userController->soutenanceEleve();
            break;

        case "grille":
            $userController->grille();
            break;

        case "fakepost":
            $userController->fakepost();
            break;

        /**Panification soutenances*/ 

        case "PlanifierSoutenances":
            $schedulingController->schedulingDefense();
            break;

        case "AjouterSoutenance":
            $schedulingController->planNewDefense();
            break;

        case "ModifierSoutenance":
            $schedulingController->updatePlannedDefense();
            break;

        case "SupprimerSoutenance":
            $schedulingController->deletePlannedDefense();
            break;

        /************************* */

        case "filterGrille":
            $adminController->filter();
            break;
            
        case "parametre":
            $userController->param();
            break;
        case "pageC":
            $userController->afficherGrilles($_GET['id']);
            break;
            
        case "Analyse":
            include __DIR__ . "/VIEWS/admin/analyse.php";
            break;

        case "EnregistrerGrille":
            $userController->saveGrille();
            break;
            
        default:
            if($_SESSION["mode"] == "Admin")
                $adminController->AdminIndex();
            else
                $userController->index();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>