<?php

require_once __DIR__ . '/../models/Menu.php';

class MenuController
{
    public function afficherCreation()
    {
        require '../app/views/menus/creation.php';
    }

    public function creer()
    {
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
}