<?php

    require_once __DIR__ . "/../Utils/Status.php";
    class CModelTeacher
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

        public function GetGrilleOfProf(string $filter)
        {
            $stmt = $this->m_pdo->prepare("CALL GetGrilleOfProf(?)");
            $stmt->execute([$filter]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetMDP(string $mail, bool $inEnseignantTable = true): mixed
        {
            $stmt = $this->m_pdo->prepare("CALL GetMDP(?,?)");
            $stmt->execute([$mail,$inEnseignantTable ? 1 : 0]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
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