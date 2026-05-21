<?php

require_once __DIR__ . '/../models/Avis.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AvisController
{
    private function verifierAccesEmployeOuAdmin()
    {
        AuthMiddleware::verifier();

        if (
            $_SESSION['utilisateur']['role'] !== 'admin'
            &&
            $_SESSION['utilisateur']['role'] !== 'employe'
        ) {

            header('Location: /vite-gourmand/public/');
            exit;
        }
    }

    public function afficherCreation()
    {
        AuthMiddleware::verifier();

        require '../app/views/avis/creation.php';
    }

    public function creer()
    {
        AuthMiddleware::verifier();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $avis = new Avis();

            $avis->creer(
                $_SESSION['utilisateur']['prenom'],
                htmlspecialchars($_POST['menu']),
                htmlspecialchars($_POST['note']),
                htmlspecialchars($_POST['commentaire'])
            );

            header('Location: /vite-gourmand/public/avis');
            exit;
        }
    }

    public function index()
    {
        $avis = new Avis();

        $avisClients = $avis->recupererAvis();

        require '../app/views/avis/index.php';
    }

    public function adminAvis()
    {
        $this->verifierAccesEmployeOuAdmin();

        $avis = new Avis();

        $avisClients = $avis->recupererAvis();

        require '../app/views/avis/admin.php';
    }

    public function valider()
    {
        $this->verifierAccesEmployeOuAdmin();

        if (isset($_GET['id'])) {

            $avis = new Avis();

            $avis->validerAvis($_GET['id']);

            header('Location: /vite-gourmand/public/admin/avis');

            exit;
        }
    }
}
?>