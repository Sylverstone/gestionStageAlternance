<?php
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