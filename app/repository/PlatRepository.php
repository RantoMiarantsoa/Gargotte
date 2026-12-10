<?php
namespace app\repository;

use PDO;

class PlatRepository{
      private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

public function getPlat(){
    $sql = 'SELECT id as id_'
}

}