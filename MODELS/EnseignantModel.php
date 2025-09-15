<?php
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
            $stmt->execute([$mail,$inEnseignantTable]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetInformation(string $mail, string $mdp,bool $inEnseignantTable = true) : array | bool 
        {
            $stmt = $this->m_pdo->prepare("CALL GetInformation(?,?,?)");
            $stmt->execute([$mail,$mdp,$inEnseignantTable]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetStatusInBDD(string $mail)
        {
            $stmt = $this->m_pdo->prepare("CALL GetStatusInBDD(?)");
            $stmt->execute([$mail]);
            return $stmt->fetch(PDO::FETCH_ASSOC);            
        }
    }
?>