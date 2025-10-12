<?php
    

    require_once "./Utils/calendar.php";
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
    require_once "./CONTROLLERS/AnalyseController.php";
    require_once "./CONTROLLERS/NoConnectionController.php";

    $action = $_GET["action"] ?? $_POST["action"] ?? "";
    if($action == "noConnection")
        $action = "";

    try
    {
        $start = time();
        error_log("getting pdo");
        $pdo = DB::connect();
        error_log("havepdo");
        $time = time() - $start;
        error_log("Get PDO in $time seconds");

        $userController = new CUserController($pdo);
        $adminController = new CAdminController($pdo);
        $schedulingController = new CControllerDefense($pdo);
        $SalleController = new CSalleController($pdo);
        $AnalyseController = new CAnalyseController($pdo);
    }
    catch(Exception $e)
    {

        $action = "noConnection";
        error_log("no connection");
    }

    /*

    ///Décommentez cette section si vous souhaitez réintialiser tout les mots de passes des utilisateurs a leur nom de famille
    $stmt = $pdo->query("SELECT * FROM enseignants");
    $enseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($enseignants as $enseignant)
    {
        $stmt = $pdo->prepare("UPDATE enseignants SET mdp = ? WHERE IdEnseignant = ?");
        $stmt->execute([password_hash(strtolower($enseignant["nom"]), PASSWORD_DEFAULT), $enseignant["IdEnseignant"]]);
    }

    $stmt = $pdo->query("SELECT * FROM utilisateursbackoffice");
    $enseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($enseignants as $enseignant)
    {
        $stmt = $pdo->prepare("UPDATE utilisateursbackoffice SET mdp = ? WHERE Identifiant = ?");
        $stmt->execute([password_hash(strtolower($enseignant["nom"]), PASSWORD_DEFAULT), $enseignant["Identifiant"]]);
    }   
    exit;
    */

    if(!session_is_valid() && $action != "login" && $action !== "noConnection" && $action !== "lien" && $action != "getCSV")
    {
        error_log($action);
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

    if($action != "grille" && $action != "EnregistrerGrille")
    {
        unset(
            $_SESSION["action"],
            $_SESSION["idType"],
            $_SESSION["modification"],
            $_SESSION["IdEtudiant"]
        );
    }

    if(!($action == "Grille" || $action == "ChangeGrille"))
    {
        unset($_SESSION["GrilleData"]);
        unset($_SESSION["AncienGrilleData"]);
        unset($_SESSION["typeGrille"]);
    }
        
    if($action != "Calendrier" && $action != "increaseMonth" && $action != "decreaseMonth" && $action != "actualiseCalendar")
    {
        unset($_SESSION["calendar"]);
    }

    switch($action)
    {

        /**CALENDRIER */
        case "Calendrier":
            $adminController->showCalendar();
            break;


        case "r":
            unset($_SESSION["calendar"]);
            header("Location:?action=Calendrier");
            break;

        case "increaseMonth":
            $adminController->increaseMonth();
            break;

        case "decreaseMonth":
            $adminController->decreaseMonth();
            break;

        case "actualiseCalendar":
            $adminController->actualiseCalendar();
            break;

        /***************/


        /**GESTION GRILLE */
        case "Grille":
            $adminController->Grille();
            break;

        case "ChangeGrille":
            $adminController->ChangeGrille();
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
            if(canAccessAdmin() && !($_SERVER["REQUEST_METHOD"] === "POST") || (canAccessAdmin() && isset($_POST["remonte"])))
                $adminController->param();
            else
                $userController->param();
            break;

        case "grille":
            $userController->afficherGrilles();
            break;
            
        case "Analyse":
            $AnalyseController->index();
            break;

        case "EnregistrerGrille":
            $userController->saveGrille();
            break;
            
        case "noConnection":
            CNoConnectionController::noConnection();
            break;

        case "lien":
            $userController->grilleElevePublic();
            break;

        /*Diffusion*/
    
        case "Diffusion":
            $adminController->diffusion();
            break;
        /***********/

        case "getCSV":
            $adminController->downloadGrille();
            break;

        /*ENTREPRISE*/
        case "Entreprise":
            $adminController->gestionEntreprise();
            break;

        case "reloadForm":
            $adminController->reloadForm();
            break;
            
        default:
            
            if($_SESSION["mode"] == "Admin")
                $adminController->AdminIndex();
            else
                $userController->index();
    }  

    /**Résumer en un tableau l'ensemble des grilles à remplir par l'ensemble des profs */
?>