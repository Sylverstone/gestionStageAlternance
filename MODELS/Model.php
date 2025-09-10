<?php
    class CModel
    {
        private string $pdo;

        public function __construct(string $pdo)
        {
            $this->pdo = $pdo;
        }

        public function selectTOut()
        {
            echo "je select tout";
        }
    }
?>