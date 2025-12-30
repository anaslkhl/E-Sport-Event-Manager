<?php
include "connect_db.php";

class Sponsor
{
    public $id,$title, $contributions, $tournoi_id;
    public $db;

    public function __construct($id,$title, $contributions)
    {
        $this->db = new Database();
        $this->id = $id;
        $this->title = $title;
        $this->contributions = $contributions;


    }

    public function getAll() {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM sponsor');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(){
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO sponsor (title, contributions) VALUES (:title, :contributions)');
        $query->execute();
    }

    public function delete(){
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM sponsor WHERE $this->id');
        $query->execute();
    }


    // Getters
    
    public function getId()
    {
        return $this->id;
    }
    public function getTitle() 
    {
        return $this->title;    
    }
    public function getcontributions() 
    {
        return $this->contributions;    
    }

    // Setters

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setContributions($contributions)
    {
        $this->contributions = $contributions;
    }

}
