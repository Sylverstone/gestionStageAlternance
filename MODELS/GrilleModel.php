<?php
    require_once __DIR__ . "/../Utils/typeGrille.php";

    class CModelGrid
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

        public function getModelGrille(string $type)
        {
            $stmt = $this->m_pdo->prepare("CALL PROCEDURE_GetInfo(?)");
            $stmt->execute([$type]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function diffuseNote(int $id)
        {
            $stmt = $this->m_pdo->prepare("CALL DiffuseNote(?)");
            $stmt->execute([$id]);
        }
        
        public function getSectionNoteMax($Grille,$id)
        {
            $note =0;
            foreach($Grille as $grille) :
                if ($grille["IdSection"]==$id) :
                    $note+= $grille["noteMaxCritere"];
                endif;
            endforeach;
            return $note;
        }

        public function getNoteMax($Grille)
        {
            $note =0;
            foreach($Grille as $grille) :
                $note+= $grille["noteMaxCritere"];
            endforeach;
            return $note;
        }

        public function getNoteCritere($idCritere, $type, $idEval)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "lescriteresnotesanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "lescriteresnotesportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "lescriteresnotesrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "lescriteresnotessoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "lescriteresnotesstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT noteCritere FROM $tableCritere WHERE IdCritere= ? AND $id = ?");
            $stmt->execute([$idCritere, $idEval]);

            return $stmt->fetchColumn();

        }

        public function getCommentaire($type, $idEval)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "evalrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "evalsoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT commentaireJury FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idEval]);

            return $stmt->fetchColumn();
        }

        public function getNoteTotal($type, $idEval)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "evalrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "evalsoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT note FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idEval]);

            return $stmt->fetchColumn();

        }

        public function isSaved($idSoutenance, $type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "evalrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "evalsoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT note FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idSoutenance]);
            $note = $stmt->fetchColumn();

            if ($note === null)
                return false;
            return true;
        }

        public function canModify($idSoutenance, $type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "evalrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "evalsoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT Statut FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idSoutenance]);
            $statut = $stmt->fetchColumn();

            if ($statut === 'BLOQUEE' || $statut === 'REMONTEE')
                return true;
            return false;
        }

        public function isRemontee($idSoutenance, $type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "RAPPORT":
                    $tableCritere = "evalrapport";
                    $id = "IdEvalRapport";
                    break;
                case "SOUTENANCE":
                    $tableCritere = "evalsoutenance";
                    $id = "IdEvalSoutenance";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT Statut FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idSoutenance]);
            $statut = $stmt->fetchColumn();

            if ($statut === 'REMONTEE')
                return true;
            return false;
        }

        public function isBloque($idSoutenance, $type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "evalanglais";
                    $id = "IdEvalAnglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "evalportfolio";
                    $id = "IdEvalPortfolio";
                    break;
                case "STAGE":
                    $tableCritere = "evalstage";
                    $id = "IdEvalStage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("SELECT Statut FROM $tableCritere WHERE $id = ?");
            $stmt->execute([$idSoutenance]);
            $statut = $stmt->fetchColumn();

            if ($statut == 'BLOQUEE')
                return true;
            return false;
        }

        public function debloquerEvalWithId(int $idEtudiant)
        {
            $stmt = $this->m_pdo->prepare("CALL UnblockEvalOfStudent(?)");
            $stmt->execute([$idEtudiant]);            
        }

        public function debloquerEval($idSoutenance,$type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "lescriteresnotesanglais";
                    $ideval = "IdEvalAnglais";
                    $tableEval = "evalanglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "lescriteresnotesportfolio";
                    $ideval = "IdEvalPortfolio";
                    $tableEval = "evalportfolio";
                    break;
                case "STAGE":
                    $tableCritere = "lescriteresnotesstage";
                    $ideval = "IdEvalStage";
                    $tableEval = "evalstage";
                    break;
                }

            error_log("UPDATE $tableEval SET Statut = 'SAISIE' WHERE $ideval = $idSoutenance");

            $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET Statut = 'SAISIE' WHERE $ideval = ?");
            $stmt->execute([$idSoutenance]);
        }

        public function getGrille($idEtu, $type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $stmt = $this->m_pdo->prepare("CALL GetGrilleAnglais(?)");
                    break;
                case "PORTFOLIO":
                    $stmt = $this->m_pdo->prepare("CALL GetGrillePortfolio(?)");
                    break;
                case "STAGE":
                    $stmt = $this->m_pdo->prepare("CALL GetGrilleStage(?)");
                    break;
            }

            $stmt->execute([$idEtu]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // <- fetchAll ici !
        }

        public function getNom ($idEtu)
        {
            $stmt = $this->m_pdo->prepare("SELECT etudiantsbut2ou3.nom,etudiantsbut2ou3.prenom FROM evalstage JOIN etudiantsbut2ou3 USING (IdEtudiant) WHERE evalstage.IdEtudiant = ?");
            $stmt->execute([$idEtu]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetPastSoutanceSaisie()
        {
            $stmt = $this->m_pdo->query("CALL GetPastSoutenanceSaisie()");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetEvalWhoCanBeRemonte()
        {
            $stmt = $this->m_pdo->query("CALL GetEvalsWhoCanBeRemonte()");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetEvalsWhoCanBeDiffuse()
        {
            $stmt = $this->m_pdo->query("CALL GetEvalsWhoCanBeDiffuse()");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);            
        }
        

        public function remonteGrille(array $IdEvalStage, array $IdEvalPortfolio, array $IdEvalAnglais)
        {
            $placeholders = implode(', ', array_fill(0, count($IdEvalStage), '?'));
            $stmt = $this->m_pdo->prepare("UPDATE evalstage SET Statut = 'REMONTEE' WHERE IdEvalStage IN ($placeholders)");
            $stmt->execute($IdEvalStage);

            $stmt = $this->m_pdo->prepare("UPDATE evalportfolio SET Statut = 'REMONTEE' WHERE IdEvalPortfolio IN ($placeholders)");
            $stmt->execute($IdEvalPortfolio);

            if($IdEvalAnglais != -1)
            {
                $stmt = $this->m_pdo->prepare("UPDATE evalanglais SET Statut = 'REMONTEE' WHERE IdEvalAnglais IN ($placeholders)");
                $stmt->execute($IdEvalAnglais);                
            }
        }

        public function saveGrille($notes, $idSoutenance, $idEtu, $type, $note, $commentaire, $isValide)
        {
            switch ($type) {
                case "ANGLAIS":
                    $newStatut = "BLOQUEE";
                    $tableCritere = "lescriteresnotesanglais";
                    $ideval = "IdEvalAnglais";
                    $tableEval = "evalanglais"; 
                    break;
                case "PORTFOLIO":
                    $newStatut = "BLOQUEE";
                    $tableCritere = "lescriteresnotesportfolio";
                    $ideval = "IdEvalPortfolio";
                    $tableEval = "evalportfolio";
                    break;
                case "RAPPORT":
                    $newStatut = "VALIDEE";
                    $tableCritere = "lescriteresnotesrapport";
                    $ideval = "IdEvalRapport";
                    $tableEval = "evalrapport";
                    break;
                case "SOUTENANCE":
                    $newStatut = "VALIDEE";
                    $tableCritere = "lescriteresnotessoutenance";
                    $ideval = "IdEvalSoutenance";
                    $tableEval = "evalsoutenance";
                    break;
                                    case "STAGE":
                    $newStatut = "BLOQUEE";
                    $tableCritere = "lescriteresnotesstage";
                    $ideval = "IdEvalStage";
                    $tableEval = "evalstage";
                    break;
                }

            if ($this->isSaved($idSoutenance, $type)==0)
            {
                error_log("Is saved");
                $stmt = $this->m_pdo->prepare("INSERT INTO $tableCritere (IdCritere, $ideval, noteCritere) VALUES (?,?,?)");
                foreach ($notes as $idCritere => $noteCritere) 
                {
                    $stmt->execute([$idCritere, $idSoutenance, $noteCritere]);
                }

            }
            else
            {
                error_log("not saved");
                $stmt = $this->m_pdo->prepare("UPDATE $tableCritere SET noteCritere = ? WHERE IdCritere = ?");
                foreach ($notes as $idCritere => $noteCritere) 
                {
                    $stmt->execute([$noteCritere, $idCritere]);
                }
            }

            if ($isValide == 0)
            {
                $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET note = ?, commentaireJury = ? WHERE $ideval = ?");
                $stmt->execute([$note, $commentaire, $idSoutenance]);
            }
            elseif ($isValide == 1)
            {
                error_log("UPDATE $tableEval SET note = $note, commentaireJury = $commentaire, Statut = $newStatut WHERE $ideval = $idSoutenance");
                $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET note = ?, commentaireJury = ?, Statut = ? WHERE $ideval = ?");
                $stmt->execute([$note, $commentaire,$newStatut, $idSoutenance]);
            }
            elseif ($isValide == 2)
            {
                $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET Statut = 'REMONTEE' WHERE $ideval = ?");
                $stmt->execute([$idSoutenance]);
            }


            return;
        }
        
        public function RemonterNotes($idSoutenance,$type)
        {
            switch ($type) {
                case "ANGLAIS":
                    $tableCritere = "lescriteresnotesanglais";
                    $ideval = "IdEvalAnglais";
                    $tableEval = "evalanglais";
                    break;
                case "PORTFOLIO":
                    $tableCritere = "lescriteresnotesportfolio";
                    $ideval = "IdEvalPortfolio";
                    $tableEval = "evalportfolio";
                    break;

                case "RAPPORT":
                    $tableCritere = "lescriteresnotesrapport";
                    $ideval = "IdEvalRapport";
                    $tableEval = "evalrapport";
                    break;

                case "SOUTENANCE":
                    $tableCritere = "lescriteresnotessoutenance";
                    $ideval = "IdEvalSoutenance";
                    $tableEval = "evalsoutenance";
                    break;

                case "STAGE":
                    $tableCritere = "lescriteresnotesstage";
                    $ideval = "IdEvalStage";
                    $tableEval = "evalstage";
                    break;
                }

            $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET Statut = 'REMONTEE' WHERE $ideval = ?");
            $stmt->execute([$idSoutenance]);
        }

        public function isRemonteManuelle()
        {
            $stmt = $this->m_pdo->query("SELECT remonteManuelle FROM Parametrage");
            $remontee = $stmt->fetchColumn();

            if ($remontee)
                return true;
            return false;
        }

        public function getSoutenanceRapportNote($ideval)
        {
            $stmt = $this->m_pdo->prepare("CALL GetNoteStage(?)");
            $stmt->execute([$ideval]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getNoteMaxModel(int $idModel)
        {
            $stmt = $this->m_pdo->prepare("CALL PROCEDURE_GetNoteMaxOfModele(?)");
            $stmt->execute([$idModel]);
            return $stmt->fetchColumn();
        }
    }
?>