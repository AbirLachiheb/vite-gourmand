<?php

require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class CommandeController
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

        if (!isset($_GET['menu_id'])) {

            header('Location: /vite-gourmand/public/menus');
            exit;
        }

        $menuModel = new Menu();

        $menu = $menuModel->recupererMenuParId($_GET['menu_id']);

        require '../app/views/commandes/creation.php';
    }

    public function creer()
    {
        AuthMiddleware::verifier();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $menuModel = new Menu();

            $menu = $menuModel->recupererMenuParId($_POST['menu_id']);

            $nombre_personnes = $_POST['nombre_personnes'];

            $prix_total = $menu['prix'] * $nombre_personnes;

            if ($nombre_personnes >= 10) {

                $prix_total = $prix_total - ($prix_total * 0.10);
            }

            $ville_livraison = htmlspecialchars($_POST['ville_livraison']);

            $prix_livraison = 0;

            if (strtolower($ville_livraison) !== 'bordeaux') {

                $prix_livraison = 20;
            }

            $prix_total += $prix_livraison;

            $commande = new Commande();

            $commande->creer(
                $_SESSION['utilisateur']['id'],
                $_POST['menu_id'],
                $nombre_personnes,
                $prix_total
            );

            header('Location: /vite-gourmand/public/mes-commandes');
            exit;
        }
    }

    public function mesCommandes()
    {
        AuthMiddleware::verifier();

        $commande = new Commande();

        $commandes = $commande->recupererCommandesUtilisateur(
            $_SESSION['utilisateur']['id']
        );

        require '../app/views/commandes/index.php';
    }

    public function adminCommandes()
    {
        $this->verifierAccesEmployeOuAdmin();

        $client = $_GET['client'] ?? '';

        $statut = $_GET['statut'] ?? '';

        $commande = new Commande();

       $commandes = $commande->recupererToutesLesCommandes(
    $client,
    $statut
);

        require '../app/views/commandes/admin.php';
    }

    public function modifierStatut()
    {
        $this->verifierAccesEmployeOuAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $commande = new Commande();

            $commande->modifierStatut(
                $_POST['commande_id'],
                $_POST['statut_id']
            );

            header('Location: /vite-gourmand/public/admin-commandes');
            exit;
        }
    }
}
?>