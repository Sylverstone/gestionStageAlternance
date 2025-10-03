<?php

    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/remonte.php";
    class CModelTeacher
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

        private function convert(string $str)
        {
            return $str == "" ? "1" : $str;
        }
        public function GetGrilleTeachers(string $filter, array $post)
        {
            $stmt = $this->m_pdo->prepare("call GetGrilleOfProf(?)");
            $stmt->execute([$filter]);
            $whereClause = "WHERE";
            $typeGroup = "";
            $anneGroup = "";
            $pcvGroup = "";
            $datetimeGroup = "";

            $search = $post["search"] ?? " ";
            foreach($post as $key => $value)
            {
                
                if(empty($value))
                    continue;

                if(in_array($key,["stage","portfolio","anglais"]))
                {
                    if($typeGroup == "")
                    {
                        switch ($key) {
                            case 'stage':
                                $typeGroup .= "type='Stage' OR type='Rapport de stage' OR type='Evaluation du stage' ";
                                break;
                            
                            case "portfolio":
                                $typeGroup .= "type='Portfolio' ";
                                break;

                            case "anglais":
                                $typeGroup .= "type='Anglais' ";
                                break;
                            default:
                                # code...
                                break;
                        }
                    }
                    else
                    {
                        switch ($key) {
                            case 'stage':
                                $typeGroup .= "OR (type='Stage' OR type='Rapport de stage' OR type='Evaluation du stage') ";
                                break;
                            
                            case "portfolio":
                                $typeGroup .= "OR type='Portfolio' ";
                                break;

                            case "anglais":
                                $typeGroup .= "OR type='Anglais' ";
                                break;
                            default:
                                # code...
                                break;
                        }                        
                    }
                }

                elseif(in_array($key,["3annee","2annee"]))
                {
                    if($anneGroup == "")
                    {
                        switch ($key) {
                            case '3annee':
                                $anneGroup .= "but3=1 ";
                                break;
                            
                            case "2annee":
                                $anneGroup .= "but3=0 ";
                                break;
                            default:
                                # code...
                                break;
                        }
                    }
                    else
                    {
                        switch ($key) {
                            case '3annee':
                                $anneGroup .= "OR but3=1 ";
                                break;
                            
                            case "2annee":
                                $anneGroup .= "OR but3=0 ";
                                break;
                            default:
                                # code...
                                break;
                        }                        
                    }
                }
                elseif($key === "pcv")
                {

                }
                elseif($key === "datetime")
                {
                    $datetimeGroup = "DATE(date)='$value'";
                }
            }

            $pcvGroup = $this->convert($pcvGroup);
            $datetimeGroup = $this->convert($datetimeGroup);
            $typeGroup = $this->convert($typeGroup);
            $anneGroup = $this->convert($anneGroup);

            $whereClause .= " {$pcvGroup} AND ($datetimeGroup) AND ($typeGroup) AND ($anneGroup) AND (enseignant LIKE '%" . htmlspecialchars($search) . "%' OR candidat LIKE '%" . htmlspecialchars($search) . "%')";

            error_log($whereClause);
            $stmt = $this->m_pdo->query("SELECT * FROM tmpGrille $whereClause;");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetParametrage()
        {
            $stmt = $this->m_pdo->query("CALL GetParametrage()");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function SetParametrage(ERemonte &$value)
        {
            switch($value)
            {
                case ERemonte::RemonteAuto:
                    $this->m_pdo->query("UPDATE Parametrage SET remonteAuto = 1 WHERE id = 0");
                    $sql = <<< SQL

                        DROP EVENT IF EXISTS evt_stage_remontee_periodique;
                        DROP TRIGGER IF EXISTS trg_stage_auto_remontee; 
                        
                        DELIMITER $$  

                        CREATE TRIGGER trg_stage_auto_remontee BEFORE UPDATE ON evalstage FOR EACH ROW BEGIN DECLARE nb_total INT DEFAULT 0; DECLARE nb_bloquees INT DEFAULT 0; DECLARE but3 BOOLEAN;  

                        SELECT but3sinon2 INTO but3 FROM AnneeStage WHERE IdEtudiant = NEW.IdEtudiant AND anneeDebut = NEW.anneeDebut LIMIT 1;  

                        IF but3 = 1 THEN SELECT 

                        (SELECT COUNT(*) FROM evalstage WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut) + (SELECT COUNT(*) FROM evalportfolio WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut) + (SELECT COUNT(*) FROM evalanglais WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut) INTO nb_total;  

                        SELECT   
                            (SELECT COUNT(*) FROM evalstage WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut AND Statut='BLOQUEE') +  
                            (SELECT COUNT(*) FROM evalportfolio WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut AND Statut='BLOQUEE') +  
                            (SELECT COUNT(*) FROM evalanglais WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut AND Statut='BLOQUEE')  
                        INTO nb_bloquees;  
                        

                        ELSE  

                        SELECT   
                            (SELECT COUNT(*) FROM evalstage WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut) +  
                            (SELECT COUNT(*) FROM evalportfolio WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut)  
                        INTO nb_total;  
                        
                        SELECT   
                            (SELECT COUNT(*) FROM evalstage WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut AND Statut='BLOQUEE') +  
                            (SELECT COUNT(*) FROM evalportfolio WHERE IdEtudiant=NEW.IdEtudiant AND anneeDebut=NEW.anneeDebut AND Statut='BLOQUEE')  
                        INTO nb_bloquees;  
                        

                        END IF;  

                        IF nb_total > 0 AND nb_total = nb_bloquees THEN SET NEW.Statut = 'REMONTEE'; END IF;  

                        END$$  

                        DELIMITER ; 
                    SQL;
                    $this->m_pdo->query($sql);
                    break;

                case ERemonte::RemonteManuelle:
                    $this->m_pdo->query("UPDATE Parametrage SET remonteManuelle = 1 WHERE id = 0");
                    $sql = <<< SQL
                        DROP EVENT IF EXISTS evt_stage_remontee_periodique;
                        DROP TRIGGER IF EXISTS trg_stage_auto_remontee; 
                    SQL;

                    $this->m_pdo->query($sql);
                    break;

                case ERemonte::RemontePeriodique:
                    $this->m_pdo->query("UPDATE Parametrage SET remontePeriodique = 1 WHERE id = 0");
                    $sql = <<< SQL
                            DROP TRIGGER IF EXISTS trg_stage_auto_remontee; 
                            DROP EVENT IF EXISTS evt_stage_remontee_periodique; 

                            DELIMITER $$ 

                            CREATE EVENT evt_stage_remontee_periodique ON SCHEDULE EVERY 1 DAY STARTS TIMESTAMP(CURRENT_DATE) + INTERVAL 1 DAY + INTERVAL 1 HOUR DO BEGIN 

                            UPDATE EvalStage es 
                            JOIN AnneeStage a ON es.IdEtudiant = a.IdEtudiant AND es.anneeDebut = a.anneeDebut 
                            SET es.Statut = 'REMONTEE' 
                            WHERE es.Statut = 'BLOQUEE' 
                            AND ( 
                            
                                (a.but3sinon2 = 1 AND 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut AND Statut='BLOQUEE') 
                                    = 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut) 
                                ) 
                                OR 
                                (a.but3sinon2 = 0 AND 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut AND Statut='BLOQUEE') 
                                    = 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=es.IdEtudiant AND anneeDebut=es.anneeDebut) 
                                ) 
                            ); 
                            
                            UPDATE EvalPortFolio ep 
                            JOIN AnneeStage a ON ep.IdEtudiant = a.IdEtudiant AND ep.anneeDebut = a.anneeDebut 
                            SET ep.Statut = 'REMONTEE' 
                            WHERE ep.Statut = 'BLOQUEE' 
                            AND ( 
                                (a.but3sinon2 = 1 AND 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut AND Statut='BLOQUEE') 
                                    = 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut) 
                                ) 
                                OR 
                                (a.but3sinon2 = 0 AND 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut AND Statut='BLOQUEE') + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut AND Statut='BLOQUEE') 
                                    = 
                                    (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut) + 
                                    (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ep.IdEtudiant AND anneeDebut=ep.anneeDebut) 
                                ) 
                            ); 
                            
                            UPDATE EvalAnglais ea 
                            JOIN AnneeStage a ON ea.IdEtudiant = a.IdEtudiant AND ea.anneeDebut = a.anneeDebut 
                            SET ea.Statut = 'REMONTEE' 
                            WHERE ea.Statut = 'BLOQUEE' AND a.but3sinon2 = 1 
                            AND 
                                (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut AND Statut='BLOQUEE') + 
                                (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut AND Statut='BLOQUEE') + 
                                (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut AND Statut='BLOQUEE') 
                                = 
                                (SELECT COUNT(*) FROM EvalStage WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut) + 
                                (SELECT COUNT(*) FROM EvalPortFolio WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut) + 
                                (SELECT COUNT(*) FROM EvalAnglais WHERE IdEtudiant=ea.IdEtudiant AND anneeDebut=ea.anneeDebut); 
                            

                            END$$ 

                            DELIMITER ; 

                    SQL;
                    $this->m_pdo->query($sql);
                    break;
            }
        }

        public function GetID(string $mail)
        {
            $stmt = $this->m_pdo->prepare("SELECT IdEnseignant FROM enseignants WHERE mail = ?");
            $stmt->execute([$mail]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetMDP(string $mail, bool $inEnseignantTable = true): mixed
        {
            $stmt = $this->m_pdo->prepare("CALL GetMDP(?,?)");
            $stmt->execute([$mail,$inEnseignantTable ? 1 : 0]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function TeacherCanModifyGrille(ETypePresentation $eTypePresentation, int $idEtudiant, int $idEnseignant, int $id)
        {
            switch ($eTypePresentation) {

                case ETypePresentation::EvaluationStage:
                case ETypePresentation::RapportInternship:
                case ETypePresentation::DefenseInternship:
                case ETypePresentation::Portfolio:
                case ETypePresentation::Internship:
                    //Vérification dans evalstage car c'est dans cette table là qu'il y a tout les éléments importants pour les soutenances de stages.
                    $stmt = $this->m_pdo->prepare("SELECT IdEnseignantTuteur, Statut FROM evalstage WHERE IdEvalStage = ? AND IdEtudiant = ? AND IdEnseignantTuteur = ? AND Statut = 'SAISIE'");
                    $stmt->execute([$id,$idEtudiant, $idEnseignant]);
                    $rows = $stmt->fetch(PDO::FETCH_ASSOC);

                    if(!is_array($rows))
                        return false;
                    return true;
                
                case ETypePresentation::English:
                    $stmt = $this->m_pdo->prepare("SELECT IdEnseignant, Statut FROM evalanglais WHERE IdEvalAnglais = ? AND IdEtudiant = ? AND IdEnseignant = ? AND Statut = 'SAISIE'");
                    $stmt->execute([$id,$idEtudiant, $idEnseignant]);
                    $rows = $stmt->fetch(PDO::FETCH_ASSOC);

                    if(!is_array($rows))
                        return false;

                    return true;         

                default:
                    return false;
            }    
        }

        public function TeacherCanSeeDefenseOfStudent(int $id, int $idEnseignant)
        {
            $stmt = $this->m_pdo->prepare("SELECT * FROM evalstage WHERE IdEtudiant = ? AND (IdSecondEnseignant = ? OR IdEnseignantTuteur = ?) ");
            $stmt->execute([$id,$idEnseignant,$idEnseignant]);
            return is_array($stmt->fetch(PDO::FETCH_ASSOC));
        }

        public function GetNextSoutenanceTeacher(string $filter, string $mail)
        {
            $stmt = $this->m_pdo->prepare("CALL GetNextSoutenanceTeacher(?,?)");
            $stmt->execute([$filter,$mail]);

            $stmt = $this->m_pdo->query("SELECT * FROM tmpSoutenance");

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetPastSoutenanceTeacher(string $filter, string $mail)
        {
            $stmt = $this->m_pdo->prepare("CALL GetPastSoutenanceTeacher(?,?)");
            $stmt->execute([$filter,$mail]);

            $stmt = $this->m_pdo->query("SELECT * FROM tmpPSoutenance");

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetInformation(string $mail, string $mdp,bool $inEnseignantTable = true) : array | bool 
        {
            $stmt = $this->m_pdo->prepare("CALL GetInformation(:mail,:mdp,:bool)");
            $stmt->execute(array("mail" => $mail, "mdp" => $mdp,"bool" => $inEnseignantTable ? 1 : 0));
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetStatusInBDD(string $mail)
        {
            $stmt = $this->m_pdo->prepare("CALL GetStatusInBDD(?)");
            $stmt->execute([$mail]);
            return $stmt->fetch(PDO::FETCH_ASSOC);            
        }


        public function GetAllEnseignants($search)
        {
            $stmt = $this->m_pdo->query("SELECT * FROM enseignants WHERE nom LIKE '%$search%' ORDER BY nom ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function DeleteEnseignant($id)
        {
                $stmt = $this->m_pdo->prepare("DELETE FROM enseignants WHERE IdEnseignant = ?");
                return $stmt->execute([$id]);
        }

        public function AddEnseignant($nom,$prenom,$mail)
        {
            $mdp = $prenom[0];
            $i = 0;
            for ($j = 0;$j<8;$j++)
            {
                while ($nom[$i]==" " || $nom[$i]=="-")
                    $i++;
                $mdp = $mdp . $nom[$i];
                $i++;
            }
            $mdp = $mdp . rand(0,100);
            $mdp = password_hash($mdp, PASSWORD_DEFAULT);


            $stmt = $this->m_pdo->prepare("INSERT INTO enseignants (nom,prenom,mail,mdp) VALUES (?,?,?,?)");
            return $stmt->execute([$nom,$prenom,$mail,$mdp]);

        }
        
        public function ChangeMDP(string $mail, Status $status, string $newMDP)
        {
            switch ($status)
            {
                case Status::Enseignant:
                    $stmt = $this->m_pdo->prepare("UPDATE enseignants SET mdp = ? WHERE mail = ?");
                    return $stmt->execute([$mail,$newMDP]);
                
                case Status::MaitreDesStage:

                    $stmt = $this->m_pdo->prepare("UPDATE enseignants SET mdp = ? WHERE mail = ?");
                    $stmt->execute([$newMDP,$mail]);
                    $stmt = $this->m_pdo->prepare("UPDATE utilisateursbackoffice SET mdp = ? WHERE mail = ? ");
                    return $stmt->execute([$newMDP, $mail]);

                case Status::Secretariat:
                    $stmt = $this->m_pdo->prepare("UPDATE utilisateursbackoffice SET mdp = ? WHERE mail = ?");
                    return $stmt->execute([$newMDP,$mail]);

                default:

                    error_log("Status inconnu");
                    break;
            }
            
        }

        public function ChangeEmail(string $mail, string $newmail, Status $status)
        {
            switch ($status)
            {
                case Status::Enseignant:
                    $stmt = $this->m_pdo->prepare("UPDATE enseignants SET mail = ? WHERE mail = ?");
                    return $stmt->execute([$newmail,$mail]);
                
                case Status::MaitreDesStage:
                    $stmt = $this->m_pdo->prepare("UPDATE enseignants SET mail = ? WHERE mail = ?");
                    $stmt->execute([$newmail,$mail]);
                    $stmt = $this->m_pdo->prepare("UPDATE utilisateursbackoffice SET mail = ? WHERE mail = ? ");
                    return $stmt->execute([$newmail, $mail]);

                case Status::Secretariat:
                    $stmt = $this->m_pdo->prepare("UPDATE utilisateursbackoffice SET mail = ? WHERE mail = ?");
                    return $stmt->execute([$newmail,$mail]);

                default:
                    error_log("Status inconnu");
                    break;
            }

        }
    }
?>