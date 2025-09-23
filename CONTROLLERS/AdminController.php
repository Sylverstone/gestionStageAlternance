<?php

    require_once "./MODELS/EnseignantModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/admin.php";

    class CAdminController
    {
        private CModelTeacher $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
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
    }
