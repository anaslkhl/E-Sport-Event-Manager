<?php

class Database
{

    public string $dsn = 'mysql:host=mysql;port=3306;dbname=e_sportdb';
    public string $dbpassword = 'roopasst@';
    public string $username = 'root';


    public function getConnection()
    {
        try {

            $pdo = new PDO($this->dsn, $this->username, $this->dbpassword);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
