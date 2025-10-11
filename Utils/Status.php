<?php

    enum ETypePresentation : int
    {
        case Portfolio = 1;
        case English = 2;
        case Internship = 3; //Stage et alternance

        case DefenseInternship = 4;
        case RapportInternship = 5;

        case EvaluationStage = 6;
    }

    function ETypePresentationToStr(ETypePresentation $eType)
    {
        return match($eType)
        {
            ETypePresentation::DefenseInternship => "SOUTENANCE",
            ETypePresentation::RapportInternship => "RAPPORT",
            ETypePresentation::English => "ANGLAIS",
            ETypePresentation::EvaluationStage => "STAGE",
            ETypePresentation::Portfolio => "PORTFOLIO",
            ETypePresentation::Internship => "STAGE",
            default => null
        };
    }
    
    enum ENoteStatus : string
    {
        case Saisie = 'SAISIE';
        case Bloquee = 'BLOQUEE';
        case Remontee = 'REMONTEE';
        case Diffusee = 'DIFFUSEE';
        case Validee = 'VALIDEE';
    }

    enum EPresentationFormStatus : int
    {
        case ReadOnly = 0;
        case Write = 1;
    }

    enum ETeacherStatus
    {
        case Tuteur;
        case SecondEnseignant;
        case Anglais;

        // Statuts à développer pour un prof d'anglais ? Anglais et tuteur sur les autres ou anglais et second sur les autres types de soutenances...
    }
    
    enum Status : string
    {
        case Inconnu = "Inconnu";
        case Enseignant = "Enseignant";
        case MaitreDesStage = "Maitre des stages";
        case Secretariat = "Secretariat";
    }

    function intToStatus(int $code)
    {
        return match($code)
        {
            1 => Status::MaitreDesStage,
            2 => Status::Enseignant,
            3 => Status::Secretariat,
            4 => Status::Inconnu,
            default => Status::Inconnu
        };
    }
?>