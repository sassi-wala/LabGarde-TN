<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inclusion des classes de base AVANT tout modèle
require_once 'config/database.php';
require_once 'core/Model.php';      // <-- indispensable avant tout modèle
require_once 'core/Controller.php';
require_once 'core/Router.php';

// Autoload simple
spl_autoload_register(function ($class) {
    $map = [
        'UserModel' => 'models/UserModel.php',
        'GardeModel' => 'models/GardeModel.php',
        'CongeModel' => 'models/CongeModel.php',
        'NotificationModel' => 'models/NotificationModel.php',
        'RemplacementModel' => 'models/RemplacementModel.php',
        'AuthController' => 'controllers/AuthController.php',
        'PlanningController' => 'controllers/PlanningController.php',
        'CongeController' => 'controllers/CongeController.php',
        'NotificationController' => 'controllers/NotificationController.php',
        'ChefController' => 'controllers/ChefController.php',
        'ProfilController' => 'controllers/ProfilController.php',
        'RemplacementController' => 'controllers/RemplacementController.php',
    ];
    if (isset($map[$class])) {
        require_once $map[$class];
    }
});

// Mise à jour automatique des gardes expirées (après autoload)
$gardeModel = new GardeModel();
$gardeModel->updateStatutAutomatique();

$router = new Router();
$router->dispatch($_GET['url'] ?? '');

?>