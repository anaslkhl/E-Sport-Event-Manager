<?php

require_once "./Connection/connect_db.php";

class Player
{
    private $id, $pseudonyme, $role, $salaire, $team_id;
    private $db;

    public function __construct()
    {

        $database = new Database();
        $this->db = $database;
    }

    public function getAll()
    {

        $conn = $this->db->getConnection();
        $result = $conn->prepare('SELECT * FROM players');
        $result->execute();
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create($pseudonyme, $role, $salaire)
    {
        $this->pseudonyme = $pseudonyme;
        $this->role = $role;
        $this->salaire = $salaire;

        $conn = $this->db->getConnection();
        $query = $conn->prepare("INSERT INTO players (pseudonyme, role, salaire) VALUES (:pseudonyme, :role, :salaire)");
        $query->execute([
            'pseudonyme' => $this->pseudonyme,
            'role' => $this->role,
            'salaire' => $this->salaire
        ]);
        echo PHP_EOL . 'Player created successfully' . PHP_EOL;
    }

    public function updatePlayer($id, $pseudonyme, $role, $salaire)
    {
        $this->id = $id;
        $this->pseudonyme = $pseudonyme;
        $this->role = $role;
        $this->salaire = $salaire;
        try {

            $conn = $this->db->getConnection();

            $sql = "UPDATE players set pseudonyme = :pseudonyme, role = :role,salaire = :salaire where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'id' => $this->id,
                'pseudonyme'   => $this->pseudonyme,
                'role' => $this->role,
                'salaire' => $this->salaire,
            ]);
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
    }

    public function delete($id)
    {
        $this->id = $id;

        echo 'here is the id :' . $id . PHP_EOL;
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM players WHERE id = :id');
        $query->execute(['id' => $this->id]);
        echo ' Player deleted successfully ' . PHP_EOL;
    }


    // Getters
    public function getPlayer($id)
    {
        $this->id = $id;
        $conn = $this->db->getConnection();
        $result = $conn->prepare('SELECT * FROM players
                                        WHERE id = :id');
        $result->execute([
            'id' => $this->id
        ]);
        return $result->fetch(PDO::FETCH_ASSOC);
    }

    public function getPseudoname()
    {
        return $this->pseudonyme;
    }


    public function getRole()
    {
        return $this->role;
    }

    public function getSalaire()
    {
        return $this->salaire;
    }

    public function getTeamId()
    {
        return $this->team_id;
    }


    // Setters

    public function setPseudonyme($pseudonyme)
    {
        $this->pseudonyme = $pseudonyme;
    }

    public function setRole($role)
    {
        $this->role = $role;
    }

    public function setSalaire($salaire)
    {
        $this->salaire = $salaire;
    }

    public function setTeamId($team_id)
    {
        $this->team_id = $team_id;
    }
}
