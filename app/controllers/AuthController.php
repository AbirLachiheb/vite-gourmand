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

            if (
                strlen($mot_de_passe) < 10 ||
                !preg_match('/[A-Z]/', $mot_de_passe) ||
                !preg_match('/[a-z]/', $mot_de_passe) ||
                !preg_match('/[0-9]/', $mot_de_passe) ||
                !preg_match('/[\W]/', $mot_de_passe)
            ) {

                $erreur = "Le mot de passe doit contenir au moins 10 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.";

                require '../app/views/auth/inscription.php';
                return;
            }

            $utilisateur = new Utilisateur();

            try {

                $utilisateur->inscrire(
                    $prenom,
                    $nom,
                    $email,
                    $mot_de_passe
                );

                $sujet = "Bienvenue chez Vite & Gourmand";

                $message = "Bonjour $prenom,

Votre compte a bien été créé.

Merci de votre inscription sur Vite & Gourmand !";

                @mail($email, $sujet, $message);

                header('Location: /vite-gourmand/public/connexion');
                exit;

            } catch (PDOException $e) {

                $erreur = "Cet email est déjà utilisé.";

                require '../app/views/auth/inscription.php';
            }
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

                    'role' => $this->convertirRole(
                        $donneesUtilisateur['role_id']
                    )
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
        $_SESSION = [];

        session_unset();

        session_destroy();

        header('Location: /vite-gourmand/public/');
        exit;
    }

    private function convertirRole($roleId)
    {
        switch ($roleId) {

            case 3:
                return 'admin';

            case 2:
                return 'employe';

            default:
                return 'utilisateur';
        }
    }
}