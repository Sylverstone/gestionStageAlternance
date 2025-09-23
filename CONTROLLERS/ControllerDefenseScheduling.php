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
                exit;
            }
            
            include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenance.php";
        }

        public function deletePlannedDefense() {
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                if (!empty($_POST["defenseType"])) {
                    $defenseType = htmlspecialchars($_POST["defenseType"]);
                    if ($defenseType == "stage") {
                        $this->m_model->removeStageDefense();
                    } else {
                        $this->m_model->removeEnglishDefense();
                    }
                }
                exit;
            }
            
            include __DIR__ . "/../VIEWS/admin/planificationSoutenances/supprimerSoutenance.php";
        }

        public function updatePlannedDefense() {
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                if (!empty($_POST["defenseType"])) {
                    $defenseType = htmlspecialchars($_POST["defenseType"]);
                    if ($defenseType == "stage") {
                        $this->m_model->modifyStageDefense();
                    } else {
                        $this->m_model->modifyEnglishDefense();
                    }
                }
                exit;
            }
            
            include __DIR__ . "/../VIEWS/admin/planificationSoutenances/modificationSoutenance.php";
        }
    }
?>