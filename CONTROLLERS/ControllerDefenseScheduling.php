<?php
    require_once "./Utils/admin.php";
    require_once "./MODELS/ModelDefenseScheduling.php";
//Controller de planification des soutenances (ajout, modif, suppr)
    class CControllerDefense
    {

        private CModelDefenseScheduling $m_model;
        private CModelStudent $m_etuModel;

        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelDefenseScheduling($pdo);
            $this->m_etuModel = new CModelStudent($pdo);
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
                $errorCode = errorCode::tryFrom($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
                include __DIR__ . "/../VIEWS/admin/planificationSoutenances/planifierSoutenances.php";
            } 
            else
                header("Location: /");
        }

        //traitement des données
        public function planNewDefense() 
        {
            //pour le tableau à améliorer 
           

            $salle_p = $this->m_model->GetAllSalles();
            $professeur = $this->m_model->GetAllProfesseurs();
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {

                if (!empty($_POST["defenseType"])) 
                {
                    $idEtu = $_POST["idEtudiant"];
                    $defenseType = htmlspecialchars($_POST["defenseType"]);
                    try 
                    {
                        
                        if ($defenseType == "Stage") 
                        {
                            $this->m_model->addStageDefense();
                        } else {
                            $this->m_model->addEnglishDefense();
                        }
                        header("Location:?action=PlanifierSoutenances&defenseType=$defenseType");
                        exit;
                    }
                    catch(Exception $e)
                    {
                        header("Location:?action=AjouterSoutenance&idEtu=$idEtu&defenseType=$defenseType&errorCode=" . errorCode::UnknowError->value);
                        exit;
                    }

                }
                header("Location:/"); // ?
                exit;
            }
            else
            {
                $candidat = $this->m_etuModel->GetEtudiantByID((int)$_GET["idEtu"]);
                $errorCode = errorCode::tryFrom($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
                $id = (int)$_GET["idEtu"]; 
                if($_GET['defenseType'] == "Stage")
                {
                    $temp = $this->m_model-> GetAllSoutenanceStage(1);
                    $result = $temp['soutenances'];
                    $salleTest = $temp['salles'];
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenance.php";
                }
                elseif($_GET['defenseType'] == "Anglais")
                {
                    $temp = $this->m_model-> GetAllSoutenanceAnglais(1);
                    $result = $temp['soutenances'];
                    $salleTest = $temp['salles'];
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/ajoutSoutenanceAnglais.php";
                }
            }            
        }

        public function deletePlannedDefense() 
        {
            if ($_SERVER["REQUEST_METHOD"] == "GET")
            {
               
                if (!empty($_GET["defenseType"])) {
                    $defenseType = $_GET["defenseType"];
                    try {
                        
                        if ($defenseType == "AllStage") {
                            $this->m_model->removeStageDefense($_GET['idEtu']);
                        } else {
                            $this->m_model->removeEnglishDefense($_GET['idAnglais']);
                        }

                        header("Location:?action=PlanifierSoutenances&defenseType=$defenseType");
                        exit;
                    } catch (Exception $e) {
                        //throw $th;
                        header("Location:?action=PlanifierSoutenances&defenseType=$defenseType&errorCode=" . errorCode::cannotDeleteSoutenance-> value);
                        exit;
                    }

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
                    try {
                        $candidat = $this->m_etuModel->GetEtudiantByID($_GET["idEtu"]);
                       
                        if ($defenseType == "Stage") {
                            $this->m_model->modifyStageDefense();
                        } else {
                            echo $defenseType;
                            $this->m_model->modifyEnglishDefense();
                        }
                        
                        header("Location:?action=PlanifierSoutenances&defenseType=All$defenseType");
                        exit;                        //code...
                    } catch (Exception $e) {
                        header("Location:?action=PlanifierSoutenances&defenseType=All$defenseType&errorCode=" . errorCode::cannotModifySoutenance->value);
                    }

                }
                
                header("Location:/");
                exit;
            }
            else
            {
                $salle_p = $this->m_model->GetAllSalles();
                $professeur = $this->m_model->GetAllProfesseurs();

                $candidat = $this->m_etuModel->GetEtudiantByID($_GET["idEtu"]);
                if($_GET["defenseType"] =="AllStage")
                {
                    $temp = $this->m_model-> GetAllSoutenanceStage(1);
                    $result = $temp['soutenances'];
                    $salleTest = $temp['salles'];
                    
                    $info = $this->m_model->GetSoutenance($_GET['idEtu']);
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/modificationSoutenance.php";
                }
                elseif($_GET["defenseType"]=="AllAnglais")
                {
                    $temp = $this->m_model-> GetAllSoutenanceAnglais(1);
                    $result = $temp['soutenances'];
                    $salleTest = $temp['salles'];

                    $info = $this->m_model->GetSoutenanceAnglais($_GET['idEtu']);
                    include __DIR__ . "/../VIEWS/admin/planificationSoutenances/modificationSoutenanceAnglais.php";
                }
            }
        }
    }
?>