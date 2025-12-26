<?php
include "connect_db.php";

class Sponsor
{
    public $title, $contributions, $tournoi_id;
    public $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll() {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM sponsor');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(){
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO sponsor (title, contributions) VALUES (:title, :contributions, :contributions)');
        $query->execute();
    }

    public function delete(){
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM sponsor WHERE $this->id');
        $query->execute();
    }
}
