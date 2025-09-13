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
    }
?>