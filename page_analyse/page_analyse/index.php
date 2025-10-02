<?php
require_once 'config/dataBase_test.php';
require_once 'controller/AnalyseController.php';

$controller = new CAnalyseController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $controller->index();
        break;
    default:
        echo "Action inconnue.";
}
?>