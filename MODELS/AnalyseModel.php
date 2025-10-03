
<?php
class CModelAnalyse {
    private $pdoo;
    public function __construct(PDO $pdo) {
        $this->pdoo = $pdo;
    }

    public function getProfBUT2() {
        $sql = <<<SQL
            SELECT 
                CONCAT(e.prenom, ' ', e.nom) AS Professeur,
                AVG(ep.note) AS MoyennePortfolio,
                AVG(es.note) AS MoyenneStage,
                AVG(er.note) AS MoyenneRapport
            FROM evalstage es   
            JOIN anneestage ast 
                ON ast.IdEtudiant = es.IdEtudiant AND ast.anneeDebut = es.anneeDebut
            JOIN enseignants e 
                ON es.IdEnseignantTuteur = e.IdEnseignant
            LEFT JOIN evalportfolio ep 
                ON ep.IdEtudiant = es.IdEtudiant AND ep.anneeDebut = es.anneeDebut
            LEFT JOIN evalrapport er
                ON er.IdEtudiant = es.IdEtudiant AND er.anneeDebut = es.anneeDebut
                WHERE ast.but3sinon2 = 0
            GROUP BY e.IdEnseignant, e.nom, e.prenom
            ORDER BY e.nom, e.prenom;
        SQL;

        $stmt = $this->pdoo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

       public function getProfBUT3() {
        $sql = <<<SQL
            SELECT 
                e.IdEnseignant,
                CONCAT(e.prenom, ' ', e.nom) AS Professeur,
                AVG(ep.note) AS MoyennePortfolio,
                AVG(es.note) AS MoyenneStage,
                AVG(er.note) AS MoyenneRapport,
                AVG(ea.note) AS MoyenneAnglais
            FROM evalstage es
            JOIN anneestage ast 
                ON ast.IdEtudiant = es.IdEtudiant AND ast.anneeDebut = es.anneeDebut
            JOIN enseignants e 
                ON es.IdEnseignantTuteur = e.IdEnseignant
            LEFT JOIN evalportfolio ep 
                ON ep.IdEtudiant = es.IdEtudiant AND ep.anneeDebut = es.anneeDebut
            LEFT JOIN evalrapport er 
                ON er.IdEtudiant = es.IdEtudiant AND er.anneeDebut = es.anneeDebut
            LEFT JOIN evalanglais ea
                ON ea.IdEtudiant = es.IdEtudiant AND ea.anneeDebut = es.anneeDebut
                WHERE ast.but3sinon2 = 1
            GROUP BY e.IdEnseignant, e.nom, e.prenom
            ORDER BY e.nom, e.prenom;
        SQL;

        $stmt = $this->pdoo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPromBUT2() {
        $sql = <<<SQL
            SELECT
                es.anneeDebut AS Annee,
                AVG(ep.note) AS MoyennePortfolio,
                AVG(es.note) AS MoyenneStage,
                AVG(er.note) AS MoyenneRapport,
                AVG(
                    (COALESCE(ep.note,0) + COALESCE(es.note,0) + COALESCE(er.note,0)) / 
                    3
                ) AS MoyenneGenerale
                FROM evalstage es
                JOIN anneestage ast 
                    ON ast.IdEtudiant = es.IdEtudiant AND ast.anneeDebut = es.anneeDebut
                LEFT JOIN evalportfolio ep 
                    ON ep.IdEtudiant = es.IdEtudiant AND ep.anneeDebut = es.anneeDebut
                LEFT JOIN evalrapport er
                    ON er.IdEtudiant = es.IdEtudiant AND er.anneeDebut = es.anneeDebut
                    WHERE ast.but3sinon2 = 0
                GROUP BY es.anneeDebut
                ORDER BY es.anneeDebut;       
            SQL;
        $stmt = $this->pdoo->query($sql);
        

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPromBUT3() {
        $sql = <<<SQL
            SELECT 
                es.anneeDebut AS Annee,
                AVG(ep.note) AS MoyennePortfolio,
                AVG(es.note) AS MoyenneStage,
                AVG(er.note) AS MoyenneRapport,
                AVG(ea.note) AS MoyenneAnglais,
                AVG(
                    (COALESCE(ep.note,0) + COALESCE(es.note,0) + COALESCE(er.note,0) + COALESCE(ea.note,0)) / 
                    4
                ) AS MoyenneGenerale
            FROM evalstage es
            JOIN anneestage ast 
                ON ast.IdEtudiant = es.IdEtudiant AND ast.anneeDebut = es.anneeDebut
            LEFT JOIN evalportfolio ep 
                ON ep.IdEtudiant = es.IdEtudiant AND ep.anneeDebut = es.anneeDebut
            LEFT JOIN evalrapport er
                ON er.IdEtudiant = es.IdEtudiant AND er.anneeDebut = es.anneeDebut
            LEFT JOIN evalanglais ea
                ON ea.IdEtudiant = es.IdEtudiant AND ea.anneeDebut = es.anneeDebut
                WHERE ast.but3sinon2 = 1
            GROUP BY es.anneeDebut
            ORDER BY es.anneeDebut;
        SQL;
        $stmt = $this->pdoo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDepBUT2() {
        $sql = <<<SQL
            SELECT 
                LEFT(e.codePostal, 2) AS Departement,
                COUNT(*) AS NombreStages
            FROM anneestage a
            JOIN entreprises e ON e.IdEntreprise = a.IdEntreprise
            WHERE a.but3sinon2 = 0
            GROUP BY LEFT(e.codePostal, 2)
            ORDER BY Departement;
        SQL;
        $stmt = $this->pdoo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDepBUT3() {

        $sql = <<<SQL
            SELECT 
                LEFT(e.codePostal, 2) AS Departement,
                COUNT(*) AS NombreStages
            FROM anneestage a
            JOIN entreprises e ON e.IdEntreprise = a.IdEntreprise
            WHERE a.but3sinon2 = 1
            GROUP BY LEFT(e.codePostal, 2)
            ORDER BY Departement;
        SQL;
        $stmt = $this->pdoo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

