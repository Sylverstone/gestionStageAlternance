<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once "./MODELS/EtudiantModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/admin.php";

    class CAdminController
    {
        private CModelTeacher $m_model;
        private CModelStudent $m_etuModel;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);

            $this->m_etuModel = new CModelStudent($pdo);
        }

        public function AdminIndex()
        {
            if(canAccessAdmin())
                include __DIR__ . "/../VIEWS/admin/index.php";
            else
                header("Location: /");
        }

        public function ajout()
        {
            include __DIR__ . "/../VIEWS/admin/defenseScheduling.php";
        }

        public function filter()
        {
            if(canAccessAdmin())
            {
                $filter = $_GET["filter"] ?? "d_date";
                
                if($filter != "d_date")
                {
                    $arrangement = $_GET["arr"] ?? "";
                    $filter = $arrangement . $filter;
                }

                //on récupère les filtre avec $_SESSION[filter]
                $soutenances = $this->m_model->GetGrilleTeachers($filter,$_SESSION["filter"] ?? []);
                foreach($soutenances as $soutenance){
                    include __DIR__ . "/../VIEWS/admin/Utils/affichageGrille.php";
                }
            }
            else
                echo "";
        }
        public function Switch()
        {
            $to = $_GET["to"] ?? "";
            if($to == "")
                return;

            switch ($to) {
                case 'Enseignant':
                    $_SESSION["mode"] = "Enseignant";
                    break;

                case "Admin":
                    $_SESSION["mode"] = "Admin";
                    break;

                default:
                    # code...
                    break;
            }

            header("Location: /");
        }
        
        public function Soutenances()
        {
            if(canAccessAdmin())
            {
                $filter = $_GET["filter"] ?? "d_date";
                
                if($filter != "d_date")
                {
                    $arrangement = $_GET["arr"] ?? "";
                    $filter = $arrangement . $filter;
                }

                $postFilter = $_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : [];
                //sert pour récupérer les filtres plus tard
                $_SESSION["filter"] = $postFilter;
                $soutenances = $this->m_model->GetGrilleTeachers($filter,$postFilter);
                include __DIR__ . "/../VIEWS/admin/soutenances.php";
            }
            else
                header("Location: /");

        }

        public function RetirerProf()
        {

            if(canAccessAdmin())
            {
                if (isset($_GET["id"]))
                {
                    try {
                        $this->m_model->DeleteEnseignant($_GET["id"]);
                        header("Location: index.php?action=RetirerProf");                       //code...
                    } catch (PDOException $e) {
                        $errorCode = errorCode::UnknowError;

                        if($e->getCode() == errorCode::IntegrityViolation->value)
                            $errorCode = errorCode::CannotDeleteTeacher;
                        
                        error_log($e->getCode());
                        header("Location:?action=RetirerProf&errorCode=".$errorCode->value);
                        exit;
                    }

                }
                else
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $profs = $this->m_model->GetAllEnseignants($search);
                    $errorCode = errorCode::from((int)($_GET["errorCode"] ?? 0)) ?? errorCode::NoError;
                    include __DIR__ . "/../VIEWS/admin/retirer_prof.php";
                }
            }
            else
            {
                header("Location: /");
            }
        }

        public function AjouterProf()
        {
            if(canAccessAdmin())
            {

                if($_SERVER["REQUEST_METHOD"] === "POST")
                {
                    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mail']))
                    {
                        $this->m_model->AddEnseignant($_POST['nom'],$_POST['prenom'],$_POST['mail']);
                        header("Location: index.php?action=RetirerProf");
                        exit;
                    }
                    
                    header("Location:/");
                    exit;
                    
                }
                //Affichage
                include __DIR__ . "/../VIEWS/admin/ajouter_prof.php";
            }
            else
            {
                header("Location: /");
            }
        }

        public function RetirerEtu()
        {
            if(canAccessAdmin())
            {
                if (isset($_GET["id"]))
                {
                    try
                    {
                        $this->m_etuModel->DeleteEtudiant($_GET["id"]);
                        header("Location: index.php?action=RetirerEtu");
                        exit;
                    }
                    catch(PDOException $e)
                    {
                        $errorCode = errorCode::UnknowError;

                        if($e->getCode() == errorCode::IntegrityViolation->value)
                            $errorCode = errorCode::CannotDeleteTeacher;      

                        header("Location:?action=RetirerEtu&errorCode=".$errorCode->value);
                        exit;                    
                    }
                }
                else
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $etus = $this->m_etuModel->GetAllEtudiants($search);
                    $errorCode = errorCode::from((int)($_GET["errorCode"] ?? 0)) ?? errorCode::NoError;

                    include __DIR__ . "/../VIEWS/admin/SupprimerEtudiant.php";
                }
            }
            else
            {
                header("Location: /");
            }
        }

        public function AjouterEtu()
        {
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mail']))
                    {
                        $this->m_etuModel->AddEtudiant($_POST['nom'],$_POST['prenom'],$_POST['mail']);
                        header("Location: ?action=RetirerEtu");
                        exit;
                    }
                    header("Location:/");
                    exit;
                }
                //Affichage
                include __DIR__ . "/../VIEWS/admin/AjouterEtudiant.php";
            }
            else
            {
                header("Location: /");
            }
        }
    }