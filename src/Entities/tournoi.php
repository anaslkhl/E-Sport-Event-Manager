<?php


include "connect_db.php";

class tournoi
{
    public $id, $title, $cashprize, $format;
    public $db;

    public function __construct()
    {
        $this->db = new Database('mysql:host=localhost;dbname=e_sportdb', 'root', '');
    }

    public function getAll()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM tournoi');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function creat()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO tournoi (title, cashprize, format) VALUES (:title, :cashprize, :format)');

        $query->execute([
            'title' => $this->title,
            'cashprize' => $this->cashprize,
            'format' => $this->format
        ]);
        echo 'tournoi created successfully' . PHP_EOL;
    }


    public function delete()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM tournoi WHERE id = :id');

        $query->execute([
            'id' => $this->id
        ]);

        echo 'Tournoi deleted successfully' . PHP_EOL;
    }


}