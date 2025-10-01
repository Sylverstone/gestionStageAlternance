<?php

//Model de planification des soutenances (ajout, modif, suppr)
    class CModelDefenseScheduling
    {
        private PDO $m_pdo;
        public function __construct(PDO $pdo)
        {
            $this->m_pdo = $pdo;
        }


        public function getTeacherByName(string $nom, string $prenom) {
            //préparation requête
            $stmt = $this->m_pdo->prepare("SELECT IdEnseignant FROM enseignants WHERE nom = (?) AND prenom =(?) LIMIT 1");
            //binding des paramètres de la requête                        
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $prenom);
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
            ##récupération infos soutenance remettre && !empty($_POST['confidentiel'])
            ## à remettre : !empty($_POST['presenceMaitreStageApp'])  &&
            if (!empty($_POST['date']) && !empty($_POST['heure']) 
                && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignantTuteur"]) && !empty($_POST["prenomEnseignantTuteur"])
                && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]) && !empty($_POST["nomMaitreStageApp"])
                && !empty($_POST["nomEntreprise"]) && !empty($_POST["villeE"]) && !empty($_POST["codePostal"])
                && isset($_POST["but3sinon2"]) && isset($_POST["alternanceBUT3"]) && !empty($_POST["sujet"])
                )
            {
                ##verifier que c'est pas null ou alors le faire dans la fonction
                if (!empty($_POST['nomSecondEnseignant']) && !empty($_POST['prenomSecondEnseignant'])) {
                    $IdSecondEnseignant = $this->getTeacherByName(
                                                                htmlspecialchars($_POST['nomSecondEnseignant']),
                                                                htmlspecialchars($_POST['prenomSecondEnseignant']));
}               else {
                        $IdSecondEnseignant = null;
                     }

                $IdEtudiant = $this->getStudentByName(htmlspecialchars($_POST['nomEtudiant']), htmlspecialchars($_POST['prenomEtudiant']));
                $IdEnseignantTuteur = $this->getTeacherByName(htmlspecialchars($_POST['nomEnseignantTuteur']), htmlspecialchars($_POST['prenomEnseignantTuteur']));
                
                ##problème sur la gestion de la date (ne s'affiche pas correctement dans la base)
                $date_h = strtotime(htmlspecialchars($_POST["date"]) . ' ' . htmlspecialchars($_POST["heure"]));
                $anneeDebut = date("Y", $date_h);
                
                ##presence maitre de stage : htmlspecialchars($_POST["presenceMaitreStageApp"])
                ## confidentiel :  htmlspecialchars($_POST["confidentiel"])
                ##remettre les differents données 
                $data = ["presenceMaitreStageApp" => 1, "confidentiel" => 1,
                        "date_h" => $date_h, 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        "IdEnseignantTuteur" => $IdEnseignantTuteur, 
                        "IdSecondEnseignant" => $IdSecondEnseignant, 
                        'IdEtudiant' => $IdEtudiant, 
                        'anneeDebut' => 2025,
                        "IdModeleEval" => 1, "Statut" => "SAISIE"
                        ];
           
                //préparation requête
                ##il faut que je mette l'id entreprise dans anneestage 
                ##remettre les autres ajout dans les autres tables
                $stmt = $this->m_pdo->prepare("INSERT INTO evalstage (presenceMaitreStageApp, confidentiel, date_h, IdSalle, IdEnseignantTuteur, IdSecondEnseignant, IdEtudiant, anneeDebut, Statut, IdModeleEval )
                                                VALUES (:presenceMaitreStageApp, :confidentiel, :date_h, :IdSalle, :IdEnseignantTuteur, :IdSecondEnseignant, :IdEtudiant, :anneeDebut, :Statut , :IdModeleEval);"
                                            );
                //exécution de la requête
                $stmt->execute($data);
            }
        }


//ajouter une soutenance ANGLAIS
        public function addEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['date']) && !empty($_POST['heure']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignant"]) && !empty($_POST["prenomEnseignant"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $IdEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['nomEnseignant']), htmlspecialchars($_POST['prenomEnseignant']));
                $IdEtudiant = $this->getStudentByName(htmlspecialchars($_POST['nomEtudiant']), htmlspecialchars($_POST['prenomEtudiant']));
                $dateS = strtotime(htmlspecialchars($_POST["date"]) . ' ' . htmlspecialchars($_POST["heure"]));
                $date = date_parse(htmlspecialchars($_POST['dateS']));
                $anneeDebut = $date['year'];

                $data = ['dateS'=>$dateS, 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'IdEnseignant'=>$IdEnseignant, 'IdEtudiant'=>$IdEtudiant, 'anneeDebut'=>$anneeDebut];
           
            
                //préparation requête
                $stmt = $this->m_pdo->prepare("INSERT INTO evalanglais ('dateS', 'IdSalle', 'IdEnseignant', 'IdEtudiant', 'anneeDebut', 'Statut' ) VALUES ( :dateS, :IdSalle, :IdEnseignant, :IdEtudiant, :anneeDebut, 'SAISIE');");
                //exécution de la requête
                $stmt->execute($data);
            }
        }

//suppression d'une soutenance de stage
        public function removeStageDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalStage']))
            {
                $data = htmlspecialchars($_POST["IdEvalStage"]);
                //préparation requête
                $stmt = $this->m_pdo->prepare("DELETE FROM evalstage WHERE 'evalstage'.'IdEvalStage' = ?");
                //exécution de la requête
                $stmt->execute([$data]);
            }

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
            //récupération infos soutenance
            if (!empty($_POST['IdEvalStage']) && !empty($_POST['presenceMaitreStageApp']) && !empty($_POST['confidentiel']) && !empty($_POST['date_h']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignantTuteur"]) && !empty($_POST["prenomEnseignantTuteur"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                if (htmlspecialchars($_POST['nomSecondEnseignant'])!=NULL && htmlspecialchars($_POST['prenomSecondEnseignant'])!=NULL)
                    $IdSecondEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['nomSecondEnseignant']), htmlspecialchars($_POST['prenomSecondEnseignant']));
                else
                    $IdSecondEnseignant = NULL;
                $IdEtudiant = $this->getStudentByName(htmlspecialchars($_POST['nomEtudiant']), htmlspecialchars($_POST['prenomEtudiant']));
                $IdEnseignantTuteur = $this->getTeacherByName(htmlspecialchars($_POST['nomEnseignantTuteur']), htmlspecialchars($_POST['prenomEnseignantTuteur']));

                $data = ["presenceMaitreStageApp" => htmlspecialchars($_POST["presenceMaitreStageApp"]), "confidentiel" => htmlspecialchars($_POST["confidentiel"]),
                        "date_h" => htmlspecialchars($_POST["date_h"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        "IdEnseignantTuteur" => $IdEnseignantTuteur, "IdSecondEnseignant" => $IdSecondEnseignant, 'IdEtudiant' => $IdEtudiant, 'IdEvalStage'=>htmlspecialchars($_POST["IdEvalStage"])];
           
                //préparation requête
                $stmt = $this->m_pdo->prepare("UPDATE evalstage SET 'presenceMaitreStageApp'=:presenceMaitreStageApp, 'confidentiel'=:confidentiel, 'date_h'=:date_h, 'IdSalle'=:IdSalle, 'IdEnseignantTuteur'=:IdEnseignantTuteur, 'IdSecondEnseignant'= :IdSecondEnseignant, 'IdEtudiant'= :IdEtudiant WHERE 'IdEvalStage' = :IdEvalStage");
                //exécution de la requête
                $stmt->execute($data);

            }
        
        }

//modifier des soutenances d'anglais
        public function modifyEnglishDefense() {
            //récupération infos soutenance
            if (!empty($_POST['IdEvalAnglais']) && !empty($_POST['dateS']) && !empty($_POST["IdSalle"]) && !empty($_POST["nomEnseignant"]) && !empty($_POST["prenomEnseignant"]) && !empty($_POST["nomEtudiant"]) && !empty($_POST["prenomEtudiant"]))
            {
                $IdEnseignant = $this->getTeacherByName(htmlspecialchars($_POST['nomEnseignant']), htmlspecialchars($_POST['prenomEnseignant']));
                $IdEtudiant = $this->getStudentByName(htmlspecialchars($_POST['nomEtudiant']), htmlspecialchars($_POST['prenomEtudiant']));

                $data = ['dateS'=>htmlspecialchars($_POST["dateS"]), 'IdSalle'=>htmlspecialchars($_POST["IdSalle"]),
                        'IdEnseignant'=>$IdEnseignant, 'IdEtudiant'=>$IdEtudiant, 'IdEvalAnglais'=>htmlspecialchars($_POST['IdEvalAnglais'])];
            
                $IdEnseignant = $this->getTeacherByName($data['nomEnseignant'], $data['prenomEnseignant']);
                $IdEtudiant = $this->getStudentByName($data['nomEtudiant'], $data['prenomEtudiant']);
                //préparation requête
                $stmt = $this->m_pdo->prepare("UPDATE evalanglais SET 'dateS' = :dateS, 'IdSalle' = :IdSalle,  'IdEnseignant' = :IdEnseignant, 'IdEtudiant' = :IdEtudiant WHERE 'IdEvalAnglais' = :IdEvalAnglais");
                //exécution de la requête
                $stmt->execute($data);
            }
        }
    }

