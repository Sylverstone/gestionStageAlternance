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

        public function isValidee($idSoutenance, $type)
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

            if ($statut === 'BLOQUEE' || $statut === 'VALIDEE' || $statut === 'REMONTEE')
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

        public function saveGrille($notes, $idSoutenance, $idEtu, $type, $note, $commentaire, $isValide)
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

            if ($this->isSaved($idSoutenance, $type)==0)
                {
                    $stmt = $this->m_pdo->prepare("INSERT INTO $tableCritere (IdCritere, $ideval, noteCritere) VALUES (?,?,?)");
                    foreach ($notes as $idCritere => $noteCritere) 
                    {
                        $stmt->execute([$idCritere, $idSoutenance, $noteCritere]);
                    }

                }
            else
                {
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
                $stmt = $this->m_pdo->prepare("UPDATE $tableEval SET note = ?, commentaireJury = ?, Statut = 'VALIDEE' WHERE $ideval = ?");
                $stmt->execute([$note, $commentaire, $idSoutenance]);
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