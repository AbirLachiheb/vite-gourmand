<?php

class AdminMiddleware
{
    public static function verifier()
    {
        if (
            !isset($_SESSION['utilisateur']) ||
            $_SESSION['utilisateur']['role_id'] != 3
        ) {

            header('Location: /vite-gourmand/public/');
            exit;
        }
    }
}