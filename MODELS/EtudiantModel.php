<?php
    class CModelStudent
    {
        private PDO $m_pdo;

        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }

        public function GetAllEtudiants($search)
        {
            $stmt = $this->m_pdo->query("SELECT * FROM etudiantsbut2ou3 WHERE nom LIKE '%$search%' ORDER BY nom ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetEtudiantByID(int $id)
        {
            $stmt = $this->m_pdo->prepare("SELECT CONCAT(e.nom, ' ', e.prenom) as etudiant FROM etudiantsbut2ou3 e WHERE e.IdEtudiant = ?");
            $stmt->execute([$id]);
            return $stmt->fetchColumn();
        }

        public function GetNameByMail(string $mail)
        {
            $stmt = $this->m_pdo->prepare("SELECT e.nom FROM etudiantsbut2ou3 e WHERE e.mail = ?");
            $stmt->execute([$mail]);
            return $stmt->fetchColumn();           
        }

        public function GetNameByID(string $id)
        {
            $stmt = $this->m_pdo->prepare("SELECT e.nom FROM etudiantsbut2ou3 e WHERE e.IdEtudiant = ?");
            $stmt->execute([$id]);
            return $stmt->fetchColumn();           
        }

        public function GetMailByID(string $id)
        {
            $stmt = $this->m_pdo->prepare("SELECT e.mail FROM etudiantsbut2ou3 e WHERE e.IdEtudiant = ?");
            $stmt->execute([$id]);
            return $stmt->fetchColumn();           
        }
        public function GetIDByMail(string $mail)
        {
            $stmt = $this->m_pdo->prepare("SELECT e.IdEtudiant FROM etudiantsbut2ou3 e WHERE e.mail = ?");
            $stmt->execute([$mail]);
            return $stmt->fetchColumn();               
        }

        public function DeleteEtudiant($id)
        {
            $stmt = $this->m_pdo->prepare("DELETE FROM etudiantsbut2ou3 WHERE IdEtudiant = ?");
            return $stmt->execute([$id]);
        }

        public function AddEtudiant($nom,$prenom,$mail)
        {
            $stmt = $this->m_pdo->prepare("INSERT INTO etudiantsbut2ou3 (nom,prenom,mail) VALUES (?,?,?)");
            return $stmt->execute([$nom,$prenom,$mail]);
        }

        public function GetGrille(int $id, string $mail)
        {
            $stmt = $this->m_pdo->prepare("CALL GetSoutenanceOfStudent(?, ?)");
            $stmt->execute([$id,$mail]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
?>