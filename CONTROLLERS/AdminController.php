<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/admin.php";
    require_once __DIR__ . "/ControllerDefenseScheduling.php";

    class CAdminController
    {
        private CModelTeacher $m_model;

        private CControllerDefense $m_scheduling;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
            $this->m_scheduling = new CControllerDefense($pdo);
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
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    $this->m_scheduling->planNewDefense();
                }
                else
                {
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenance.php";
                }
            }                
            else
                header("Location:/");
        }

        public function modifier()
        {
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    $this->m_scheduling->updatePlannedDefense();
                }
                else
                {
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/modificationSoutenance.php";
                }
            }                
            else
                header("Location:/");
        }

        public function supprimer()
        {
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    $this->m_scheduling->deletePlannedDefense();
                }
                else
                {
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/supprimerSoutenance.php";
                }
            }                
            else
                header("Location:/");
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

                $soutenances = $this->m_model->GetGrilleOfProf($filter);
                include __DIR__ . "/../VIEWS/admin/soutenances.php";
            }
            else
                header("Location: /");

        }

        public function planifierSoutenances() {
            if(canAccessAdmin())
            {
                include __DIR__ . "/../VIEWS/admin/planificationSoutenances/planifierSoutenances.php";
            }
            else
            {

            }
            
        }
    }
?>