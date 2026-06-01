<?php
session_start();
require_once __DIR__ .'/vendor/autoload.php';

use App\AuthentSession;
$session = AuthentSession::getInstance();

function testDebug($entre): never {
    echo json_encode(['message' => $entre]);
    exit;
}

function messageServer($statut, $message, $data = null, $total = null, $session = null): never {
    echo json_encode(['status' => $statut, 'message' => $message, 'data' => $data, 'total'=> $total, 'session', $session]);
    exit;
}

$requestUri = $_SERVER['REQUEST_URI'];

// Supprime les paramètres de requête, si présents
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// Table de routage (URI => fichier PHP à inclure)
$routesGetMethode = [

    // Route for views
    '/' => __DIR__ . '/views/login.html',
    '/login' => __DIR__ . '/views/login.html',
    '/register' => __DIR__ . '/views/register.html',
    '/dashboard' => __DIR__ . '/views/home/dashboard.php',
    '/consultation' => __DIR__ . '/views/consultation/consultation.php',
    '/historique' => __DIR__ . '/views/historique/historique.php',
    '/problems' => __DIR__ . '/views/probleme/probleme.php',
    '/regles' => __DIR__ . '/views/regle/regle.php',
    '/parametres' => __DIR__ . '/views/parametres/parametres.php',
    '/paiements' => __DIR__ . '/views/paiement/paiement.php',
    '/info_abonne' => __DIR__ . '/views/abonne/info_abonne.php',
    
    // Route for Datas
    '/deconnexion' => __DIR__ . '/scripts/deconnexion.php',
    '/get_problemes' => __DIR__ . '/scripts/probleme/get_probleme.php',
    '/get_articles' => __DIR__ . '/scripts/article/get_article.php',
    '/get_precautions' => __DIR__ . '/scripts/precaution/get_precaution.php',
    '/get_regles' => __DIR__ . '/scripts/regle/get_regle.php',
    '/get_paiement' => __DIR__ . '/scripts/paiement/get_paiement.php',

];

$routesPostMethod = [

    '/login' => __DIR__ . '/scripts/users/login.php',
    '/add_probleme' => __DIR__ . '/scripts/probleme/add_probleme.php',
    '/add_article' => __DIR__ . '/scripts/article/add_article.php',
    '/add_precaution' => __DIR__ . '/scripts/precaution/add_precaution.php',
    '/add_regle' => __DIR__ . '/scripts/regle/add_regle.php',

    '/delete'=> __DIR__ . '/scripts/GenFunc/delete.php',
];

$routesPutMethod = [
    '/update_doctor' => __DIR__ . '/scripts/medecin/update_medecin.php',
];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    
    if (array_key_exists($requestPath, $routesGetMethode)) {
        require $routesGetMethode[$requestPath];
    } else {
        http_response_code(404);
        echo "Page not found 404.";
    }   
}elseif ($_SERVER['REQUEST_METHOD'] == 'POST'){

    if (array_key_exists($requestPath, $routesPostMethod)) {
        require $routesPostMethod[$requestPath];
    } else {
        http_response_code(404);
        echo "Scripts not found. Et non trouvé!";
    }
}elseif ($_SERVER['REQUEST_METHOD'] == 'PUT'){

    if (array_key_exists($requestPath, $routesPutMethod)) {
        require $routesPutMethod[$requestPath];
    } else {
        http_response_code(404);
        echo "Scripts not found. Et non trouvé!";
    }
}else{
    echo "Méthode non autorisé";
}
