<?php

//Model de planification des soutenances (ajout, modif, suppr)
    class CModelDefenseScheduling
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

//ajouter une soutenance STAGE/PORTFOLIO
        public function addStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']))
            {
                $data = array("presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]),
                      "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                      "date_h" => htmlspecialchars($_POST["date_h"]));
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("INSERT INTO EvalStage ('note', 'commentaireJury', 'presenceMaitreStageApp', 'confidentiel', 'date_h')
            VALUES (?, ?, ?, ?, ?)");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, 'NULL');
            $stmt->bindParam(2, 'NULL');
            $stmt->bindParam(3, $data['presenceMaitreStageApp']);
            $stmt->bindParam(4, $data['confidentiel']);
            $stmt->bindParam(5, $data['date_h']);
            //exécution de la requête
            $stmt->execute();
        }

//ajouter une soutenance ANGLAIS
        public function addEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['date_h']))
            {
                $data = htmlspecialchars($_POST["date_h"]);
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("INSERT INTO EvalAnglais ('note', 'commentaireJury', 'date_h')
                            VALUES (?, ?, ?)");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, 'NULL');
            $stmt->bindParam(2, 'NULL');
            $stmt->bindParam(5, $data['date_h']);
            //exécution de la requête
            $stmt->execute();
        }

//suppression d'une soutenance de stage
        public function removeStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['id']))
            {
                $data = htmlspecialchars($_POST["id"]);
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("DELETE FROM EvalStage WHERE 'id' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data);
            //exécution de la requête
            $stmt->execute();
        }

//suppression d'une soutenance d'anglais
        public function removeEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['id']))
            {
                $data = htmlspecialchars($_POST["id"]);
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("DELETE FROM EvalAnglais WHERE 'id' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data);
            //exécution de la requête
            $stmt->execute();
        }

//modifier des soutenances de stage
        public function modifyStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['id']) && !empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']))
            {
                $data = array("id"=htmlspecialchars($_POST["id"]), "presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]),
                      "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                      "date_h" => htmlspecialchars($_POST["date_h"]));
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("UPDATE EvalStage SET 'presenceMaitreStageApp'=?, 'confidentiel'=?, 'date_h'=? WHERE 'id' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data["presenceMaitreStageApp"]);
            $stmt->bindParam(2, $data["confidentiel"]);
            $stmt->bindParam(3, $data["date_h"]);
            $stmt->bindParam(4, $data["id"]);
            //exécution de la requête
            $stmt->execute();
        }

//modifier des soutenances d'anglais
        public function modifyStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['id']) && !empty($_POST['date_h']))
            {
                $data = array("id"=htmlspecialchars($_POST["id"]), "date_h" => htmlspecialchars($_POST["date_h"]));
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("UPDATE EvalAnglais SET 'date_h'=? WHERE 'id' = ?");
            //binding des paramètres de la requête
            $stmt->bindParam(1, $data["date_h"]);
            $stmt->bindParam(2, $data["id"]);
            //exécution de la requête
            $stmt->execute();
        }
    }

?>