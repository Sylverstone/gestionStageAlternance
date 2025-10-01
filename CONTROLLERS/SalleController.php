<?php
require_once "models/SalleModel.php";
class CSalleController {
    private $salleMode;

    public function __construct($pdo) {

        $this->salleMode = new CModelSalle($pdo);
    }

    public function list() {
        $salles = $this->salleMode->getAll();
        $list = [];
    
        foreach ($salles as $salle) {
            $nb = $this->salleMode->count($salle['IdSalle']); 
            $list[] = [
                'IdSalle' => $salle['IdSalle'],
                'description' => $salle['description'],
                'nb_evenements' => $nb
            ];
        }
    
        include 'VIEWS/Admin/formulaire de salle.php'; 
    }
    

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $affected = $this->salleMode->add($_POST);
                if ($affected) {
                    header("Location: index.php?action=Salles");
                    exit;
                } else {
                    throw new Exception("Aucune ligne insérée.");
                }
            } catch (Exception $e) {
                echo '<div class="text-red"><strong>Erreur insertion :</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        } else {
            include 'VIEWS/Admin/formulaire de salle.php';
        }
    }

    public function delete($id) {
        $nb = $this->salleMode->count($id);
        if ($nb > 0) {
        header("Location: index.php?action=list&error=cannot_delete&id=" . urlencode($id));
            exit;
        }
    
        $this->salleMode->delete($id);
        header("Location: index.php?action=Salles");
        exit;
    }
    
    public function count($id) {
        return $this->salleMode->count($id);
       
    }
}

?>