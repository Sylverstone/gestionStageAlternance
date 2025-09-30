<?php

    session_start();
    $newGrille = [];
    
    $i = 1;
    $section = $_POST["SectionName$i"] ?? 27000;
    while($section != 27000)
    {
        $newGrille[$section] = [];
        $i++;
        $section = $_POST["SectionName$i"] ?? 27000;
    }

    $m_templateNewCritere = ["titre" => "Titre de section", "description" => "Une description",
        "descCourte" => "Critère de section", "descLongue" => "Description du critère de section","noteMaxCritere" => 1,"IdCritere" => -1];

    for($id = 0; $id < count($newGrille); $id++)
    {
        $i = 1;
        $nId = $id + 1;
        $CritereEval = $_POST["{$nId}CritereEval$i"] ?? 27000;
        while($CritereEval != 27000)
        {
            $data = explode("§",$CritereEval);
            $copyTemp = array_slice($m_templateNewCritere,0);
            $copyTemp["titre"]  = $data[4];
            $copyTemp["descCourte"] = $data[0];
            $copyTemp["descLongue"] = $data[1];
            $copyTemp["noteMaxCritere"] = $data[2];
            $copyTemp["IdCritere"] = $data[3];
            array_push($newGrille[$data[4]],$copyTemp);
            $i++;
            $CritereEval = $_POST["{$nId}CritereEval$i"] ?? 27000;
        }
    }

    
    $_SESSION["GrilleData"] = $newGrille;


