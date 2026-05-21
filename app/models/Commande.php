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
        $sql = "SELECT
                    commandes.*,
                    menus.titre,
                    statuts_commandes.nom AS statut
                FROM commandes

                INNER JOIN menus
                ON commandes.menu_id = menus.id

                INNER JOIN statuts_commandes
                ON commandes.statut_id = statuts_commandes.id

                WHERE utilisateur_id = :utilisateur_id

                ORDER BY date_creation DESC";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            ':utilisateur_id' => $utilisateur_id
        ]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recupererToutesLesCommandes(
        $client = '',
        $statut = ''
    ) {

        $sql = "SELECT
                    commandes.*,
                    menus.titre,
                    utilisateurs.prenom,
                    utilisateurs.nom,
                    statuts_commandes.nom AS statut
                FROM commandes

                INNER JOIN menus
                ON commandes.menu_id = menus.id

                INNER JOIN utilisateurs
                ON commandes.utilisateur_id = utilisateurs.id

                INNER JOIN statuts_commandes
                ON commandes.statut_id = statuts_commandes.id

                WHERE utilisateurs.prenom LIKE :client
                AND statuts_commandes.nom LIKE :statut

                ORDER BY date_creation DESC";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            ':client' => '%' . $client . '%',
            ':statut' => '%' . $statut . '%'
        ]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function modifierStatut($commande_id, $statut_id)
    {
        $sql = "UPDATE commandes
                SET statut_id = :statut_id
                WHERE id = :id";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            ':id' => $commande_id,
            ':statut_id' => $statut_id
        ]);
    }

    public function compterCommandes()
    {
        $sql = "SELECT COUNT(*) AS total
                FROM " . $this->table;

        $requete = $this->connexion->prepare($sql);

        $requete->execute();

        return $requete->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
?>