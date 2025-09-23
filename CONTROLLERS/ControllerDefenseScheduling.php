<?php

    require_once "./MODELS/ModelDefenseScheduling.php";
//Controller de planification des soutenances (ajout, modif, suppr)
    class CControllerDefense
    {

        private CModelDefenseScheduling $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelDefenseScheduling($pdo);
        }

        public function planNewDefense() 
        {

            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                if (!empty($_POST["defenseType"])) {
                    $defenseType = htmlspecialchars($_POST["defenseType"]);
                    if ($defenseType == "stage") {
                        $this->m_model->addStageDefense();
                    } else {
                        $this->m_model->addEnglishDefense();
                    }
    
                }      
                exit;          //traiter les données
            }
            
            include __DIR__ . "/../VIEWS/admin/??";
        }

        public function deletePlannedDefense() {
            if (!empty($_POST["defenseType"])) {
                $defenseType = htmlspecialchars($_POST["defenseType"]);
                if ($defenseType == "stage") {
                    $this->m_model->removeStageDefense();
                } else {
                    $this->m_model->removeEnglishDefense();
                }
            }
        }

        public function updatePlannedDefense() {
            if (!empty($_POST["defenseType"])) {
                $defenseType = htmlspecialchars($_POST["defenseType"]);
                if ($defenseType == "stage") {
                    $this->m_model->modifyStageDefense();
                } else {
                    $this->m_model->modifyEnglishDefense();
                }
            }
        }
    }
?>