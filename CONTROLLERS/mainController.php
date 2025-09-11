<?php

    require_once "./MODELS/EnseignantModel.php";

    class CMainController
    {

        private CEnseignantModel $model;

        public function __construct(PDO $pdo)
        {
            $this->model = new CEnseignantModel($pdo);
        }
        public function index() 
        {

            include __DIR__ . "/../VIEWS/index.php";
        }

        public function AdminIndex()
        {
            $rows = $this->model->GetGrilleOfProf();

            echo "ROWSSSSSSSS<br>";
            print_r($rows);
            include __DIR__ . "/../VIEWS/admin/adminIndex.php";
        }
    }
?>