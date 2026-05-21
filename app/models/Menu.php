<?php

require_once __DIR__ . '/../../config/database.php';

class Menu
{
    private $connexion;
    private $table = "menus";

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->connect();
    }

    public function creer($titre, $description, $prix, $nombre_personnes_minimum)
    {
        $sql = "INSERT INTO " . $this->table . "
                (titre, description, prix, nombre_personnes_minimum)
                VALUES
                (:titre, :description, :prix, :nombre_personnes_minimum)";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':titre' => $titre,
            ':description' => $description,
            ':prix' => $prix,
            ':nombre_personnes_minimum' => $nombre_personnes_minimum
        ]);
    }

    public function recupererMenus()
    {
        $sql = "SELECT * FROM " . $this->table . "
                ORDER BY date_creation DESC";

        $requete = $this->connexion->prepare($sql);

        $requete->execute();

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recupererMenuParId($id)
    {
        $sql = "SELECT * FROM " . $this->table . "
                WHERE id = :id";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            ':id' => $id
        ]);

        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public function modifier($id, $titre, $description, $prix, $nombre_personnes_minimum)
    {
        $sql = "UPDATE " . $this->table . "
                SET
                    titre = :titre,
                    description = :description,
                    prix = :prix,
                    nombre_personnes_minimum = :nombre_personnes_minimum
                WHERE id = :id";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':id' => $id,
            ':titre' => $titre,
            ':description' => $description,
            ':prix' => $prix,
            ':nombre_personnes_minimum' => $nombre_personnes_minimum
        ]);
    }

    public function supprimer($id)
    {
        $sql = "DELETE FROM " . $this->table . "
                WHERE id = :id";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':id' => $id
        ]);
    }

    public function compterMenus()
    {
        $sql = "SELECT COUNT(*) AS total FROM " . $this->table;

        $requete = $this->connexion->prepare($sql);

        $requete->execute();

        return $requete->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
?>