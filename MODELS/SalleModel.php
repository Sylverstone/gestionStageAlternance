
<?php
class CModelSalle {
    private $pdoo;
    public function __construct(PDO $pdo) {
        $this->pdoo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdoo->query("SELECT * FROM salles ORDER BY IdSalle");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($data) {
        $id = trim($data['nom_text'] ?? '');

        $description = isset($data['description']) && $data['description'] !== '' ? $data['description'] : null;

        $stmt = $this->pdoo->prepare("INSERT INTO salles (IdSalle, description) VALUES (?, ?)");
        $stmt->execute([$id, $description]);

        return $stmt->rowCount();
    }

    public function delete($id) {
        try {
            $stmt = $this->pdoo->prepare("DELETE FROM salles WHERE IdSalle = ?");
            $stmt->execute([$id]);
    
            return $stmt->rowCount(); 
        } catch (PDOException $e) {
            
            if ($e->getCode() === "45000") {
                return "Erreur 45000";
            } else {
                return "Erreur SQL : " . $e->getMessage();
            }
        }

    }
    public function count($id) {
        $stmt = $this->pdoo->prepare("
            SELECT 
            (
                SELECT COUNT(*) 
                FROM evalstage
                WHERE IdSalle = ?
                  AND date_h < NOW()
                  AND Statut <> 'ANNULEE'
            ) 
            +
            (
                SELECT COUNT(*) 
                FROM evalanglais
                WHERE IdSalle = ?
                  AND dateS < NOW()
                  AND Statut <> 'ANNULEE'
            ) AS total_evenements_a_venir
        ");
        $stmt->execute([$id, $id]);
        return $stmt->fetchColumn(); 
    }
    
}
?>