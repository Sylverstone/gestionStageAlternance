<?php

//Model de planification des soutenances (ajout, modif, suppr)
    class CModelDefenseScheduling
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

        public function getTeacherByName(string $nom, string $prenom) {
            //préparation requête
            $stmt = $this->m_pdo->prepare("SELECT IdEnseignant FROM enseignants WHERE nom = (?) AND prenom =(?) LIMIT 1");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $prenom);
            //exécution
            $stmt->execute();
            //retour de la valeur
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getStudentByName(string $nom, string $prenom) {
            //préparation requête
            $stmt = $this->m_pdo->prepare("SELECT IdEtudiant FROM etudiantsbut2ou3 WHERE nom = (?) AND prenom =(?) LIMIT 1");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $prenom);
            //exécution
            $stmt->execute();
            //retour de la valeur
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }


        //ajouter une soutenance STAGE/PORTFOLIO
        public function addStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignantTuteur"]) && !empty($_POST["prenomEnseignantTuteur"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $data = ["presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]), "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                        "date_h" => htmlspecialchars($_POST["date_h"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'nomEnseignantTuteur'=>htmlspecialchars($_POST["nomEnseignantTuteur"]), 'prenomEnseignantTuteur'=>htmlspecialchars($_POST["prenomEnseignantTuteur"]),
                        'nomEtudiant'=>htmlspecialchars($_POST["nomEtudiant"]), 'prenomEtudiant'=>htmlspecialchars($_POST["prenomEtudiant"]),
                        'nomSecondEnseignant'=>htmlspecialchars($_POST["nomSecondEnseignant"] ?? NULL), 'prenomSecondEnseignant'=>htmlspecialchars($_POST["prenomSecondEnseignant"] ?? NULL)];
            }
            $IdEnseignantTuteur = $this->getTeacherByName($data['nomEnseignantTuteur'], $data['prenomEnseignantTuteur']);
            if ($data['nomSecondEnseignant']!=NULL && $data['prenomSecondEnseignant']!=NULL)
                $IdSecondEnseignant = $this->getTeacherByName($data['nomSecondEnseignant'], $data['prenomSecondEnseignant']);
            else
                $IdSecondEnseignant = NULL;
            $IdEtudiant = $this->getStudentByName($data['nomEtudiant'], $data['prenomEtudiant']);

            $date = date_parse($data['date_h']);
            $anneeDebut = $date['year'];
            //préparation requête
            $stmt = $this->m_pdo->prepare("INSERT INTO EvalStage ('presenceMaitreStageApp', 'confidentiel', 'date_h', 'IdSalle', 'IdEnseignantTuteur', 'IdSecondEnseignant', 'IdEtudiant', 'anneeDebut', 'Statut' ) VALUES (? ,? , ? ,? ,? , ?,  ?, ?, ?,'SAISIE');");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data['presenceMaitreStageApp']);
            $stmt->bindParam(2, $data['confidentiel']);
            $stmt->bindParam(3, $data['date_h']);
            $stmt->bindParam(4, $data['IdSalle']);
            $stmt->bindParam(5, $IdEnseignantTuteur);
            $stmt->bindParam(6, $IdSecondEnseignant);
            $stmt->bindParam(7, $IdEtudiant);
            $stmt->bindParam(8, $anneeDebut);
            //exécution de la requête
            $stmt->execute();
        }


//ajouter une soutenance ANGLAIS
        public function addEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['dateS']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignant"]) && !empty($_POST["prenomEnseignant"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $data = ['dateS'=>htmlspecialchars($_POST["date_h"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'nomEnseignant'=>htmlspecialchars($_POST["nomEnseignant"]), 'prenomEnseignant'=>htmlspecialchars($_POST["prenomEnseignant"]),
                        'nomEtudiant'=>htmlspecialchars($_POST["nomEtudiant"]), 'prenomEtudiant'=>htmlspecialchars($_POST["prenomEtudiant"])];
            }
            $IdEnseignant = $this->getTeacherByName($data['nomEnseignant'], $data['prenomEnseignant']);
            $IdEtudiant = $this->getStudentByName($data['nomEtudiant'], $data['prenomEtudiant']);

            $date = date_parse($data['date_h']);
            $anneeDebut = $date['year'];
            //préparation requête
            $stmt = $this->m_pdo->prepare("INSERT INTO EvalAnglais ('dateS', 'IdSalle', 'IdEnseignant', 'IdEtudiant', 'anneeDebut', 'Statut' ) VALUES ( ?, ?, ?, ?, ?, ?, 'SAISIE');");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data['dateS']);
            $stmt->bindParam(2, $data['IdSalle']);
            $stmt->bindParam(3, $IdEnseignant);
            $stmt->bindParam(4, $IdEtudiant);
            $stmt->bindParam(5, $anneeDebut);
            //exécution de la requête
            $stmt->execute();
        }

//suppression d'une soutenance de stage
        public function removeStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalStage']))
            {
                $data = htmlspecialchars($_POST["IdEvalStage"]);
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("DELETE FROM EvalStage WHERE 'EvalStage'.'IdEvalStage' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data);
            //exécution de la requête
            $stmt->execute();
        }

//suppression d'une soutenance d'anglais
        public function removeEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalAnglais']))
            {
                $data = htmlspecialchars($_POST["IdEvalAnglais"]);
            }
            //préparation requête
            $stmt = $this->m_pdo->prepare("DELETE FROM EvalAnglais WHERE 'EvalAnglais'.'IdEvalAnglais' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data);
            //exécution de la requête
            $stmt->execute();
        }

//modifier des soutenances de stage
        public function modifyStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalStage']) && !empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignantTuteur"]) && !empty($_POST["prenomEnseignantTuteur"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $data = ['IdEvalStage'=>htmlspecialchars($_POST["IdEvalStage"]), "presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]), "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                        "date_h" => htmlspecialchars($_POST["date_h"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'nomEnseignantTuteur'=>htmlspecialchars($_POST["nomEnseignantTuteur"]), 'prenomEnseignantTuteur'=>htmlspecialchars($_POST["prenomEnseignantTuteur"]),
                        'nomEtudiant'=>htmlspecialchars($_POST["nomEtudiant"]), 'prenomEtudiant'=>htmlspecialchars($_POST["prenomEtudiant"]),
                        'nomSecondEnseignant'=>htmlspecialchars($_POST["nomSecondEnseignant"] ?? NULL), 'prenomSecondEnseignant'=>htmlspecialchars($_POST["prenomSecondEnseignant"] ?? NULL)];
            }
            $IdEnseignantTuteur = $this->getTeacherByName($data['nomEnseignantTuteur'], $data['prenomEnseignantTuteur']);
            if ($data['nomSecondEnseignant']!=NULL && $data['prenomSecondEnseignant']!=NULL)
                $IdSecondEnseignant = $this->getTeacherByName($data['nomSecondEnseignant'], $data['prenomSecondEnseignant']);
            else
                $IdSecondEnseignant = NULL;
            $IdEtudiant = $this->getStudentByName($data['nomEtudiant'], $data['prenomEtudiant']);
            //préparation requête
            $stmt = $this->m_pdo->prepare("UPDATE EvalStage SET 'presenceMaitreStageApp'=?, 'confidentiel'=?, 'date_h'=?, 'IdSalle'=?, 'IdEnseignantTuteur'=?, 'IdSecondEnseignant'= ?, 'IdEtudiant'= ? WHERE 'IdEvalStage' = ?");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data["presenceMaitreStageApp"]);
            $stmt->bindParam(2, $data["confidentiel"]);
            $stmt->bindParam(3, $data["date_h"]);
            $stmt->bindParam(4, $data["IdSalle"]);
            $stmt->bindParam(5, $data["IdEnseignantTuteur"]);
            $stmt->bindParam(6, $data["IdSecondEnseignant"]);
            $stmt->bindParam(7, $data["IdEtudiant"]);
            $stmt->bindParam(8, $data["IdEvalStage"]);
            //exécution de la requête
            $stmt->execute();
        }

//modifier des soutenances d'anglais
        public function modifyEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalAnglais']) && !empty($_POST['dateS']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignant"]) && !empty($_POST["prenomEnseignant"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $data = ["IdEvalAnglais"=>htmlspecialchars($_POST["IdEvalAnglais"]), "dateS" => htmlspecialchars($_POST["dateS"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'nomEnseignant'=>htmlspecialchars($_POST["nomEnseignant"]), 'prenomEnseignant'=>htmlspecialchars($_POST["prenomEnseignant"]),
                        'nomEtudiant'=>htmlspecialchars($_POST["nomEtudiant"]), 'prenomEtudiant'=>htmlspecialchars($_POST["prenomEtudiant"])];
            }
            $IdEnseignant = $this->getTeacherByName($data['nomEnseignant'], $data['prenomEnseignant']);
            $IdEtudiant = $this->getStudentByName($data['nomEtudiant'], $data['prenomEtudiant']);
            //préparation requête
            $stmt = $this->m_pdo->prepare("UPDATE EvalAnglais SET 'dateS' = ?, 'IdSalle' = ?,  'IdEnseignant' = ?, 'IdEtudiant' = ? WHERE 'IdEvalAnglais' = ?");
            //binding des paramètres de la requête
            $stmt->bindParam(1, $data["dateS"]);
            $stmt->bindParam(2, $data["IdSalle"]);
            $stmt->bindParam(3, $IdEnseignant);
            $stmt->bindParam(3, $IdEtudiant);
            $stmt->bindParam(5, $data["IdEvalAnglais"]);
            //exécution de la requête
            $stmt->execute();
        }
    }

?>