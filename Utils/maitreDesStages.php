<?php

    require_once __DIR__ . "/../SCRIPTS/PHP/start_session.php";
    require_once __DIR__ . "/Status.php";

    function isInternshipMaster()
    {
        start_session();
        if(!isset($_SESSION["role"]))
            return false;
        return $_SESSION["role"] == Status::MaitreDesStage->value;
    }