<?php

function getPDO() {


        $json = file_get_contents(__DIR__ . "/../config.json",true);
        $jsonData = json_decode($json,true);
        $pwd = $jsonData["pwd"] ?? "r";
        $host = $jsonData["host"] ?? "host";

        $PDO = new PDO("mysql:host=$host;dbname=railway;charset=utf8", 'root', $pwd,[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            return $PDO;

}

?>