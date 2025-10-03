<?php
require_once "./MODELS/AnalyseModel.php";

class CAnalyseController {
    private $AnalyseMode;

    public function __construct(PDO $pdo) {
        $this->AnalyseMode = new CModelAnalyse($pdo);
    }

   
    public function index() {
        
        $profBUT2 = $this->AnalyseMode->getProfBUT2();
        $profBUT3 = $this->AnalyseMode->getProfBUT3();

        $promBUT2 = $this->AnalyseMode->getPromBUT2();
        $promBUT3 = $this->AnalyseMode->getPromBUT3();

        $depBUT2  = $this->AnalyseMode->getDepBUT2();
        $depBUT3  = $this->AnalyseMode->getDepBUT3();

        require_once __DIR__ . "/../VIEWS/admin/pageAnalyse.php";
    }
}
?>
