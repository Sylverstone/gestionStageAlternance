<?php

class DB 
{
    private static PDO $pdo;

    //construction interdit
    private function __construct(){}

    //on a le pdo seulement ici, donc si le pdo existe déjà il est juste retourné. En plus un attribut persistent est mit sur la fonction new PDO
    public static function connect()
    {
        if(!empty(self::$pdo))
            return self::$pdo;

        try
        {
            $pdo = getPDO();
            self::$pdo = $pdo;
            return $pdo;
        }
        catch(PDOException $e)
        {
            echo $e;
        }
    }
}
function getPDO() {


        $json = file_get_contents(__DIR__ . "/../config.json",true);
        $jsonData = json_decode($json,true);
        $pwd = $jsonData["pwd"] ?? "r";
        $host = $jsonData["host"] ?? "host";

        error_log($host ." ". $pwd ."");
        error_log("mysql:host=$host;dbname=railway;port=3306;charset=utf8");

        $PDO = new PDO("mysql:host=$host;dbname=railway;port=39831;charset=utf8",  'root', $pwd,[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        
        return $PDO;

}

?>