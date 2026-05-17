<?php

require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class HomeController
{
    public function index()
    {
        require '../app/views/home.php';
    }

    public function dashboard()
    {
        AuthMiddleware::verifier();

        require '../app/views/dashboard.php';
    }
}