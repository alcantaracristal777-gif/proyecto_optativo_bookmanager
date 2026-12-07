<?php

class Database
{
    private $host = "sql104.infinityfree.com";
    private $port = "3306";
    private $dbname = "if0_43632499_dblibreria";
    private $user = "if0_43632499";
    private $pass = "xHqTxsa7Zd";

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