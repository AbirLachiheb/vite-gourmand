<?php

require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class MenuController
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
        $this->verifierAccesEmployeOuAdmin();

        require '../app/views/menus/creation.php';
    }

    public function creer()
    {
        $this->verifierAccesEmployeOuAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $titre = htmlspecialchars($_POST['titre']);
            $description = htmlspecialchars($_POST['description']);
            $prix = htmlspecialchars($_POST['prix']);
            $nombre_personnes_minimum = htmlspecialchars($_POST['nombre_personnes_minimum']);

            $menu = new Menu();

            $menu->creer(
                $titre,
                $description,
                $prix,
                $nombre_personnes_minimum
            );

            header('Location: /vite-gourmand/public/menus');
            exit;
        }
    }

    public function index()
    {
        $menu = new Menu();

        $menus = $menu->recupererMenus();

        require '../app/views/menus/index.php';
    }

    public function afficherModification()
    {
        $this->verifierAccesEmployeOuAdmin();

        $menuModel = new Menu();

        $menu = $menuModel->recupererMenuParId($_GET['id']);

        require '../app/views/menus/modification.php';
    }

    public function modifier()
    {
        $this->verifierAccesEmployeOuAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $menu = new Menu();

            $menu->modifier(
                $_POST['id'],
                htmlspecialchars($_POST['titre']),
                htmlspecialchars($_POST['description']),
                htmlspecialchars($_POST['prix']),
                htmlspecialchars($_POST['nombre_personnes_minimum'])
            );

            header('Location: /vite-gourmand/public/menus');
            exit;
        }
    }

    public function supprimer()
    {
        $this->verifierAccesEmployeOuAdmin();

        if (isset($_GET['id'])) {

            $menu = new Menu();

            $menu->supprimer($_GET['id']);

            header('Location: /vite-gourmand/public/menus');
            exit;
        }
    }
}