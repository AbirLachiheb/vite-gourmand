<?php

require_once '../vendor/autoload.php';

use MongoDB\Client;

class MongoConnection
{
    public function connect()
    {
        try {

            $client = new Client("mongodb://localhost:27017");

            return $client;

        } catch (Exception $e) {

            die("Erreur MongoDB : " . $e->getMessage());
        }
    }
}