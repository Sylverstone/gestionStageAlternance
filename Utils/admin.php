<?php

    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/Status.php";

    function canAccessAdmin()
    {
        start_session();
        if(isset($_SESSION["role"]))
            return $_SESSION["role"] ==  Status::Secretariat->value || $_SESSION["role"] == Status::MaitreDesStage->value;
        return false;
    }