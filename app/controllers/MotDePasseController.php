<?php

class MotDePasseController
{
    public function index()
    {
        require '../app/views/auth/mot-de-passe-oublie.php';
    }

    public function envoyer()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = htmlspecialchars($_POST['email']);

            $succes = "Un lien de réinitialisation a été envoyé à votre adresse email.";

            require '../app/views/auth/mot-de-passe-oublie.php';
        }
    }
}