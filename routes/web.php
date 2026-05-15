<?php

require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {

    case '/vite-gourmand/public/':

        $controller = new HomeController();
        $controller->index();
        break;

    case '/vite-gourmand/public/dashboard':

        $controller = new HomeController();
        $controller->dashboard();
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

    default:

        echo "404 - Page introuvable";
        break;
}