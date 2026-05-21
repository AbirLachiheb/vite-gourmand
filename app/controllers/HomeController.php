<?php

require_once __DIR__ . '/../middleware/AuthMiddleware.php';

require_once __DIR__ . '/../models/Avis.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Utilisateur.php';

class HomeController
{
    public function index()
    {
        $avisModel = new Avis();

        $avis = $avisModel->recupererAvisValides();

        require '../app/views/home.php';
    }

    public function dashboard()
    {
        AuthMiddleware::verifier();

        if ($_SESSION['utilisateur']['role'] === 'admin') {

            $menuModel = new Menu();
            $commandeModel = new Commande();
            $avisModel = new Avis();
            $utilisateurModel = new Utilisateur();

            $totalMenus = $menuModel->compterMenus();

            $totalCommandes = $commandeModel->compterCommandes();

            $totalAvis = $avisModel->compterAvis();

            $totalUtilisateurs = $utilisateurModel->compterUtilisateurs();

            require '../app/views/admin/dashboard.php';

        } elseif ($_SESSION['utilisateur']['role'] === 'employe') {

            require '../app/views/employe/dashboard.php';

        } else {

            require '../app/views/dashboard.php';
        }
    }
}
?>