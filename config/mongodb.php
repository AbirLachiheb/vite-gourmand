<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;

class MongoDBConnection
{
    private $client;

    public function connect()
    {
        $this->client = new Client("mongodb://127.0.0.1:27017");

        return $this->client;
    }
}