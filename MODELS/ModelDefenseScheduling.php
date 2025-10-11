<?php

//Model de planification des soutenances (ajout, modif, suppr)
    class CModelDefenseScheduling
    {
        private PDO $m_pdo;
        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }


        public function getTeacherByName(string $professeur) {
            //préparation requête
            $stmt = $this->m_pdo->prepare("SELECT IdEnseignant FROM enseignants Where concat(enseignants.nom,enseignants.prenom)= (?) LIMIT 1");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $professeur);
            //exécution
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            //retour de la valeur
            return $row ? $row['IdEnseignant'] : null;
        }

        public function GetDefenses(string $filter)
        {
            $stmt = $this->m_pdo->prepare("CALL GetSoutenances(?)");
            $stmt->execute([$filter]);
            $stmt = $this->m_pdo->query("SELECT * FROM tmpSoutenances");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);         
        }

        public function getStudentByName(string $nom, string $prenom) {
            //préparation requête
            $stmt = $this->m_pdo->prepare("SELECT IdEtudiant FROM etudiantsbut2ou3 WHERE nom = (?) AND prenom =(?) LIMIT 1");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $prenom);
            //exécution
            $stmt->execute();
            //retour de la valeur
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $row['IdEtudiant'] : null;
        }

        public function GetModelesStatus()
        {
            $stmt = $this->m_pdo->query("CALL MostRecentModelUse()");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetModelesExistence()
        {
            $stmt = $this->m_pdo->query("CALL GetModelExist()");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        public function GetLastModeleYear(string $type)
        {
            //GetLastYearOfGrille
            $stmt = $this->m_pdo->prepare("CALL GetLastYearOfGrille(?)");
            $stmt->execute([$type]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function GetModelInUse(string $type)
        {
            $stmt = $this->m_pdo->prepare("CALL GetModelInUse(?)");
            $stmt->execute([$type]);
            return $stmt->fetch(PDO::FETCH_ASSOC);            
        }

        public function GetOneModelExist(string $nature)
        {
            $stmt = $this->m_pdo->prepare("CALL GetOneModelExist(?)");
            $stmt->execute([$nature]);
            return $stmt->fetch(PDO::FETCH_ASSOC);            
        }

        public function GetLastYearGrille(string $type)
        {
            $stmt = $this->m_pdo->prepare("CALL GetLastYearOfGrille(?)");
            $stmt->execute([$type]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function GetLastModele(string $type)
        {
            $stmt = $this->m_pdo->prepare("CALL PROCEDURE_GetInfo(?)");
            $stmt->execute([$type]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function entrepriseExist(string $nom): int | false
        {
            $stmt = $this->m_pdo->prepare("CALL entrepriseExist(?)");
            $stmt->execute([$nom]);
            return $stmt->fetchColumn();
        }

        public function addEntreprise(string $nom, string $ville, int $codePostal)
        {
            $stmt = $this->m_pdo->prepare("INSERT INTO entreprises(nom,villeE,codePostal) VALUES(?,?,?)");
            $stmt->execute([$nom,$ville,$codePostal]);
        }

        public function getEntrepriseByID(int $id)
        {
            $stmt = $this->m_pdo->prepare("SELECT * FROM entreprises WHERE IdEntreprise = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();            
        }
        public function getEntreprise()
        {
            $stmt = $this->m_pdo->query("CALL GetEntreprises()");
            //récupère les données de l'entreprises + si elle a été utilisé ou non
            return $stmt->fetchAll();
        }

        public function deleteEntreprise(int $id)
        {
            $stmt = $this->m_pdo->prepare("DELETE FROM entreprises WHERE IdEntreprise = ?");
            $stmt->execute([$id]);
        }
        public function updateEntreprise(string $nom, string $ville, int $codePostal, int $id)
        {
            $stmt = $this->m_pdo->prepare("UPDATE entreprises SET nom = ?, villeE = ?, codePostal = ? WHERE IdEntreprise = ?");
            $stmt->execute([$nom,$ville,$codePostal,$id]);
        }

        public function SaveNewModele(array $body, ETypePresentation $type, int $anneeDebut, int $modeleEval, bool $modification)
        {

            //Pour créer un nouveau modèle c'est bien, mais pour recréer un ancien c'est extrement mid ! faudrait récupérer l'id du modele actuelle déjà, puis fait des trucs en fonctions.
            $nomGrille = "";
            switch ($type) {
                case ETypePresentation::DefenseInternship:
                    $nomGrille = "Grille d'évaluation des soutenances $anneeDebut";
                    break;
                
                case ETypePresentation::Portfolio:
                    $nomGrille = "Grille d'évaluation des portfolios $anneeDebut";
                    break;
                
                case ETypePresentation::English:
                    $nomGrille = "Grille d'évaluation des soutenances d'anglais $anneeDebut";
                    break;

                case ETypePresentation::EvaluationStage:
                    $nomGrille = "Grille d'évaluation du stage $anneeDebut";
                    break;
                
                case ETypePresentation::RapportInternship:
                    $nomGrille = "Grille d'évaluation du rapport de stage $anneeDebut";
                    break;
                
                default:
                    $nomGrille = "Grille d'évaluation inconnu $anneeDebut";
                    break;
            }

            //titre et id des sections
            $sectionData = [];
            foreach(array_keys($body) as $key)
            {
                if(array_key_exists($key,$sectionData))
                    continue;
                $sectionData[$key] = -1; //val par défaut
            }

            $stmt = $this->m_pdo->prepare("INSERT INTO sectioncritereeval(titre) VALUES (?)");
            foreach(array_keys($sectionData) as $titre)
            {
                //On crée la section                
                $stmt->execute([$titre]);
                $sectionData[$titre] = $this->m_pdo->lastInsertId();
                $stmt->closeCursor();
            }            
            $total = 0;
            foreach($body as $sectionTitre => &$critereData)
            {
                foreach($critereData as &$critere)
                {
                    $idCritere = &$critere["IdCritere"];
                    $idSection = (int)$sectionData[$sectionTitre];
                    $noteMax = (int)$critere["noteMax"];
                    $total += $noteMax;
                    $descLongue = $critere["descLongue"];
                    $descCourte = $critere["descCourte"];

                    $stmt = $this->m_pdo->prepare("CALL CritereIsInSection(?,?)");
                    $stmt->execute([$idCritere,$idSection]);
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    $stmt->closeCursor();

                    $CritereExist = $idCritere != -1;

                    if(!$CritereExist)
                    {
                        //Si le critère existe pas on le créer, sans soucis.
                        $stmt = $this->m_pdo->prepare("INSERT INTO critereseval(descLongue,descCourte) VALUES (?,?)");
                        $stmt->execute([$descLongue,$descCourte]);     
                        $idCritere = $this->m_pdo->lastInsertId();         
                        $stmt->closeCursor();      
                    }
                    else
                    {
                        $stmt = $this->m_pdo->query("SELECT descLongue,descCourte FROM critereseval WHERE IdCritere = $idCritere");
                        $result = $stmt->fetch(PDO::FETCH_ASSOC);
                        $stmt->closeCursor();

                        if(!($result["descLongue"] == $critere["descLongue"] && $result["descCourte"] == $critere["descCourte"]))
                        {
                            $change = true;
                            //Le critere est pas le même que dans la bdd
                            $stmt = $this->m_pdo->prepare("INSERT INTO critereseval(descLongue,descCourte) VALUES (?,?)");
                            $stmt->execute([$descLongue,$descCourte]);
                            $stmt->closeCursor();
                            $critere["IdCritere"] = $this->m_pdo->lastInsertId();
                            $idCritere = $this->m_pdo->lastInsertId();
                        }
                    }

                    //Ajout des critères à la section;
                    $stmt = $this->m_pdo->prepare("INSERT INTO sectioncontenircriteres(IdSection,IdCritere,ValeurMaxCritereEVal) VALUES(?,?,?)");
                    $stmt->execute([$idSection,$idCritere,$noteMax]);
                    $stmt->closeCursor();

                }
            }



            $t = ETypePresentationToStr($type);
            if(!$modification)
            {
                $stmt = $this->m_pdo->prepare("INSERT INTO modelesgrilleeval(natureGrille,noteMaxGrille,nomModuleGrilleEvaluation,anneeDebut) VALUES (?,?,?,?)");
                $stmt->execute([$t, $total, $nomGrille, $anneeDebut]);
                $idModele = $this->m_pdo->lastInsertId();
                $stmt->closeCursor();
            }
            else
                $idModele = $modeleEval;
            //On met les sections au modèles
            if($modification)
            {
                //Si modification alors on supprime tout les anciens trucs
                $stmt = $this->m_pdo->prepare("DELETE FROM sectionseval WHERE IdModeleEval = ?");
                $stmt->execute([$idModele]);
                $stmt->closeCursor();
            }

            foreach($sectionData as $titre => &$id)
            {
                $stmt = $this->m_pdo->prepare("INSERT INTO sectionseval(IdModeleEval,IdSection) VALUES (?,?)");
                $stmt->execute([$idModele,$id]);
                $stmt->closeCursor();
            }

            unset($_SESSION["GrilleData"]);
            unset($_SESSION["typeGrille"]);
            unset($_SESSION["AncienGrilleData"]);

        }

    
        //ajouter une soutenance STAGE/PORTFOLIO
        public function addStageDefense() {
            if (   !empty($_POST['date'])                       && !empty($_POST['heure'])
                && !empty($_POST["IdSalle"])                    && !empty($_POST["EnseignantTuteur"])     
                && !empty($_POST["SecondEnseignant"])           && !empty($_POST["nomMaitreStageApp"])
                && !empty($_POST["nomEntreprise"])              && !empty($_POST["villeE"])
                && !empty($_POST["codePostal"])                 && !empty($_POST["sujet"])
                )
            {
                $IdEtudiant = $_POST['IdEtudiant'];
                $IdEnseignantTuteur = $this->getTeacherByName(htmlspecialchars($_POST['EnseignantTuteur']));
                $IdSecondEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['SecondEnseignant']),);
                
                $dateObj = DateTime::createFromFormat('Y-m-d H:i', $_POST["date"] . ' ' . $_POST["heure"]); 
                $date_h = $dateObj->format('Y-m-d H:i');
                $anneeDebut = $dateObj->format('Y');
                
                $sujet = htmlspecialchars($_POST['sujet']);
                $nomMaitreStage = htmlspecialchars($_POST['nomMaitreStageApp']);

                // on convertit le true ou false de la checkbox en 1 ou 0
                $presenceMaitreStage = isset($_POST["maitreStage"]) ? 1 : 0;
                $confidentiel        = isset($_POST["confidentiel"]) ? 1 : 0;
                $alternance          = isset($_POST["alternanceBUT3"]) ? 1 : 0;     


                // Requête pour récupérer l'id du ModeleEval le plus récent
                //attention stage à un espace
                $stmt = $this->m_pdo->prepare("SELECT IdModeleEval FROM modelesgrilleeval where modelesgrilleeval.natureGrille='STAGE' ORDER BY anneeDebut DESC LIMIT 1;");
                $stmt->execute();
                $IdModeleEval = $stmt->fetchColumn();
                //envoyer une erreur si vide 


                $data = ["presenceMaitreStageApp" => $presenceMaitreStage , 
                        "confidentiel" => $confidentiel,
                        "date_h" => $date_h, 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        "IdEnseignantTuteur" => $IdEnseignantTuteur, 
                        "IdSecondEnseignant" => $IdSecondEnseignant, 
                        'IdEtudiant' => $IdEtudiant, 
                        'anneeDebut' => $anneeDebut,
                        "IdModeleEval" => $IdModeleEval, "Statut" => "SAISIE"
                        ];

                //Requête pour ajouter une eval de stage
                $stmt = $this->m_pdo->prepare("INSERT INTO evalstage (presenceMaitreStageApp, confidentiel, date_h, IdSalle, IdEnseignantTuteur, IdSecondEnseignant, IdEtudiant, anneeDebut, Statut, IdModeleEval )
                                                VALUES (:presenceMaitreStageApp, :confidentiel, :date_h, :IdSalle, :IdEnseignantTuteur, :IdSecondEnseignant, :IdEtudiant, :anneeDebut, :Statut , :IdModeleEval);"
                                            );
                $stmt->execute($data);
                
                //Ajout d'une entreprise
                $stmt = $this->m_pdo->prepare("CALL entrepriseExist(?)");
                $stmt->execute([$_POST["nomEntreprise"]]);
                $exist = $stmt->fetchColumn();

                if(!$exist)
                {
                    $stmt = $this->m_pdo->prepare("INSERT INTO entreprises(nom,villeE,codePostal) 
                                                VALUES (?,?,?);");
                    $stmt->execute([htmlspecialchars($_POST['nomEntreprise']),htmlspecialchars($_POST['villeE']),htmlspecialchars($_POST['codePostal'])]);
                    $IdEntreprise = $this->m_pdo->lastInsertId();
                }
                else
                {
                    $stmt = $this->m_pdo->prepare("SELECT IdEntreprise FROM entreprises WHERE nom = ?");
                    $stmt->execute([$_POST["nomEntreprise"]]);
                    $IdEntreprise = $stmt->fetchColumn();
                }                
                //liaison dans la table anneeStage
                  
                $but3sinon2 = isset($_POST["but3"]) ? 1 : 0;

                $stmt = $this->m_pdo->prepare("INSERT INTO anneestage(anneeDebut,IdEtudiant,IdEntreprise,but3sinon2,alternanceBUT3,nomMaitreStageApp,sujet) 
                                               VALUES (?,?,?,?,?,?,?);"
                                             );
                $stmt->execute([$anneeDebut,$IdEtudiant,$IdEntreprise,$but3sinon2,$alternance,$nomMaitreStage,$sujet]);
            }
        }


//ajouter une soutenance ANGLAIS
        public function addEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['date'])                  && !empty($_POST['heure'])
                && !empty($_POST["IdSalle"])            && !empty($_POST["Enseignant"])
                )
            {
                $IdEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['Enseignant']));
                $IdEtudiant = $_POST['IdEtudiant'];

                $dateObj = DateTime::createFromFormat('Y-m-d H:i', $_POST["date"] . ' ' . $_POST["heure"]);
                $dateS = $dateObj->format('Y-m-d H:i:s');
                $anneeDebut = date("Y");
                

                // Requête pour récupérer l'id du ModeleEval le plus récent
                $stmt = $this->m_pdo->prepare("SELECT IdModeleEval FROM modelesgrilleeval where modelesgrilleeval.natureGrille='ANGLAIS' ORDER BY anneeDebut DESC LIMIT 1;");
                $stmt->execute();
                $IdModeleEval = $stmt->fetchColumn() ;// si null erreur;

                $data = ["dateS"=>$dateS, 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'IdEnseignant'=>$IdEnseignant, 'IdEtudiant'=>$IdEtudiant, 'anneeDebut'=>$anneeDebut,
                        "IdModeleEval" => $IdModeleEval, "Statut" => "SAISIE"];
           

                //préparation requête
                $stmt = $this->m_pdo->prepare("INSERT INTO evalanglais (dateS, IdSalle, IdEnseignant, IdEtudiant, anneeDebut, Statut, IdModeleEval )
                                                VALUES (:dateS, :IdSalle, :IdEnseignant, :IdEtudiant, :anneeDebut, :Statut, :IdModeleEval);"
                                            );

                //exécution de la requête
                $stmt->execute($data);
            }
        }

//suppression d'une soutenance de stage
        public function removeStageDefense($idEtu) 
        {
            //il  faut que je supprime l'entreprise, supprimer l'annee stage et ensuite suprimer evalstage
            $stmt = $this->m_pdo->prepare("SELECT anneestage.IdEntreprise as IdEntreprise FROM anneestage where anneestage.anneeDebut = ? AND IdEtudiant = ?");
            $stmt->execute([date("Y"),$idEtu]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            $stmt =$this->m_pdo->prepare("DELETE FROM anneestage WHERE anneestage.anneeDebut = ? AND anneestage.IdEtudiant = ?");
            $stmt->execute([date("Y"),$idEtu]);

            $stmt=$this->m_pdo->prepare("DELETE FROM entreprises WHERE entreprises.IdEntreprise = ?");
            $stmt->execute([$row['IdEntreprise']]);

            $stmt =$this->m_pdo->prepare("DELETE FROM evalstage WHERE evalstage.IdEtudiant = ? and evalstage.anneeDebut = ?");
            $stmt->execute([$idEtu,date("Y")]);

        }

        //suppression d'une soutenance d'anglais
        public function removeEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalAnglais']))
            {
                $data = htmlspecialchars($_POST["IdEvalAnglais"]);
                
                //préparation requête
                $stmt = $this->m_pdo->prepare("DELETE FROM evalanglais WHERE 'evalanglais'.'IdEvalAnglais' = ?");
                //exécution de la requête
                $stmt->execute([$data]);
            }
        }

        //modifier des soutenances de stage
        public function modifyStageDefense() {
    if (!empty($_POST['date']) && !empty($_POST['heure'])
        && !empty($_POST["IdSalle"]) && !empty($_POST["EnseignantTuteur"])     
        && !empty($_POST["SecondEnseignant"]) && !empty($_POST["nomMaitreStageApp"])
        && !empty($_POST["nomEntreprise"]) && !empty($_POST["villeE"])
        && !empty($_POST["codePostal"]) && !empty($_POST["Sujet"])) 
    {
        $IdEtudiant = $_POST['IdEtudiant'];
        $IdEnseignantTuteur = $this->getTeacherByName(htmlspecialchars($_POST['EnseignantTuteur']));
        $IdSecondEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['SecondEnseignant']));
        
        // format date + heure
        $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $_POST["date"] . ' ' . $_POST["heure"]); 
        if (!$dateObj) {
            throw new Exception("Erreur de format de date/heure");
        }
        $date_h = $dateObj->format('Y-m-d H:i');
        $anneeDebut = date("Y");

        // nettoyage variables
        $sujet = htmlspecialchars($_POST['Sujet']);
        $nomMaitreStage = htmlspecialchars($_POST['nomMaitreStageApp']);
        $nomEntreprise = htmlspecialchars($_POST['nomEntreprise']);
        $villeE = htmlspecialchars($_POST['villeE']);
        $codePostal = htmlspecialchars($_POST['codePostal']);
        $IdEntreprise = $_POST["IdEntreprise"];

        // checkboxes -> booléens
        $presenceMaitreStage = isset($_POST["maitreStage"]) ? 1 : 0;
        $confidentiel        = isset($_POST["confidentiel"]) ? 1 : 0;
        $alternance          = isset($_POST["alternanceBUT3"]) ? 1 : 0;  

        // ------------------------
        // 1) Update evalstage
        // ------------------------
        $dataEval = [
            "presenceMaitreStageApp" => $presenceMaitreStage,
            "confidentiel"           => $confidentiel,
            "date_h"                 => $date_h,
            "IdSalle"                => htmlspecialchars($_POST["IdSalle"]),
            "IdEnseignantTuteur"     => $IdEnseignantTuteur,
            "IdSecondEnseignant"     => $IdSecondEnseignant,
            "IdEvalStage"            => $_POST['IdEval']
        ];

        $stmt1 = $this->m_pdo->prepare("
            UPDATE evalstage 
            SET presenceMaitreStageApp = :presenceMaitreStageApp,
                confidentiel = :confidentiel,
                date_h = :date_h,
                IdEnseignantTuteur = :IdEnseignantTuteur,
                IdSecondEnseignant = :IdSecondEnseignant,
                IdSalle = :IdSalle
            WHERE IdEvalStage = :IdEvalStage
        ");
        $stmt1->execute($dataEval);

        // ------------------------
        // 2) Update anneestage
        // ------------------------
        $dataAnnee = [
            "Alternance"     => $alternance,
            "NomMaitreStage" => $nomMaitreStage,
            "Sujet"          => $sujet,
            "AnneeDebut"     => $anneeDebut,
            "IdEtudiant"     => $IdEtudiant
        ];

        $stmt2 = $this->m_pdo->prepare("
            UPDATE anneestage 
            SET alternanceBUT3 = :Alternance,
                nomMaitreStageApp = :NomMaitreStage,
                sujet = :Sujet
            WHERE anneeDebut = :AnneeDebut 
              AND IdEtudiant = :IdEtudiant
        ");
        $stmt2->execute($dataAnnee);

        // ------------------------
        // 3) Update entreprises
        // ------------------------
        $dataEntreprise = [
            "NomEntreprise" => $nomEntreprise,
            "VilleE"        => $villeE,
            "CodePostal"    => $codePostal,
            "IdEntreprise"  => $IdEntreprise
        ];

        $stmt3 = $this->m_pdo->prepare("
            UPDATE entreprises 
            SET nom = :NomEntreprise,
                villeE = :VilleE,
                codePostal = :CodePostal
            WHERE IdEntreprise = :IdEntreprise
        ");
        $stmt3->execute($dataEntreprise);
    }
}

//modifier des soutenances d'anglais
        public function modifyEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalAnglais']) && !empty($_POST['date']) && !empty($_POST['heure']) && !empty($_POST["IdSalle"]) && !empty($_POST["Enseignant"]))
            {
                echo "\nVisca Barça";
                $IdEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['Enseignant']));
                $IdEtudiant = $_POST['IdEtudiant'];

                // format date + heure
                echo $_POST['date'] . ' ' . $_POST["heure"]."<br>";
                $dateStr = $_POST["date"] . ' ' . $_POST["heure"];


                $dateStr = str_replace('T', ' ', $dateStr);

                // Essaie plusieurs formats
                $formats = ['Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d\TH:i:s', 'Y-m-d\TH:i'];

                foreach ($formats as $fmt) {
                    $dateObj = DateTime::createFromFormat($fmt, $dateStr);
                    if ($dateObj !== false) 
                    {
                        echo $fmt;
                        break;
                    }
                }

                if (!$dateObj) {
                    throw new Exception("Erreur de format de date/heure : $dateStr");
                }

                $date_h = $dateObj->format('Y-m-d H:i:s');


                $data = [   'dateS'         =>  $date_h, 
                            'IdSalle'       =>  htmlspecialchars($_POST["IdSalle"]),
                            'IdEnseignant'  =>  $IdEnseignant,
                            'IdEtudiant'    =>  $IdEtudiant,
                            'IdEvalAnglais' =>  htmlspecialchars($_POST['IdEvalAnglais'])];

                //préparation requête
                $stmt = $this->m_pdo->prepare("UPDATE evalanglais SET dateS = :dateS, IdSalle = :IdSalle,  IdEnseignant = :IdEnseignant, IdEtudiant = :IdEtudiant WHERE IdEvalAnglais = :IdEvalAnglais");
                //exécution de la requête
                $stmt->execute($data);
            }
            echo "\nAllez les verts";
        }

        public function GetStudentWithoutStage()
        {
           $stmt = $this->m_pdo->query("SELECT etudiantsbut2ou3.nom, etudiantsbut2ou3.prenom, etudiantsbut2ou3.IdEtudiant
                                        FROM etudiantsbut2ou3 
                                        WHERE NOT EXISTS (
                                                            SELECT 1
                                                            FROM evalstage 
                                                            WHERE evalstage.IdEtudiant = etudiantsbut2ou3.IdEtudiant
                                                            AND evalstage.anneeDebut = EXTRACT(YEAR FROM CURRENT_DATE)
                                                         );"
                                      );
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function GetStudentWithoutEnglish()
        {
            //IsBut3
           $stmt = $this->m_pdo->query("SELECT etudiantsbut2ou3.nom, etudiantsbut2ou3.prenom, etudiantsbut2ou3.IdEtudiant
                                        FROM etudiantsbut2ou3 
                                        WHERE (SELECT COUNT(*) FROM evalanglais 
                                                            WHERE evalanglais.IdEtudiant = etudiantsbut2ou3.IdEtudiant
                                                            AND evalanglais.anneeDebut = YEAR(curdate())) <= 0 and IsBut3(etudiantsbut2ou3.IdEtudiant) = 1 ");
                                      
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function GetAllSoutenanceStage($date)
{
    $stmt = $this->m_pdo->query("SELECT  evalstage.IdSalle as NomSalle,
                                concat(etudiantsbut2ou3.nom,' ',etudiantsbut2ou3.prenom) as Etudiant,
                                concat(enseignant_tuteur.nom,' ',enseignant_tuteur.prenom) as EnseignantTuteur,
                                concat(enseignant_second.nom,' ',enseignant_second.prenom) as EnseignantSecond,
                               TIME(evalstage.date_h) as HeureDebut, entreprises.nom as NomEntreprise
        FROM evalstage
        INNER JOIN etudiantsbut2ou3 ON etudiantsbut2ou3.IdEtudiant = evalstage.IdEtudiant
        INNER JOIN enseignants enseignant_tuteur ON enseignant_tuteur.IdEnseignant = evalstage.IdEnseignantTuteur
        INNER JOIN enseignants enseignant_second ON enseignant_second.IdEnseignant = evalstage.IdSecondEnseignant
        INNER JOIN anneestage ON anneestage.IdEtudiant = etudiantsbut2ou3.IdEtudiant 
        INNER JOIN entreprises ON anneestage.IdEntreprise = entreprises.IdEntreprise
        
    ");
    $stmt->execute();

    $result = [];  // tableau final
    $salles = []; // tableau des salles

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $heure = $row['HeureDebut'];
        $salle = $row['NomSalle'];
        if(!in_array($salle,$salles))
        {
            $salles[]=$salle;
        }
        if (!isset($result[$heure])) 
        {
            $result[$heure] = [];
        }

        $result[$heure][$salle] = [
            'etudiant'        => $row['Etudiant'],
            'enseignantTuteur'=> $row['EnseignantTuteur'],
            'enseignantSecond'=> $row['EnseignantSecond'],
            'entreprise'      => $row['NomEntreprise'],
        ];
    }

    return ['soutenances' => $result, 'salles' => $salles];
}

    public function GetAllStudentWithStage($search)
    {
        $stmt = $this->m_pdo->query("SELECT * FROM etudiantsbut2ou3
                                     inner join evalstage on evalstage.IdEtudiant = etudiantsbut2ou3.IdEtudiant
                                     Where nom LIKE '%$search%' and evalstage.anneeDebut = EXTRACT(YEAR FROM CURRENT_DATE)
                                     ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function GetAllStudentWithEnglish($search)
    {
        $stmt = $this->m_pdo->query("SELECT * FROM etudiantsbut2ou3
                                     inner join evalanglais  on evalanglais.IdEtudiant = etudiantsbut2ou3.IdEtudiant 
                                     Where nom LIKE '%$search%' and evalanglais.anneeDebut = EXTRACT(YEAR FROM CURRENT_DATE)
                                     ORDER BY nom ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function GetAllProfesseurs()
    {
        $stmt = $this->m_pdo->query("SELECT enseignants.nom as Nom, enseignants.prenom as Prenom, enseignants.IdEnseignant as ID FROM enseignants");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function GetAllSalles()
    {
        $stmt = $this->m_pdo->query("SELECT salles.IdSalle  as id FROM salles");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function GetAllSoutenanceAnglais($date)
{
    $stmt = $this->m_pdo->query("SELECT  Time(evalanglais.dateS) as HeureDebut,concat(etudiantsbut2ou3.nom,' ',etudiantsbut2ou3.prenom) as Etudiant,concat(enseignants.nom,' ',enseignants.prenom) as Enseignant, evalanglais.IdSalle as NomSalle
                                from evalanglais
                                inner join enseignants on enseignants.IdEnseignant = evalanglais.IdEnseignant
                                inner JOIN etudiantsbut2ou3 on etudiantsbut2ou3.IdEtudiant = evalanglais.IdEtudiant
    ");
    $stmt->execute();

    $result = [];  // tableau final
    $salles = []; // tableau des salles

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) 
        {
        $heure = $row['HeureDebut'];
        $salle = $row['NomSalle'];
        if(!in_array($salle,$salles))
        {
            $salles[]=$salle;
        }
        if (!isset($result[$heure])) 
        {
            $result[$heure] = [];
        }

        $result[$heure][$salle] = [
            'etudiant'        => $row['Etudiant'],
            'enseignantTuteur'=> $row['Enseignant']
        ];
        }
        return ['soutenances' => $result, 'salles' => $salles];
    }

    function GetSoutenance($idEtu)
    {
        
        $stmt = $this->m_pdo->prepare("SELECT evalstage.IdEvalStage as IdStage,DATE(evalstage.date_h) as date,Time(evalstage.date_h) as heure, evalstage.IdSalle as IdSalle,
	                                          evalstage.presenceMaitreStageApp as PresenceMaitre,evalstage.confidentiel as Confidentiel, 
                                              anneestage.sujet as Sujet,anneestage.nomMaitreStageApp as MaitreStage, 
                                              entreprises.nom as EntrepriseNom,entreprises.villeE as EntrepriseVille,entreprises.codePostal as EntrepriseCode,
                                              second.IdEnseignant as EnseignantSecond,
                                              tuteur.IdEnseignant as EnseignantTuteur,
                                              anneestage.alternanceBUT3 as Alternance,
                                              entreprises.IdEntreprise as IdEntreprise,
                                              anneestage.but3sinon2 as but3
                                     from evalstage
                                     inner join etudiantsbut2ou3 on etudiantsbut2ou3.IdEtudiant = evalstage.IdEtudiant
                                     inner join anneestage on anneestage.IdEtudiant = evalstage.IdEtudiant
                                     inner join entreprises on entreprises.IdEntreprise = anneestage.IdEntreprise
                                     inner join enseignants tuteur on tuteur.IdEnseignant = evalstage.IdEnseignantTuteur
                                     inner join enseignants second on second.IdEnseignant = evalstage.IdSecondEnseignant
                                     Where evalstage.IdEtudiant = ?
                                     order by evalstage.anneeDebut DESC
                                     limit 1;
                                    ");
        $stmt->execute([$idEtu]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function GetSoutenanceAnglais($idEtu)
    {
        $stmt = $this->m_pdo->prepare("SELECT evalanglais.IdEvalAnglais as IdAnglais,DATE(evalanglais.dateS) AS date,TIME(evalanglais.dateS) AS heure, evalanglais.IdSalle as IdSalle,
                                              enseignants.IdEnseignant as Enseignant
                                     from evalanglais
                                     inner join etudiantsbut2ou3 on etudiantsbut2ou3.IdEtudiant = evalanglais.IdEtudiant
                                     inner join enseignants on enseignants.IdEnseignant = evalanglais.IdEnseignant
                                     Where evalanglais.IdEtudiant = ?
                                     order by evalanglais.anneeDebut DESC
                                     limit 1;
                                    ");
        $stmt->execute([$idEtu]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

