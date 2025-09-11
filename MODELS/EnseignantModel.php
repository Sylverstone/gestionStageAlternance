<?php
    class CEnseignantModel
    {
        private PDO $pdo;

        public function __construct(PDO $pdo)
        {
            $this->pdo = $pdo;
        }

        public function GetGrilleOfProf()
        {
            $stmt = $this->pdo->query("CALL GetGrilleOfProf()");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $rows;
        }
    }
?>