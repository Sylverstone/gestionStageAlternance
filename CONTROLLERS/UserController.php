<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/user.php";
    require_once "./Utils/admin.php";


    class CUserController
    {

        private CModelTeacher $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
        }
        public function index() 
        {
            if(canAccessUser())
                include __DIR__ . "/../VIEWS/users/index.php";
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

        private function loginUser(string $mail, string $password, bool $isEnseignant, Status $statut = Status::Enseignant)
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
                catch(Exception $e)
                {
                    header("Location: index.php?action=login&errorCode=67");
                }
            }
            else
            {
                if(!(canAccessUser() || canAccessAdmin()))
                {
                    // l'utilisateur se connecte                
                    $mail = $_GET["mail"] ?? "";
                    $errorCode = stringToErrorCode($_GET["errorCode"] ?? "0");
                    include __DIR__ . "/../VIEWS/login/login.php";
                }
                else
                {
                    header("Location: /");
                    exit;
                }

            }
            
        }
    }
?>