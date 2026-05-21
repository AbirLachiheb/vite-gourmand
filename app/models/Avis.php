<?php

require_once __DIR__ . '/../../config/mongodb.php';

class Avis
{
    private $collection;

    public function __construct()
    {
        $database = new MongoDBConnection();

        $this->collection = $database
            ->connect()
            ->vite_gourmand
            ->avis;
    }

    public function creer($utilisateur, $menu, $note, $commentaire)
    {
        return $this->collection->insertOne([

            'utilisateur' => $utilisateur,

            'menu' => $menu,

            'note' => $note,

            'commentaire' => $commentaire,

            'valide' => false,

            'date_creation' => new MongoDB\BSON\UTCDateTime()

        ]);
    }

    public function recupererAvis()
    {
        return $this->collection->find(
            [],
            [
                'sort' => ['date_creation' => -1]
            ]
        );
    }

    public function recupererAvisValides()
    {
        return $this->collection->find(
            [
                'valide' => true
            ],
            [
                'sort' => ['date_creation' => -1]
            ]
        );
    }

    public function validerAvis($id)
    {
        return $this->collection->updateOne(
            [
                '_id' => new MongoDB\BSON\ObjectId($id)
            ],
            [
                '$set' => [
                    'valide' => true
                ]
            ]
        );
    }

    public function compterAvis()
    {
        return $this->collection->countDocuments();
    }
}
?>