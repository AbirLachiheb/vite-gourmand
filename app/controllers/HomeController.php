<?php

class HomeController
{
    public function index()
    {
        require '../app/views/home.php';
    }

    public function dashboard()
    {
        if (!isset($_SESSION['utilisateur'])) {

            header('Location: /vite-gourmand/public/connexion');
            exit;
        }

        require '../app/views/dashboard.php';
    }
}