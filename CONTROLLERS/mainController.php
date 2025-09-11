<?php

    require_once "./MODELS/Model.php";

    class CMainController
    {

        private CModel $model;

        public function __construct(string $pdo)
        {
            $this->model = new CModel($pdo);
        }
        public function pub() 
        {

            include __DIR__ . "/../VIEWS/index.php";
        }

        public function showPage2()
        {
            include __DIR__ . "/../VIEWS/page2.php";
        }

        public function planNewDefense() {
            if (!empty($_POST["defenseType"])) {
                $defenseType = htmlspecialchars($_POST["defenseType"]);
                if ($defenseType = "stage") {
                    $model->addStageDefense();
                } else {
                    $model->addEnglishDefense();
                }
            }
        }
    }
?>