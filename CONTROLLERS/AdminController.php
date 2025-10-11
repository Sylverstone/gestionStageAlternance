<?php
    use PHPMailer\PHPMailer\PHPMailer;
    require_once "./MODELS/EnseignantModel.php";
    require_once "./MODELS/EtudiantModel.php";
    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/../Utils/errorCode.php";
    require_once __DIR__ . "/../Utils/Status.php";
    require_once "./Utils/admin.php";
    require_once __DIR__ . "/ControllerDefenseScheduling.php";
    require_once "./Utils/remonte.php";
    require_once "./Utils/calendar.php";

    class CAdminController
    {
        private CModelTeacher $m_model;
        private CModelStudent $m_etuModel;
        private CModelDefenseScheduling $m_defenseModel;
        private CModelGrid $m_modelGrille;

        private array $m_templateNewCritere = ["titre" => "Titre de section", "description" => "Une description",
        "descCourte" => "Critère de section", "descLongue" => "Description du critère de section","noteMaxCritere" => 1,"IdCritere" => -1];

       private array $m_templateNewSection;
       
        public function __construct(PDO $pdo)
        {
            $this->m_model = new CModelTeacher($pdo);
            $this->m_etuModel = new CModelStudent($pdo);
            $this->m_defenseModel = new CModelDefenseScheduling($pdo);
            $this->m_templateNewSection = ["Nouvelle section" => []];
            $this->m_modelGrille = new CModelGrid($pdo);
            array_push($this->m_templateNewSection["Nouvelle section"], $this->m_templateNewCritere);
        }

        public function AdminIndex()
        {
            if(canAccessAdmin())
                include __DIR__ . "/../VIEWS/admin/index.php";
            else
                header("Location: /");
        }

        private function remonteGrille(array $idsAnglais, array $idsPortfolio, array $idsStage)
        {
            $IdEvalAnglais =  $idsAnglais;
            $IdEvalPortfolio = $idsPortfolio;
            $IdEvalStage = $idsStage;

            $this->m_modelGrille->remonteGrille($IdEvalStage, $IdEvalPortfolio, $IdEvalAnglais);
        }

        private function toArray(array | int $arr)
        {
            return is_array($arr) ? $arr : [$arr];
        }

        public function reloadForm()
        {
            if(!isset($_GET["id"]))
            {
                echo "";
                exit;
            }

            $entreprise = $this->m_defenseModel->getEntrepriseByID($_GET["id"]);
            include __DIR__ . "/../VIEWS/admin/GestionEntreprise/utils/reload.php";
        }

        public function gestionEntreprise()
        {
            if($_SERVER["REQUEST_METHOD"] === "POST")
            {
                if((!isset($_POST["submitAction"]) || !isset($_POST["ville"]) || !isset($_POST["codePostal"])) && $_POST["submitAction"] !== "Supprimer")
                {
                    header("Location:/");
                    exit;
                }

                $action = $_POST["submitAction"];

                switch ($action) {
                    case "Ajouter l'entreprise":
                        $entrepriseAlreadyExist = $this->m_defenseModel->entrepriseExist($_POST["nom"]);
                        if($entrepriseAlreadyExist)
                        {
                            header("Location:?action=Entreprise&errorCode=" .errorCode::EntrepriseAlreadyExist->value . "&entreprise=" . $_POST["nom"]);
                            exit;
                        }

                        $this->m_defenseModel->addEntreprise($_POST["nom"], $_POST["ville"], $_POST["codePostal"]);
                        # code...
                        break;
                    
                    case "Modifier l'entreprise":
                        $this->m_defenseModel->updateEntreprise($_POST["nom"],$_POST["ville"], $_POST["codePostal"], $_POST["entreprise"]);

                        break;

                    case "Supprimer":
                        if(!isset($_POST["id"]))
                        {
                            header("Location:/");
                            exit;
                        }
                        $this->m_defenseModel->deleteEntreprise($_POST["id"]);
                        break;
                        
                    default:
                        # code...
                        break;
                }

                header("Location:?action=Entreprise&errorCode=" . errorCode::sucess->value);
                exit;
            }
            $entreprises = $this->m_defenseModel->getEntreprise();
            $errorCode = errorCode::tryFrom($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
            $nomEntreprise = $_GET["entreprise"] ?? "";
            include __DIR__ . "/../VIEWS/admin/GestionEntreprise/index.php";
        }

        public function diffusion()
        {
            if($_SERVER["REQUEST_METHOD"] === "POST")
            {
                if(!isset($_POST["submitAction"]))
                {
                    header("Location:/");
                    exit;
                }

                switch($_POST["submitAction"])
                {
                    case "Remonter":
                    case "Remonter tout":
                        if(!isset($_POST["IdEvalAnglais"]) || !isset($_POST["IdEvalStage"]) || !isset($_POST["IdEvalPortfolio"]))
                        {
                            header("Location:/");
                            exit;
                        }
                        $this->remonteGrille($this->toArray($_POST["IdEvalAnglais"]),$this->toArray($_POST["IdEvalPortfolio"]),$this->toArray($_POST["IdEvalStage"]));

                        header("Location:?action=Diffusion");
                        exit;
                    
                    case "Diffuser tout":
                    case "Diffuser":
                        if(!isset($_POST["IdEtudiant"]))
                        {
                            header("Location:/");
                            exit;
                        }
                        $this->sendmail($this->toArray($_POST["IdEtudiant"]));
                        header("Location:?action=Diffusion");
                        break;

                    case "Télécharger":
                        if(!isset($_POST["IdEtudiant"]))
                        {
                            header("Location:/");
                            exit;
                        }
                        $this->downloadGrille();
                        header("Location?action=Diffusion");
                        break;

                    case "Débloquer":
                        if(!isset($_POST["IdEtudiant"]))
                        {
                            header("Location:/");
                            exit;
                        }
                        $this->debloqueGrille();
                        header("Location:?action=Diffusion");
                        break;

                    case "Envoyer":
                        $this->sendMailToEnseignant();
                        header("Location:?action=Diffusion");
                        break;

                }

            }

            $PastSoutenanceSaisie = $this->m_modelGrille->GetPastSoutanceSaisie();
            $EvalWhoCanBeRemonte = $this->m_modelGrille->GetEvalWhoCanBeRemonte();
            $EvalWhoCanBeDiffuse = $this->m_modelGrille->GetEvalsWhoCanBeDiffuse();
            include __DIR__ . "/../VIEWS/admin/diffuse.php";

        }

        private function sendMailToEnseignant()
        {
            $message = $_POST["message"];
            $mailTuteur = $_POST["mail"];
            $TuteurName = $_POST["nom"];

            require __DIR__ . "/../vendor/autoload.php";
            $json = file_get_contents(__DIR__ . "/../config.json");
            $jsonData = json_decode($json,true);

            try
            {
                $Objet = "Retard de la saisie des notes pour l'étudiant " . $TuteurName;

                $Message = $message;

                $mail = new PHPMailer(true);

                $mail->isSMTP();
                $mail->SMTPAuth = true;

                $mail->Host = "smtp.gmail.com";
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587; 

                $mail->Username = $jsonData["USER"];
                $mail->Password = $jsonData["MDP"];

                $mail->setFrom($jsonData["USER"], "{$_SESSION['nom']}");
                $mail->addAddress($mailTuteur,$TuteurName);

                $mail->Subject = $Objet;
                $mail->Body = $Message;

                $mail->CharSet="UTF-8";
                $mail->Encoding="base64";
                $mail->send();
            }
            catch(Exception $e)
            {
                echo $e;
                echo "Une erreur à eu lieu";
            }
        }

        public function sendmail(array $Ids)
        {
            foreach($Ids as $Id)
            {
                $this->m_modelGrille->diffuseNote($Id);
                $nom = $this->m_etuModel->GetNameByID($Id);
                $mailEtu = $this->m_etuModel->GetMailByID($Id);
                $etudiant = $this->m_etuModel->GetEtudiantByID($Id);

                $hash = password_hash($mailEtu . $Id . $nom, PASSWORD_DEFAULT);
                $json = file_get_contents(__DIR__ . "/../config.json");

                require __DIR__ . "/../vendor/autoload.php";
                $jsonData = json_decode($json,true);
                
                try
                {
                    $Email = $mailEtu;
                    $Objet = "Relevé de notes - $nom";

                    $Message = "Bonjour $etudiant,\nVeuillez trouver ci-dessous votre relevé de notes :\nhttp://localhost:8080/?action=lien&q=$hash&l=$mailEtu\nCe document récapitule vos résultats. Vous pourrez le consulter et le conserver pour vos dossiers personnels.\n\nCordialement,\nL’équipe pédagogique :)";

                    $mail = new PHPMailer(true);

                    $mail->isSMTP();
                    $mail->SMTPAuth = true;

                    $mail->Host = "smtp.gmail.com";
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587; 

                    $mail->Username = $jsonData["USER"];
                    $mail->Password = $jsonData["MDP"];

                    $mail->setFrom($jsonData["USER"], "{$_SESSION['nom']}");
                    $mail->addAddress("$mailEtu","$etudiant");

                    $mail->Subject = $Objet;
                    $mail->Body = $Message;

                    $mail->CharSet="UTF-8";
                    $mail->Encoding="base64";
                    $mail->send();
                }
                catch(Exception $e)
                {
                    echo $e;
                    echo "Une erreur à eu lieu";
                }
            }
        }

        private function debloqueGrille()
        {
            $id = $_POST["IdEtudiant"];
            $this->m_modelGrille->debloquerEvalWithId($id);

            header("Location:?action=Diffusion");
            exit;
        }

        public function downloadGrille()
        {
            //recup l'id de l'etudiant
            $idEtu = $_POST["IdEtudiant"];

            $nomPrenom = $this->m_modelGrille->getNom($idEtu);

            $nom = "grilles_notes_".$idEtu."_".$nomPrenom['nom']."_".$nomPrenom['prenom'].".csv";

            ob_clean();
            ob_start();

            header('Content-Type: text/csv; charset=utf-8');
            header("Content-Disposition: attachment; filename=$nom");

            $output = fopen('php://output', 'w');

            fwrite($output, "\xEF\xBB\xBF");

            
            fputcsv($output, ["Notes de ".$nomPrenom['prenom']." ".$nomPrenom['nom']]);
            fputcsv($output, [""]);

            $typeGrille = ["STAGE","PORTFOLIO","ANGLAIS"];
            foreach ($typeGrille as $pType)
            {
                $grille = $this->m_modelGrille->getGrille($idEtu, $pType);
                $noteTotalMax = 0;
                if ($grille)
                {
                    fputcsv($output, [$pType]);
                    fputcsv($output, ['Nom du critère', 'Description', 'Note'], ';'); 
                    

                    foreach ($grille as $ligne) 
                    {
                        $nomCritere = $ligne['nomCritere'] ?? '';
                        $descCritere = preg_replace("/\s+/", " ", $ligne['descriptionCritere'] ?? '');
                        $noteTotalMax+= $ligne['noteMax'];
                        $note = $ligne['noteCritere'] ?? 0;

                        fputcsv($output, [$nomCritere, $descCritere, $note,"/".$ligne['noteMax']], ';');
                    }
                    fputcsv($output, ["Total :", $ligne['note'],"/".$noteTotalMax],';');
                    fputcsv($output, [""]);
                }
            }

            fclose($output);

            ob_end_flush();
            exit;
        }

        public function param()
        {
            if($_SERVER["REQUEST_METHOD"] === "POST")
            {
                $ERemonteValue = ERemonte::tryFrom($_POST["remonte"] ?? "Remonte manuelle") ?? ERemonte::RemonteManuelle;
           
                $this->m_model->SetParametrage($ERemonteValue);
                header("Location:?action=parametre&code=" . errorCode::sucess->value);
                exit;                
            }
            $code = errorCode::tryFrom($_GET["code"] ?? 0) ?? errorCode::NoError;
            $params = $this->m_model->GetParametrage();
            if(!is_array($params))
                $params = ["remonteAuto" => 0, "remontePeriodique" => 0, "remonteManuelle" => 1];
            include __DIR__ . "/../VIEWS/admin/OutilsParametrageAdmin.php";
        }

        public function Grille()
        {
            if(canAccessAdmin())
            {

                $ModelStatus = $this->m_defenseModel->GetModelesStatus();
                $ModelExist = $this->m_defenseModel->GetModelesExistence();

                $soutenanceStageAlreadyInUse = $ModelStatus["soutenanceInUse"];
                $soutenancePortfolioInUse = $ModelStatus["portfolioInUse"];
                $rapportInUse = $ModelStatus["rapportInUse"];
                $anglaisInUse = $ModelStatus["anglaisInUse"];
                $stageInUse = $ModelStatus["stageInUse"];

                $soutenanceExist = $ModelExist["SOUTENANCEEXIST"];
                $anglaisExist = $ModelExist["ANGLAISEXIST"];
                $portfolioExist = $ModelExist["PORTFOLIOEXIST"];
                $stageExist = $ModelExist["STAGEEXIST"];
                $rapportExist = $ModelExist["RAPPORTEXIST"];

                $code = errorCode::tryFrom($_GET["code"] ?? 0) ?? errorCode::NoError;

                include __DIR__ . "/../VIEWS/admin/gestiongrille/choix.php";
            }
            else
                header("Location:/");
        }

        private function ParseGrille(array $Grille)
        {
            $Sections = [];

            foreach($Grille as $data)
            {
                if(in_array($data["titre"], $Sections))
                    continue;
                array_push($Sections,$data["titre"]);
            }

            $GrilleData = [];
            foreach($Sections as $section)
            {
                $GrilleData[$section] = [];
            }

            foreach($GrilleData as $key => $value)
            {
                foreach($Grille as $grille)
                {
                    if($grille["titre"] != $key)
                        continue;

                    array_push($GrilleData[$key], $grille);
                }
            }

            return $GrilleData;
        }

        public function ChangeGrille()
        {
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    $modification = $_POST["modification"] == "1" ? true : false;
                    $IdModeleEval = $_POST["IdModeleEval"];
        
                    $lastYearOfGrille = $this->m_defenseModel->GetLastYearGrille($_POST["type"]);
                    $anneeDebut = $lastYearOfGrille["anneeDebut"] == date("Y") ? (int)date("Y") + 1 : (int)date("Y");

                    if($_SESSION["GrilleData"] === $_SESSION["AncienGrilleData"])
                    {
                        header("Location:?action=Grille");
                        exit;
                    }

                    $GrilleData = [];
                    $i = 1;
                    while(isset($_POST["SectionName$i"]))
                    {
                        $GrilleData[$_POST["SectionName$i"]] = [];
                        $i++;
                    }

                    $id = 1;
                    foreach($GrilleData as $key => &$value)
                    {
                        $i = 1;
                        while(isset($_POST["{$id}CritereEval$i"]))
                        {
                            $nomCritere = $_POST["{$id}CritereEval$i"];
                            $desc = $_POST["{$id}DescriptionCritereEval$i"];
                            $noteMax = (int)$_POST["{$id}NoteCritereEval$i"];
                            $idCritere = $_POST["{$id}IdCritere$i"];

                            array_push($value, ["descCourte" => $nomCritere, "descLongue" => $desc, "noteMax" => $noteMax, "IdCritere" => $idCritere]);
                            $i++;
                        }
                        $id++;
                    }

                    $this->m_defenseModel->SaveNewModele($GrilleData, match($_SESSION["typeGrille"]){
                        "SOUTENANCE" => ETypePresentation::DefenseInternship,
                        "PORTFOLIO" => ETypePresentation::Portfolio,
                        "STAGE" => ETypePresentation::EvaluationStage,
                        "ANGLAIS" => ETypePresentation::English,
                        "RAPPORT" => ETypePresentation::RapportInternship
                    }, $anneeDebut, (int)$IdModeleEval, $modification);

                    header("Location:?action=Grille&code=" . errorCode::sucess->value);
                    exit;
                }

                $type = ETypePresentationToStr(ETypePresentation::tryFrom($_GET["type"]));

                $r = $this->m_defenseModel->GetModelInUse($type);
                $modification = $r["ModelInUse"] <= 0 ? 1 : 0;
                if($modification == 1)
                {
                    $existence  = $this->m_defenseModel->GetOneModelExist($type);
                    //Si la modification est activé, alors que le model n'existe pas encore, on met la modif a 0 car on doit l'ajouter.
                    //La modification est mise a vrai quand model n'est pas en utilisation, mais quand il n'existe pas il n'est pas en utilisation aussi !
                    $modification = $existence["existence"] <= 0 ? 0 : 1;
                }
                if(!$type)
                {
                    echo "";
                    exit;
                }
                
                if(!isset($_SESSION["GrilleData"]) || (isset($_SESSION["GrilleData"]) && $_SESSION["typeGrille"] != $type))
                {
                    error_log("fetch from db");
                    $Grille = $this->m_defenseModel->GetLastModele($type);
                    $IdModele = count($Grille) == 0 ? -1 : $Grille[0]["IdModeleEval"];
                    $_SESSION["IdModele"] = $IdModele;
                    $GrilleData = $this->ParseGrille($Grille);
                    $_SESSION["AncienGrilleData"] = $GrilleData;
                }
                else
                {
                    error_log("caching");
                    $GrilleData = $_SESSION["GrilleData"];
                }

                if(!isset($_SESSION["AncienGrilleData"]))
                {
                    $_SESSION["AncienGrilleData"] = $GrilleData;
                }

                $_SESSION["GrilleData"] = $GrilleData;
                $_SESSION["typeGrille"] = $type;

                $errorCode = errorCode::from($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
                include __DIR__ . "/../VIEWS/admin/gestiongrille/ajout.php" ;
            }
            else
                echo "";
        }


        public function filter()
        {
            if(canAccessAdmin())
            {
                $filter = $_GET["filter"] ?? "d_date";
                
                if($filter != "d_date")
                {
                    $arrangement = $_GET["arr"] ?? "";
                    $filter = $arrangement . $filter;
                }

                //on récupère les filtre avec $_SESSION[filter]
                $soutenances = $this->m_model->GetGrilleTeachers($filter,$_SESSION["filter"] ?? []);
                foreach($soutenances as $soutenance){
                    include __DIR__ . "/../VIEWS/admin/Utils/affichageGrille.php";
                }
            }
            else
                echo "";
        }

        public function Switch()
        {
            $to = $_GET["to"] ?? "";
            if($to == "")
                return;

            switch ($to) {
                case 'Enseignant':
                    $_SESSION["mode"] = "Enseignant";
                    break;

                case "Admin":
                    $_SESSION["mode"] = "Admin";
                    break;

                default:
                    # code...
                    break;
            }

            header("Location: /");
        }
        
        public function Soutenances()
        {
            if(canAccessAdmin())
            {
                $filter = $_GET["filter"] ?? "d_date";
                
                if($filter != "d_date")
                {
                    $arrangement = $_GET["arr"] ?? "";
                    $filter = $arrangement . $filter;
                }

                $postFilter = $_SERVER["REQUEST_METHOD"] === "POST" ? $_POST : [];
                //sert pour récupérer les filtres plus tard
                $_SESSION["filter"] = $postFilter;
                $soutenances = $this->m_model->GetGrilleTeachers($filter,$postFilter);
                include __DIR__ . "/../VIEWS/admin/soutenances.php";
            }
            else
                header("Location: /");

        }

        public function increaseMonth()
        {
            if(!canAccessAdmin())
            {
                echo "";
                exit;
            }

            if(!isset($_SESSION["calendar"]))
            {
                echo "";
                exit;
            }

            /**@var Calendar $calendar */
            $calendar = $_SESSION["calendar"];

            $calendar->resetEvent();
            
            $date = new DateTime($calendar->dateFormat());
            $date = $date->add(new DateInterval("P1M"));
            
            $calendar->increaseMonth();
            $this->addEventsInCalendar($calendar, $calendar->getYear(),$calendar->getMonth());

            echo $calendar;
            $_SESSION["calendar"] = $calendar;
        }

        public function actualiseCalendar()
        {
            if(!canAccessAdmin())
            {
                header("Location:/");
                exit;
            }
            $calender = new Calendar();
            $this->addEventsInCalendar($calender, (int)date("Y"), (int)date("m"));
            echo $calender;
            $_SESSION["calendar"] = $calender;
        }

        public function decreaseMonth()
        {
            if(!canAccessAdmin())
            {
                echo "";
                exit;
            }

            if(!isset($_SESSION["calendar"]))
            {
                echo "";
                exit;
            }

            /**@var Calendar $calendar */
            $calendar = $_SESSION["calendar"];

            $calendar->resetEvent();

            $date = new DateTime($calendar->dateFormat());

            $date = $date->modify("-1 month");
            
            $calendar->decreaseMonth();   
            $this->addEventsInCalendar($calendar, $calendar->getYear(),$calendar->getMonth());

            echo $calendar;
            $_SESSION["calendar"] = $calendar;
        }

        private function addEventsInCalendar(Calendar &$calendar, int $year, int $month)
        {
            $events = $this->m_model->getEvenement($year, $month);
            //print_r($events);
            foreach($events as $event)
            {
                $type = ETypePresentation::tryFrom($event["type"]);
                $calendar->add_event("",$event["fulldate"],1,$type,
                            $event["Enseignants"],$event["candidat"], 
                            $event["IdSalle"], $event["date"]);
            }
        }

        public function showCalendar()
        {
            if(!canAccessAdmin())
            {
                header("Location:/");
                exit;
            }
            if(!isset($_SESSION["calendar"]))
            {
                $calendar = new Calendar();
                $this->addEventsInCalendar($calendar, (int)date("Y"), (int)date("m"));
                $_SESSION["calendar"] = $calendar;
            }
            else
            {
                $calendar = $_SESSION["calendar"];
            }
            include __DIR__ . "/../VIEWS/admin/Calendrier/calendrier.php";
        }   
        
        public function RetirerProf()
        {

            if(canAccessAdmin())
            {
                if (isset($_GET["id"]))
                {
                    try {
                        $this->m_model->DeleteEnseignant($_GET["id"]);
                        header("Location: index.php?action=RetirerProf");                       //code...
                    } catch (PDOException $e) {
                        $errorCode = errorCode::UnknowError;

                        if($e->getCode() == errorCode::IntegrityViolation->value)
                            $errorCode = errorCode::CannotDeleteTeacher;
                        
                        error_log($e->getCode());
                        header("Location:?action=RetirerProf&errorCode=".$errorCode->value);
                        exit;
                    }

                }
                else
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $profs = $this->m_model->GetAllEnseignants($search);
                    $errorCode = errorCode::from((int)($_GET["errorCode"] ?? 0)) ?? errorCode::NoError;
                    $mail = $_GET["mail"] ?? "mail inconnu";
                    include __DIR__ . "/../VIEWS/admin/retirer_prof.php";
                }
            }
            else
            {
                header("Location: /");
            }
        }

        public function AjouterProf()
        {
            if(canAccessAdmin())
            {

                if($_SERVER["REQUEST_METHOD"] === "POST")
                {
                    try
                    {
                        if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mail']))
                        {
                            $this->m_model->AddEnseignant($_POST['nom'],$_POST['prenom'],$_POST['mail']);
                            header("Location:?action=RetirerProf");
                            exit;
                        }
                    }
                    catch(Exception $e)
                    {
                        header("Location:?action=RetirerProf&errorCode=" . errorCode::mailAlreadyExist->value . "&mail=" . $_POST["mail"]);
                        exit;
                    }                    
                    header("Location:/");
                    exit;
                    
                }
                //Affichage
                include __DIR__ . "/../VIEWS/admin/ajouter_prof.php";
            }
            else
            {
                header("Location: /");
            }
        }

        public function RetirerEtu()
        {
            if(canAccessAdmin())
            {
                if (isset($_GET["id"]))
                {
                    try
                    {
                        $this->m_etuModel->DeleteEtudiant($_GET["id"]);
                        header("Location: index.php?action=RetirerEtu");
                        exit;
                    }
                    catch(PDOException $e)
                    {
                        $errorCode = errorCode::UnknowError;

                        if($e->getCode() == errorCode::IntegrityViolation->value)
                            $errorCode = errorCode::CannotDeleteTeacher;      

                        header("Location:?action=RetirerEtu&errorCode=".$errorCode->value);
                        exit;                    
                    }
                }
                else
                {
                    $search = empty($_GET["search"]) ? "" : $_GET["search"];
                    $etus = $this->m_etuModel->GetAllEtudiants($search);
                    $errorCode = errorCode::from((int)($_GET["errorCode"] ?? 0)) ?? errorCode::NoError;
                    $mail = $_GET["mail"] ?? "mail inconnu";
                    include __DIR__ . "/../VIEWS/admin/SupprimerEtudiant.php";
                }
            }
            else
            {
                header("Location: /");
            }
        }

        public function AjouterEtu()
        {
            if(canAccessAdmin())
            {
                if($_SERVER["REQUEST_METHOD"] == "POST")
                {
                    try 
                    {
                        if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['mail']))
                        {
                            $this->m_etuModel->AddEtudiant($_POST['nom'],$_POST['prenom'],$_POST['mail']);
                            header("Location: ?action=RetirerEtu");
                            exit;
                        }
                        header("Location:/");
                        exit;
                    }
                    catch(Exception $e)
                    {
                        header("Location:?action=RetirerEtu&errorCode=" . errorCode::mailAlreadyExist->value . "&mail=" . $_POST["mail"]);
                        exit;
                    }

                }
                //Affichage

                $erroCode = errorCode::tryFrom($_GET["errorCode"] ?? 0) ?? errorCode::NoError;
                
                include __DIR__ . "/../VIEWS/admin/AjouterEtudiant.php";
            }
            else
            {
                header("Location: /");
            }
        }
    }