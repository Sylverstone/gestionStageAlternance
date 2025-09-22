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
    }
?>