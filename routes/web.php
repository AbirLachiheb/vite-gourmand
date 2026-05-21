<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/MotDePasseController.php';
require_once '../app/controllers/ContactController.php';
require_once '../app/controllers/MenuController.php';
require_once '../app/controllers/CommandeController.php';
require_once '../app/controllers/AvisController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {

    case '/vite-gourmand/public':
    case '/vite-gourmand/public/':

        $controller = new HomeController();
        $controller->index();
        break;

    case '/vite-gourmand/public/dashboard':

        $controller = new HomeController();
        $controller->dashboard();
        break;

    case '/vite-gourmand/public/contact':

        $controller = new ContactController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->envoyer();

        } else {

            $controller->index();
        }

        break;

    case '/vite-gourmand/public/mot-de-passe-oublie':

        $controller = new MotDePasseController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->envoyer();

        } else {

            $controller->index();
        }

        break;

    case '/vite-gourmand/public/inscription':

        $controller = new AuthController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->inscription();

        } else {

            $controller->afficherInscription();
        }

        break;

    case '/vite-gourmand/public/connexion':

        $controller = new AuthController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->connexion();

        } else {

            $controller->afficherConnexion();
        }

        break;

    case '/vite-gourmand/public/deconnexion':

        $controller = new AuthController();
        $controller->deconnexion();
        break;

    case '/vite-gourmand/public/menus':

        $controller = new MenuController();
        $controller->index();
        break;

    case '/vite-gourmand/public/menus/creation':

        $controller = new MenuController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->creer();

        } else {

            $controller->afficherCreation();
        }

        break;

    case '/vite-gourmand/public/menus/modification':

        $controller = new MenuController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->modifier();

        } else {

            $controller->afficherModification();
        }

        break;

    case '/vite-gourmand/public/menus/suppression':

        $controller = new MenuController();
        $controller->supprimer();
        break;

    case '/vite-gourmand/public/commandes/creation':

        $controller = new CommandeController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->creer();

        } else {

            $controller->afficherCreation();
        }

        break;

    case '/vite-gourmand/public/mes-commandes':

        $controller = new CommandeController();
        $controller->mesCommandes();
        break;

    case '/vite-gourmand/public/admin-commandes':

        $controller = new CommandeController();
        $controller->adminCommandes();
        break;

    case '/vite-gourmand/public/modifier-statut':

        $controller = new CommandeController();
        $controller->modifierStatut();
        break;

    case '/vite-gourmand/public/avis':

        $controller = new AvisController();
        $controller->index();
        break;

    case '/vite-gourmand/public/admin/avis':

        $controller = new AvisController();
        $controller->adminAvis();
        break;

    case '/vite-gourmand/public/avis/creation':

        $controller = new AvisController();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $controller->creer();

        } else {

            $controller->afficherCreation();
        }

        break;

    case '/vite-gourmand/public/avis/valider':

        $controller = new AvisController();
        $controller->valider();
        break;

    default:

        echo "404 - Page introuvable";
        break;
}
?>