<?php

class DB 
{
    private static PDO $pdo;

    //construction interdit
    private function __construct(){
        
    }

    //on a le pdo seulement ici, donc si le pdo existe déjà il est juste retourné. En plus un attribut persistent est mit sur la fonction new PDO
    public static function connect()
    {
        if(!empty(self::$pdo))
            return self::$pdo;

        $pdo = getPDO();
        self::$pdo = $pdo;
        return $pdo; 
    }
}

function getPDO() {
        $json = file_get_contents(__DIR__ . "/../config.json",true);
        $jsonData = json_decode($json,true);
        $pwd = $jsonData["pwd"] ?? "r";
        $host = $jsonData["host"] ?? "host";

        $pdo = new PDO("mysql:host=localhost;dbname=railway;charset=utf8mb4", "root", "",
        [
                    PDO::ATTR_PERSISTENT => true,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ],
        );

        return $pdo;


}