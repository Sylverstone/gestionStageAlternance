<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once "./MODELS/GrilleModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/user.php";
    require_once "./Utils/admin.php";
    require_once "./Utils/CStudentGridInfos.php";
    require_once "./Utils/CTeacherInfo.php";

    class CUserController
    {

        private CModelTeacher $m_model;
        private CModelGrid $m_gridModel;
        private CModelStudent $m_studentModel;

        private CModelTeacher $m_teacherModel;
        private string $ViewsPaths = __DIR__ . "/../VIEWS/";
       
        public function __construct(PDO $pdo)
        {
            $this->m_studentModel = new CModelStudent($pdo);
            $this->m_model = new CModelTeacher($pdo);
            $this->m_gridModel = new CModelGrid($pdo);
            $this->m_teacherModel = new CModelTeacher($pdo);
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
                $_SESSION["id"] = $this->m_model->GetID($UserData["mail"] ?? "")["IdEnseignant"];
                $_SESSION["nom"] = $UserData["nom"] ?? "Inconnu";
                $_SESSION["mail"] = $UserData["mail"] ?? "Inconnu@hotmail.com";
                $_SESSION["role"] = $status->value;
                $_SESSION["start_time"] = time();
                $_SESSION["mode"] = $status == Status::Enseignant ? "Enseignant" : "Admin";
            }
        }

        public function fakepost()
        {

            foreach($_GET as $key => $value)
            {
                if($key == "nextAction")
                    $_SESSION["action"] = $value;
                else
                    $_SESSION[$key] = $value;
            }

            header("Location: ?action={$_SESSION['action']}");
            exit;
        }

        public function grille()
        {
            if($_SESSION["modification"] == 1 && !$this->m_model->TeacherCanModifyGrille(ETypePresentation::from($_SESSION["type"]), $_SESSION["IdEtudiant"], $_SESSION["id"],$_SESSION["idType"] ))
            {
                echo "Tricheur";
                exit;
            }
            echo $_SESSION["type"] . " " . $_SESSION["modification"];
            exit;
        }
        
        public function remonteGrille()
        {
            $IdEvalAnglais = $_POST["IdEvalAnglais"];
            $IdEvalPortfolio = $_POST["IdEvalPortfolio"];
            $IdEvalStage = $_POST["IdEvalStage"];

            $this->m_gridModel->remonteGrille($IdEvalStage, $IdEvalPortfolio, $IdEvalAnglais);
        }

        public function soutenanceEleve()
        {
            if($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST["remonte"]))
            {
                foreach($_POST as $key => $value)
                {
                    $_SESSION[$key] = $value;
                }

                header("Location:?action=SoutenanceEtudiant");
                exit;
            }

            if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["remonte"]))
            {
                $this->remonteGrille();

                header("Location:?action=SoutenanceEtudiant");
                exit;
            }

            if(!canAccessUser())
            {
                error_log("Quit user");
                header("Location:/");
                exit;
            }            

            if(!isset($_SESSION["idEtudiant"]))
            {
                error_log("Quit id");
                header("Location:/");
                exit;
            }

            $id = $_SESSION["idEtudiant"];
            if(!$this->m_model->TeacherCanSeeDefenseOfStudent($id,$_SESSION["id"] ?? 10000000))
            {
                error_log("Cannot see");
                header("Location:/");
                exit;
            }

            $data = $this->m_studentModel->GetGrille((int)$id, $_SESSION["mail"] ?? "mail");
            $isBut3 = $data["but3"];
            error_log("fetch");
            $IdStudent = $data["IdEtudiant"];
            $IdEvalPortfolio = $data["IdEvalPortfolio"];
            $IdEvalStage = $data["IdEvalStage"];
            $IdEvalAnglais = $data["IdEvalAnglais"];
            $IdEvalSoutenance = $data["IdEvalSoutenance"];
            $idEvalRapport = $data["IdEvalRapport"];
            $StudentName = $data['Nom Étudiant'];
            $CurrentDate = time();

            // Informations sur le stage
            $StageDate = $data['Date et Heure Soutenance Stage'];
            $StageRoom = $data['Salle Soutenance Stage'];
            
            
            $EnseignantCible = $data['enseignantCible'];
            $statutEnseignantCible = $data["Statut"];
            $AutreEnseignant = $data['autre Enseignant'];
            $CompanyName = $data['Nom Entreprise'];
            $InternshipSupervisor = $data['Maitre de Stage'];
            $IsSupervisorPresent = $data['Presence Maitre de Stage'];
            $IsPresentationConfidential = $data['Soutenance Confidentielle'];

            $DateTimeStage = new DateTime($StageDate);
            $DateStage = $DateTimeStage->format('Y-m-d');
            $TimeStage = $DateTimeStage->format('H:i');

            // Informations sur la soutenance en anglais
            $EnglishExist = $data['Salle Soutenance Anglais'] != NULL;
            $EnglishDate = $data['Date et Heure Soutenance Anglais'];
            $EnglishRoom = $data['Salle Soutenance Anglais'];
            $EnglishStatus = $data['Statut Soutenance Anglais'];

            $DateTimeEnglish = new DateTime($EnglishDate);
            $DateEnglish = $DateTimeEnglish->format('Y-m-d');
            $TimeEnglish = $DateTimeEnglish->format('H:i');

            // Informations sur le portfolio
            $YearPortfolio = $data['Année Portfolio'];

            $PortfolioStatus = ENoteStatus::tryFrom($data['Statut Portfolio']);
            $StageStatus = ENoteStatus::tryFrom($data['StatutStage']);
            // Informations sur le rapport de stage
            $StatusRapport = ENoteStatus::tryFrom($data['Statut Rapport de Stage']);
            $StatusSoutenance = ENoteStatus::tryFrom($data["Statut Soutenance Stage"]);
            $StatusAnglais = ENoteStatus::tryFrom($data["Statut Soutenance Anglais"]);

            // -------------------------------------------------------

            // Création des objets avec les valeurs retournées par la requête
            $StudentDataInternship = new CStudentGridInfos($StudentName, $CompanyName, $InternshipSupervisor, $IsSupervisorPresent, $IsPresentationConfidential, $DateStage, $TimeStage, $StageRoom, ETypePresentation::Internship, $StageStatus);
            $StudentDataPortfolio = new CStudentGridInfos($StudentName, $CompanyName, $InternshipSupervisor, false, false, $DateStage, $TimeStage, $StageRoom, ETypePresentation::Portfolio, $PortfolioStatus);
            $StudentDataEnglish = $EnglishStatus != NULL ? new CStudentGridInfos($StudentName, $CompanyName, $InternshipSupervisor, false, false, $DateEnglish, $TimeEnglish, $EnglishRoom, ETypePresentation::English, ENoteStatus::from($EnglishStatus)) 
                                                            : NULL;

            $teacherInfo = new CTeacherInfo($statutEnseignantCible == "Tuteur" ? ETeacherStatus::Tuteur : ETeacherStatus::SecondEnseignant, $EnseignantCible);

            // Gestion des soutenances à venir
            $hasUpcomingInternship = strtotime($StudentDataInternship->getPresentationDate()) > $CurrentDate;
            $hasUpcomingPortfolio = strtotime($StudentDataPortfolio->getPresentationDate()) > $CurrentDate;
            $hasUpcomingEnglish = $StudentDataEnglish != NULL ? strtotime($StudentDataEnglish->getPresentationDate()) > $CurrentDate : false;
            $hasUpcoming = $hasUpcomingInternship || $hasUpcomingPortfolio || $hasUpcomingEnglish;

            // Gestion des soutenances passées
            $hasPastInternship = strtotime($StudentDataInternship->getPresentationDate()) < $CurrentDate;
            $hasPastPortfolio = strtotime($StudentDataPortfolio->getPresentationDate()) < $CurrentDate;
            $hasPastEnglish = $StudentDataEnglish != NULL ? strtotime($StudentDataEnglish->getPresentationDate()) < $CurrentDate : false;
            $hasPast = $hasPastInternship || $hasPastPortfolio || $hasPastEnglish;

            $param = $this->m_teacherModel->GetParametrage();

            $canRemonteNote = $param["remonteManuelle"] && $StageStatus === ENoteStatus::Bloquee && $PortfolioStatus === ENoteStatus::Bloquee && (($EnglishExist && $StatusAnglais === ENoteStatus::Bloquee) || !$EnglishExist);
            
            include __DIR__ . "/../VIEWS/users/soutenanceEtudiant.php";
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
                    $password = $_POST["password"];
                    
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

        public function grilleElevePublic()
        {
            if(!(isset($_GET["q"]) && isset($_GET["l"])))
            {
                header("Location:/");
                exit;
            }

            $hash = $_GET["q"];
            $mail = $_GET["l"];

            $nomInBD = $this->m_studentModel->GetNameByMail($mail);
            $idInBD = $this->m_studentModel->GetIDByMail($mail);

            if(!(password_verify($mail . $idInBD . $nomInBD, $hash)))
            {
                header("Location:/");
                exit;
            }

            $id = $this->m_studentModel->GetIDByMail($mail);

            header("Location:?action=getCSV&IdEtudiant=$id");
            exit;
        }


        public function reloadGrille()
        {
            $eType = ETypePresentation::tryFrom($_SESSION["type"] ?? 0);
            if(!$eType)
            {
                error_log("exit 3");
                header("Location:/");
                exit;
            }
            $type = ETypePresentationToStr($eType);

            $idEtu = $_SESSION["IdEtudiant"];
            $idEval = $_SESSION["idType"];
            $canModif = $_SESSION["modification"];

            switch ($eType)
            {
                case ETypePresentation::EvaluationStage:
                    $Grille = $this->m_gridModel->getModelGrille($type);

                    $notesStage = $this->m_gridModel->getSoutenanceRapportNote($idEval);                    
                    $noteMaxRapp = $this->m_gridModel->getNoteMaxModel($notesStage["modelEvalRapport"]);
                    $noteMaxSout = $this->m_gridModel->getNoteMaxModel($notesStage["modelEvalSoutenance"]);
                    $noteRapp = $notesStage['noteRapport'];
                    $noteSout = $notesStage['noteSoutenance'];
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;
                    
                case ETypePresentation::Portfolio:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                case ETypePresentation::RapportInternship:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                case ETypePresentation::DefenseInternship:
                    // $type = ETypePresentationToStr(ETypePresentation::tryFrom($_GET["type"]));
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;
                
                case ETypePresentation::English:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                default:
                    $this->index();
            }
        }

        public function afficherGrilles()
        {
            
            if($_SERVER["REQUEST_METHOD"] === 'POST')
            {
                foreach($_POST as $key => $val)
                {
                    $_SESSION[$key] = $val;
                }
                header("Location:?action=grille");
                exit;
            }

            if(!isset($_SESSION["type"]))
            {
                error_log("exit 1");
                header("Location:/");
                exit;
            }

            if(!isset($_SESSION["IdEtudiant"]) || !isset($_SESSION["idType"]) || !isset($_SESSION["modification"]))
            {
                error_log("exit 2");
                header("Location:/");
                exit;
            }

            $eType = ETypePresentation::tryFrom($_SESSION["type"] ?? 0);
            if(!$eType)
            {
                error_log("exit 3");
                header("Location:/");
                exit;
            }
            $type = ETypePresentationToStr($eType);

            $idEtu = $_SESSION["IdEtudiant"];
            $idEval = $_SESSION["idType"];
            $canModif = $_SESSION["modification"];

            if($canModif === 1 && !$this->m_teacherModel->TeacherCanModifyGrille($eType,$idEtu,$_SESSION["id"],$idEval))
            {
                error_log("exit 4");
                header("Location:/");
                exit;
            }
            $afficherRemonte = $this->m_gridModel->isRemonteManuelle();
            if ($this->m_gridModel->canModify($idEval,$type))
                $canModif = 0;
            $candidat = $this->m_studentModel->GetEtudiantByID($idEtu);

            switch ($eType)
            {
                case ETypePresentation::EvaluationStage:
                    $Grille = $this->m_gridModel->getModelGrille($type);

                    $notesStage = $this->m_gridModel->getSoutenanceRapportNote($idEval);                    
                    $noteMaxRapp = $this->m_gridModel->getNoteMaxModel($notesStage["modelEvalRapport"]);
                    $noteMaxSout = $this->m_gridModel->getNoteMaxModel($notesStage["modelEvalSoutenance"]);
                    $noteRapp = $notesStage['noteRapport'];
                    $noteSout = $notesStage['noteSoutenance'];
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;
                    
                case ETypePresentation::Portfolio:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                case ETypePresentation::RapportInternship:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                case ETypePresentation::DefenseInternship:
                    // $type = ETypePresentationToStr(ETypePresentation::tryFrom($_GET["type"]));
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;
                
                case ETypePresentation::English:
                    $Grille = $this->m_gridModel->getModelGrille($type);
                    include __DIR__ . "/../VIEWS/users/pageC.php";
                    break;

                default:
                    $this->index();
            }
            
        }

        public function saveGrille()
        {
            if (isset($_POST['notes'])) 
            {
                $notes = $_POST["notes"];
                $commentaire = $_POST["commentaire"];
                $idEtu = $_POST["idEtu"];
                $idEval = $_POST["idEval"];
                $type = $_POST["type"];
                $note = $_POST["total"];

                if ($_POST['submitAction'] === "valider") 
                {
                    $this->m_gridModel->saveGrille($notes, $idEval, $idEtu, $type, $note, $commentaire,1);
                } 
                elseif ($_POST['submitAction'] === "enregistrer") 
                {
                    $this->m_gridModel->saveGrille($notes, $idEval, $idEtu, $type, $note, $commentaire,0);
                }
            }
            elseif (isset($_POST['submitAction']))
            {
                $idEval = $_POST["idEval"];
                $type = $_POST["type"];

                if ($_POST['submitAction'] === "debloquer")
                    $this->m_gridModel->debloquerEval($idEval,$type);
            }
            
            //header("Location: /index.php?action=pageC&id=4");
            header("Location:?action=grille");
            exit;
        }
    }
?>