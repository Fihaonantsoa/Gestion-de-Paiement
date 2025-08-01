<?php

require_once '../controller/clientController.php';
require_once '../controller/compteurController.php';
require_once '../controller/releveController.php';
require_once '../controller/paiementController.php';

$page = isset($_GET['p']) ? $_GET['p'] : 'client';
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

if($page == "client") {
    $clientController = new ClientController();

    if (method_exists($clientController, $action)) {
        $clientController->$action();
    } else {
        echo "Erreur 404 : action non trouvée.";
    }
} elseif ($page == "compteur") {
    $compteurController = new compteurController();

    if (method_exists($compteurController, $action)) {
        $compteurController->$action();
    } else {
        echo "Erreur 404 : action non trouvée.";
    }
} elseif ($page == "facture") {
    $factureController = new factureController();

    if (method_exists($factureController, $action)) {
        $factureController->$action();
    } else {
        echo "Erreur 404 : action non trouvée.";
    }
} elseif($page == "paiement") {
    $paiementController = new paiementController();
    if (method_exists($paiementController, $action)) {
        $paiementController->$action();
    } else {
        echo "Erreur 404 : action non trouvée.";
    }
}

?>