<?php

    enum errorCode
    {
        case WrongMDP;
        case WrongID;

        case UnkonwError;
        case NoError;
        
    }

    function stringToErrorCode(string $code)
    {
        return match ($code)
        {
            "0" => errorCode::NoError,
            
            "1" => errorCode::WrongID,
            
            "2" => errorCode::WrongMDP,

            default => errorCode::UnkonwError
        };
    }