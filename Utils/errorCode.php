<?php

    enum errorCode : int
    {
        case WrongMDP = 2;
        case WrongID = 1;



        case DifferrentMdp = 3;
        case UnknowError = 67;
        case NoError = 0;

        case sucess = 7;

        case DifferentEmail = 4;

        case IntegrityViolation = 23000;
        case CannotDeleteTeacher = 5;
        case NoModification = 69;
        case EntrepriseAlreadyExist = 8;

        case mailAlreadyExist = 16;

        case cannotDeleteSoutenance = 22;
        case cannotModifySoutenance = 23;

    }

    function stringToErrorCode(string $code)
    {
        return match ($code)
        {
            "0" => errorCode::NoError,
            
            "1" => errorCode::WrongID,
            
            "2" => errorCode::WrongMDP,

            default => errorCode::UnknowError
        };
    }