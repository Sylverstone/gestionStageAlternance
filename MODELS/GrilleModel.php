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
        

    }
?>