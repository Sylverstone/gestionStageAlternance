<?php
    function start_session()
    {
        if(session_status() != PHP_SESSION_ACTIVE)
            session_start();
    }
?>