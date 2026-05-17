<?php

require_once __DIR__ . '/../../config/database.php';

class Commande
{
    private $connexion;
    private $table = "commandes";

    public function __construct()
    {
        $database = new Database();
        $this->connexion = $database->connect();
    }

    public function creer(
        $utilisateur_id,
        $menu_id,
        $nombre_personnes,
        $prix_total
    ) {

        $sql = "INSERT INTO " . $this->table . "
                (
                    utilisateur_id,
                    menu_id,
                    nombre_personnes,
                    prix_total,
                    statut_id
                )
                VALUES
                (
                    :utilisateur_id,
                    :menu_id,
                    :nombre_personnes,
                    :prix_total,
                    1
                )";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':utilisateur_id' => $utilisateur_id,
            ':menu_id' => $menu_id,
            ':nombre_personnes' => $nombre_personnes,
            ':prix_total' => $prix_total
        ]);
    }

    public function recupererCommandesUtilisateur($utilisateur_id)
    {
        $sql = "SELECT commandes.*, menus.titre
                FROM commandes
                INNER JOIN menus
                ON commandes.menu_id = menus.id
                WHERE utilisateur_id = :utilisateur_id
                ORDER BY date_creation DESC";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            ':utilisateur_id' => $utilisateur_id
        ]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }
}