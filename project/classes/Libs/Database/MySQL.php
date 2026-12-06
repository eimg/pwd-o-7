<?php

namespace Libs\Database;

use PDO;
use PDOException;

class MySQL
{
    private PDO $db;

    public function __construct(
        private $dbhost = "127.0.0.1", 
        private $dbport = "13306", 
        private $dbuser = "fairway", 
        private $dbpass = "fairway", 
        private $dbname = "project",
    )
    {
        //
    }

    public function connect()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->dbhost;port=$this->dbport;dbname=$this->dbname",
                $this->dbuser,
                $this->dbpass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                ]
            );

            return $this->db;

        } catch (PDOException $e) {
            echo $e->getMessage();
            exit();
        }
    }
}
