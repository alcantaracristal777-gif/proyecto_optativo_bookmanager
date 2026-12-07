<?php

class Database
{
    private $host = "127.0.0.1";
    private $port = "3305";
    private $dbname = "dblibreria";
    private $user = "root";
    private $pass = "";

    public function connect()
    {
        try {

            $pdo = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        } catch(PDOException $e){

            die($e->getMessage());

        }
    }
}