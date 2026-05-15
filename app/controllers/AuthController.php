<?php

require_once __DIR__ . '/../models/Utilisateur.php';

class AuthController
{
    public function afficherInscription()
    {
        require '../app/views/auth/inscription.php';
    }

    public function inscription()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $prenom = htmlspecialchars($_POST['prenom']);
            $nom = htmlspecialchars($_POST['nom']);
            $email = htmlspecialchars($_POST['email']);
            $mot_de_passe = $_POST['mot_de_passe'];

            $utilisateur = new Utilisateur();

            $utilisateur->inscrire(
                $prenom,
                $nom,
                $email,
                $mot_de_passe
            );

            echo "Inscription réussie";
        }
    }

    public function afficherConnexion()
    {
        require '../app/views/auth/connexion.php';
    }

    public function connexion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = htmlspecialchars($_POST['email']);
            $mot_de_passe = $_POST['mot_de_passe'];

            $utilisateur = new Utilisateur();

            $donneesUtilisateur = $utilisateur->trouverParEmail($email);

            if (
                $donneesUtilisateur &&
                password_verify(
                    $mot_de_passe,
                    $donneesUtilisateur['mot_de_passe']
                )
            ) {

                $_SESSION['utilisateur'] = [
                    'id' => $donneesUtilisateur['id'],
                    'prenom' => $donneesUtilisateur['prenom'],
                    'email' => $donneesUtilisateur['email'],
                    'role_id' => $donneesUtilisateur['role_id']
                ];

                header('Location: /vite-gourmand/public/dashboard');
                exit;

            } else {

                echo "Email ou mot de passe incorrect";
            }
        }
    }

    public function deconnexion()
    {
        session_destroy();

        header('Location: /vite-gourmand/public/');
        exit;
    }
}