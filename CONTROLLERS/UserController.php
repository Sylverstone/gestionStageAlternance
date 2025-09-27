<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once "./MODELS/GrilleModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/user.php";
    require_once "./Utils/admin.php";
    require_once __DIR__ . "/../Utils/typeGrille.php";


    class CUserController
    {

        private CModelTeacher $m_model;
        private CModelGrid $m_gridModel;

        private string $ViewsPaths = __DIR__ . "/../VIEWS/";
        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
            $this->m_gridModel = new CModelGrid($pdo);
        }
        public function index() 
        {
            if(canAccessUser())
            {
                $filter = $_GET["filter"] ?? "d_date";
                
                if($filter != "d_date")
                {
                    $arrangement = $_GET["arr"] ?? "";
                    $filter = $arrangement . $filter;
                }

                $soutenances = $this->m_model->GetNextSoutenanceTeacher($filter,$_SESSION["mail"] ?? "mail");
                $ExpiredSoutenances = $this->m_model->GetPastSoutenanceTeacher($filter,$_SESSION["mail"] ?? "mail");
                include __DIR__ . "/../VIEWS/users/index.php";
            }
            else
                header("Location: /");
        }

        private function makeSession(string $mail, string $mdp, bool $isEnseignant, Status $status)
        {
            start_session();
            $UserData = $this->m_model->GetInformation($mail,$mdp, $isEnseignant);
            if(!is_array($UserData))
            {
                return false;
            }
            else
            {
                $_SESSION["nom"] = $UserData["nom"] ?? "Inconnu";
                $_SESSION["mail"] = $UserData["mail"] ?? "Inconnu@hotmail.com";
                $_SESSION["role"] = $status->value;
                $_SESSION["start_time"] = time();
                $_SESSION["mode"] = $status == Status::Enseignant ? "Enseignant" : "Admin";
            }
        }



        public function param()
        {
            if($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $type = (int)$_POST["type"];
                switch ($type) {
                    case 1:
                        //Changement de mot de passe

                        //Le mot de passe stocké en bdd
                        $currentMdpHash = $this->m_model->GetMDP($_SESSION["mail"], $_SESSION["role"] == Status::Secretariat ? 0 : 1)["mdp"] ?? "noMdp";
                        $FieldLastMdpValue = $_POST["AMDP"];

                        if(!password_verify($FieldLastMdpValue,$currentMdpHash))
                        {
                            header("Location:?action=parametre&errorCode=" . errorCode::WrongMDP->value);
                            exit;
                        }

                        $FieldNewPasswordValue = $_POST["NMDP"];
                        $FieldNewPasswordConfirm = $_POST["CNMDP"];

                        if(strcmp($FieldNewPasswordValue,$FieldNewPasswordConfirm) !== 0)
                        {
                            header("Location: ?action=parametre&errorCode=" . errorCode::DifferrentMdp->value);
                            exit;
                        }

                        $role = $_SESSION["role"];

                        $newPasswordHash = password_hash($FieldNewPasswordValue,PASSWORD_DEFAULT);
                        try
                        {
                            $this->m_model->ChangeMDP($_SESSION["mail"], Status::tryFrom($role) ?? Status::Inconnu, $newPasswordHash);
                        }
                        catch(Exception $e)
                        {
                          header("Location:?action=parametre&errorCode=" . errorCode::UnknowError->value);
                          exit;
                        }

                        header("Location:?action=parametre&errorCode=" . errorCode::sucess->value);
                        break;
                    
                    case 2:

                        //Changement d'email
                        $currentMdpHash = $this->m_model->GetMDP($_SESSION["mail"], $_SESSION["role"] == Status::Secretariat ? 0 : 1)["mdp"] ?? "noMdp";
                        $FieldMdpValue = $_POST["MDP"];

                        if(!password_verify($FieldMdpValue,$currentMdpHash))
                        {
                            header("Location:?action=parametre&errorCode=" . errorCode::WrongMDP->value);
                            exit;
                        }

                        $FieldNewMail = $_POST["Nmail"];
                        $FieldConfirmNewMail = $_POST["CNmail"];

                        if(strcmp($FieldConfirmNewMail, $FieldNewMail) !== 0)
                        {
                            header("Location:?action=parametre&errorCode=" . errorCode::DifferentEmail->value);
                            exit;
                        }

                        $role = $_SESSION["role"];
                        try
                        {
                            $this->m_model->ChangeEmail($_SESSION["mail"], $FieldConfirmNewMail,Status::tryFrom($role) ?? Status::Inconnu);   
                            
                            $_SESSION["mail"] = $FieldConfirmNewMail;
                        }
                        catch(Exception $e)
                        {
                            header("Location:?action=parametre&errorCode=" . errorCode::UnknowError->value);
                            exit;
                        }

                        header("Location:?action=parametre&errorCode=" . errorCode::sucess->value);

                        break;
                    default:
                        # code...
                        break;
                }
                exit;
            }
            else
            {
                $errorCode = errorCode::tryFrom($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
                include $this->ViewsPaths . "users/pageParametre.php";
            }
        }

        private function loginUser(string $mail, string $password, bool $isEnseignant = true, Status $statut = Status::Enseignant)
        {
            $data = $this->m_model->GetMDP($mail,$isEnseignant);

            if(password_verify($password,$data["mdp"] ?? "noMdp"))
            {
                //Le mot de passe est bon, on connecte l'enseignant
                $this->makeSession($mail,$data["mdp"] ?? "noMdp", $isEnseignant,$statut);
                header("Location: /");
            }

            else
            {   
                //Le mot de passe est nul, on retourne au login en mettant une erreur
                header("Location: index.php?action=login&errorCode=2&mail=$mail");
            }
        }

        public function login()
        {
            if($_SERVER["REQUEST_METHOD"] == "POST")
            {
                try
                {
                    //On essaie de connecter l'utilisateur
                    $mail = $_POST["mail"];
                    $password = $_POST["mdp"];
                    
                    $data = $this->m_model->GetStatusInBDD($mail);

                    $Status = intToStatus($data["status"] ?? 67);
                    
                    switch ($Status)
                    {
                        case Status::Enseignant :
                            $this->loginUser($mail,$password, true,$Status);
                            break;
                        
                        case Status::Secretariat :
                        case Status::MaitreDesStage :
                            $this->loginUser($mail,$password, false,$Status);
                            break;

                        case Status::Inconnu:
                        default:
                            header("Location: index.php?action=login&errorCode=1");
                            break;
                    }
                }
                //http://localhost:8080/index.php?action=login&errorCode=SQLSTATE[HY000]:%20General%20error:%201267%20Illegal%20mix%20of%20collations%20(utf8mb4_general_ci,IMPLICIT)%20and%20(utf8mb4_0900_ai_ci,IMPLICIT)%20for%20operation%20%27=%27
                catch(Exception $e)
                {
                    header("Location: index.php?action=login&errorCode=" . errorCode::UnknowError->value);
                }
            }
            else
            {
                if(!(canAccessUser() || canAccessAdmin()))
                {
                    // l'utilisateur se connecte                
                    $mail = $_GET["mail"] ?? "";
                    $errorCode = errorCode::tryFrom((int)($_GET["errorCode"] ?? 0)) ?? errorCode::NoError;
                    include __DIR__ . "/../VIEWS/login/login.php";
                }
                else
                {
                    header("Location: /");
                    exit;
                }

            }
            
        }

        public function afficherGrilles($id)
        {
            

            switch ($id)
            {
                case 1:
                    $type = "STAGE";

                    include __DIR__ . "/../VIEWS/users/Page_C_Grilles/pageC.php";
                    break;
                    
                case 2:
                    $type = "PORTFOLIO";
                    include __DIR__ . "/../VIEWS/users/Page_C_Grilles/pageC.php";
                    break;

                case 3:
                    $type = "RAPPORT";
                    include __DIR__ . "/../VIEWS/users/Page_C_Grilles/pageC.php";
                    break;

                case 4:
                    // $type = ETypePresentationToStr(ETypePresentation::tryFrom($_GET["type"]));
                    $type = "SOUTENANCE";
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/Page_C_Grilles/pageC.php";
                    break;

                default:
                    $this->index();
            }
            
        }
    }
?>