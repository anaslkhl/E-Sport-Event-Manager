<?php
include "./Connection/connect_db.php";

class Team
{
    private $id, $name, $game; 
    private $clubId = null;
    public $db;

    public function __construct($id, $name, $game)
    {
        $Database = new Database();
        $this->db = $Database;
        $this->id = $id;
        $this->name = $name;
        $this->game = $game;
    }

    public function getAll()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM teams');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMatchsTournoi($tounoi_id)
    {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare('SELECT t.tournoi_id , t.name
        FROM teams t
        JOIN tournoi n
        ON $tounoi_id = n.id');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $game, $clubId)
    {
        $this->name = $name;
        $this->game = $game;
        $this->clubId = $clubId;
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO teams (name , game, club_id) VALUES (:name , :game, :club_id)');
        $query->execute(
            [
                'name' => $this->name,
                'game' => $this->game,
                'club_id' => $this->clubId
            ]
        );

        echo 'Team created successfully ' , PHP_EOL;
    }

    public function delete()
    {
        
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM teams WHERE id = :id');
        $query->execute(['id' => $this->id]);

        echo 'Team deleted successfully' . PHP_EOL;
    }

    public function updateTeam()
    {
        try {

            $conn = $this->db->getConnection();

            $sql = "UPDATE teams set name = :name, game = :game where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'name'   => $this->name,
                'game' => $this->game,
                'id' => $this->id,
            ]);

            echo 'Team updated successfully' . PHP_EOL;
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
    }

    // Getters

    public function getID($title)
    {
        return $this->id;
    }
    public function getName($id)
    {
        return $this->name;
    }
    public function getVille($id)
    {
        return $this->game;
    }

    // SEtters

    public function setID($id)
    {
        $this->id = $id;
    }
    public function setName($name)
    {
        $this->name = $name;
    }
    public function setGame($game)
    {
        $this->game = $game;
    }
}
