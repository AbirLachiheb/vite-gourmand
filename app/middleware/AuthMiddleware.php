<?php

class AuthMiddleware
{
    public static function verifier()
    {
        if (!isset($_SESSION['utilisateur'])) {

            header('Location: /vite-gourmand/public/connexion');
            exit;
        }
    }
}