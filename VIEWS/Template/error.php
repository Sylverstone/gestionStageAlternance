<?php
    function error(string $message, string $id = "error")
    {
        echo "<p id=\"$id\">$message</p>";
    }
?>