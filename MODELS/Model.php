<?php
    require_once "../connection.php";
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

        public function addStageDefense() {
            //ajouter une soutenance STAGE/PORTFOLIO
            //récupération infos soutenance
            if (!empty($_POST['note']) && !empty($_POST['commentaireJury'])
            && !empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']))
            {
                $data = array("note" => htmlspecialchars($_POST["note"]),
                      "commentaireJury" => htmlspecialchars($_POST["commentaireJury"]),
                      "presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]),
                      "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                      "date_h" => htmlspecialchars($_POST["date_h"]));
            }
            //préparation requête
            $stmt = $pdo->prepare("INSERT INTO EvalStage ('note', 'commentaireJury', 'presenceMaitreStageApp', 'confidentiel', 'date_h')
            VALUES (?, ?, ?, ?, ?)");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data['note']);
            $stmt->bindParam(2, $data['commentaireJury']);
            $stmt->bindParam(3, $data['presenceMaitreStageApp']);
            $stmt->bindParam(4, $data['confidentiel']);
            $stmt->bindParam(5, $data['date_h']);
            //exécution de la requête
            $stmt->execute();
        }

        public function addEnglishDefense() {
            //ajouter une soutenance ANGLAIS
            //récupération infos soutenance
            if (!empty($_POST['note']) && !empty($_POST['commentaireJury']) && !empty($_POST['date_h']))
            {
                $data = array("note" => htmlspecialchars($_POST["note"]),
                      "commentaireJury" => htmlspecialchars($_POST["commentaireJury"]),
                      "date_h" => htmlspecialchars($_POST["date_h"]));
            }
            //préparation requête
            $stmt = $pdo->prepare("INSERT INTO EvalAnglais ('note', 'commentaireJury', 'date_h')
                            VALUES (?, ?, ?)");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $data['note']);
            $stmt->bindParam(2, $data['commentaireJury']);
            $stmt->bindParam(5, $data['date_h']);
            //exécution de la requête
            $stmt->execute();
        }
    }
?>