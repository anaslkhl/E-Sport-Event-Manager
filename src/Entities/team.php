<?php
include "connect_db.php";

class Team
{
    public $id, $name, $game, $clubId;
    public $db;

    public function __construct($name, $game, $clubId)
    {
        $this->db = new Database();
    }

    public function getAll() {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM teams');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(){
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO teams (name, game)');
        $query->execute(
            [
                'name' => $this->name,
                'game' => $this->game
            ]
        );
    }

    public function delete($id){
        $this->id = $id;
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM teams WHERE $this->id');
        $query->execute();
    }
}
