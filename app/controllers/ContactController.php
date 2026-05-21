<?php

class ContactController
{
    public function index()
    {
        require '../app/views/contact/contact.php';
    }

    public function envoyer()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $titre = htmlspecialchars($_POST['titre']);
            $email = htmlspecialchars($_POST['email']);
            $message = htmlspecialchars($_POST['message']);

            if (
                empty($titre) ||
                empty($email) ||
                empty($message)
            ) {

                $erreur = "Tous les champs sont obligatoires.";

            } else {

                $succes = "Votre message a bien été envoyé.";
            }

            require '../app/views/contact/contact.php';
        }
    }
}