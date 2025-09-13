<?php

    require_once "./MODELS/EnseignantModel.php";

    class CMainController
    {

        private CModelTeacher $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
        }
        public function index() 
        {

            include __DIR__ . "/../VIEWS/users/index.php";
        }

        public function AdminIndex()
        {
            

            include __DIR__ . "/../VIEWS/admin/adminIndex.php";
        }

        public function Soutenances()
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

        public function login()
        {
            echo "LOG YOU";
            

            $_SESSION["mail"] = "C_OK";
            include __DIR__ . "/../VIEWS/login/login.php";
        }
    }
?>