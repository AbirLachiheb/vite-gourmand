<?php

require_once __DIR__ . '/../../config/database.php';

class Utilisateur
{
    private $connexion;
    private $table = "utilisateurs";

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->connect();
    }

    public function inscrire($prenom, $nom, $email, $mot_de_passe)
    {
        $sql = "INSERT INTO " . $this->table . " 
                (prenom, nom, email, mot_de_passe)
                VALUES
                (:prenom, :nom, :email, :mot_de_passe)";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':prenom' => $prenom,
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => password_hash($mot_de_passe, PASSWORD_DEFAULT)
        ]);
    }

    public function trouverParEmail($email)
    {
        $sql = "SELECT * FROM " . $this->table . " 
                WHERE email = :email";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            ':email' => $email
        ]);

        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public function compterUtilisateurs()
    {
        $sql = "SELECT COUNT(*) AS total
                FROM " . $this->table;

        $requete = $this->connexion->prepare($sql);

        $requete->execute();

        return $requete->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
?>