<?php
    require_once "./Utils/admin.php";
    require_once "./MODELS/ModelDefenseScheduling.php";
//Controller de planification des soutenances (ajout, modif, suppr)
    class CControllerDefense
    {

        private CModelDefenseScheduling $m_model;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelDefenseScheduling($pdo);
        }

        //passage d'un fichier à l'autre
        public function schedulingDefense() {
            if(canAccessAdmin())
            {
                if(!empty($_GET["defenseType"]))
                    $defenseType = htmlspecialchars($_GET["defenseType"]);
                else 
                    $defenseType = "Stage";
                
                if($defenseType == "Stage")
                    $students = $this->m_model->GetStudentWithoutStage();
                elseif ($defenseType=="Anglais") 
                    $students = $this->m_model->GetStudentWithoutEnglish();
                elseif($defenseType == "AllStage")
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $students = $this->m_model->GetAllStudentWithStage($search);
                }
                else
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $students = $this->m_model->GetAllStudentWithEnglish($search);
                }
                include __DIR__ . "/../VIEWS/admin/planificationSoutenances/planifierSoutenances.php";
            } 
            else
                header("Location: /");
        }

        //traitement des données
        public function planNewDefense() 
        {
            //pour le tableau à améliorer 
            $temp = $this->m_model-> GetSoutenance(1);
            $result = $temp['soutenances'];
            $salleTest = $temp['salles'];

            $salle_p = $this->m_model->GetAllSalles();
            $professeur = $this->m_model->GetAllProfesseurs();
            
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                if (!empty($_POST["defenseType"])) {
                    $defenseType = htmlspecialchars($_POST["defenseType"]);
                    if ($defenseType == "Stage") 
                    {
                        $this->m_model->addStageDefense();
                    } else {
                        $this->m_model->addEnglishDefense();
                    }
                    header("Location:?action=AjouterSoutenance&defenseType=$defenseType");
                    exit;
                }
                header("Location:/"); // ?
                exit;
            }
            else
            {
                if($_GET['defenseType'] == "Stage")
                {
                     include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenance.php";
                }
                elseif($_GET['defenseType'] == "Anglais")
                {
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenanceAnglais.php";
                }
            }            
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

                    header("Location: ?action=SupprimerSoutenance");
                    exit;
                }
                header("Location:/");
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

                    header("Location:?action=ModifierSoutenance");
                    exit;
                }
                header("Location:/");
                exit;
            }
            
            include __DIR__ . "/../VIEWS/admin/planificationSoutenances/modificationSoutenance.php";
        }
    }
?>