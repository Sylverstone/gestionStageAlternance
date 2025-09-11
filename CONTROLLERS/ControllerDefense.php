<?php

    require_once "./MODELS/ModelDefense.php";
//Controller de planification des soutenances (ajout, modif, suppr)
    class CControllerDefense
    {

        private CModel $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModel($pdo);
        }

        public function planNewDefense() {
            if (!empty($_POST["defenseType"])) {
                $defenseType = htmlspecialchars($_POST["defenseType"]);
                if ($defenseType = "stage") {
                    $this->m_model->addStageDefense();
                } else {
                    $this->m_model->addEnglishDefense();
                }
            }
        }

        public function deletePlannedDefense() {
            if (!empty($_POST["defenseType"])) {
                $defenseType = htmlspecialchars($_POST["defenseType"]);
                if ($defenseType = "stage") {
                    $this->m_model->removeStageDefense();
                } else {
                    $this->m_model->removeEnglishDefense();
                }
            }
        }
    }
?>