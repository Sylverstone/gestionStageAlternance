<?php

//Model de planification des soutenances (ajout, modif, suppr)
    class CModelDefense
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

//recherche des soutenances (stage & anglais) prévues pour une date
        public function getDefensesByDate() {
            //récupération infos soutenance (nom/prenom étudiant & enseignant tuteur + heure et salle)
            if (!empty($_POST['date_h']))
            {
                $data = htmlspecialchars($_POST["date_h"]);
            }
            //préparation requête
            //TODO - REQUÊTE DANS UNE PROCÉDURE
            $stmt = $this->m_pdo->prepare("(SELECT EtudiantsBUT2ou3.nom, EtudiantsBUT2ou3.prenom, Enseignants.nom, Enseignants.prenom, IdSalle FROM EtudiantsBUT2ou3
                                                NATURAL JOIN EvalStage NATURAL JOIN Salles INNER JOIN Enseignants ON IdEnseignantTuteur=Enseignants.IdEnseignant WHERE EvalStage.date_h = ?)
                                            UNION
                                            (SELECT nom,prenom FROM EtudiantsBUT2ou3, Enseignants.nom, Enseignants.prenom, IdSalle
                                                NATURAL JOIN EvalAnglais NATURAL JOIN Salles NATURAL JOIN Enseignants WHERE EvalAnglais.date_h = ?)");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data);
            $stmt->bindParam(2, $data);
            //isolement de l'heure dans date_h
            $time = new DateTime($data);
            $hour = $time->format('H:i');
            //exécution de la requête
            $stmt->execute();
            return $stmt->fetchAll();
        }
    }

?>