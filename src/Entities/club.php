<?php

require_once "./Connection/connect_db.php";

class Club
{
    public $id;
    public string $name;
    public string $ville;
    public $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database;
    }



    public function updateClub($id, $name, $ville)
    {
        $this->id = $id;
        $this->name = $name;
        $this->ville = $ville;

        try {

            $conn = $this->db->getConnection();
            $sql = "UPDATE clubs set name = :name, ville = :ville where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'name'   => $this->name,
                'ville' => $this->ville,
                'id' => $this->id
            ]);

            echo PHP_EOL . 'club updated successfully' . PHP_EOL;
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
    }

    public function deleteClub(?int $id = null)
    {
        $this->id = $id;

        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM clubs WHERE id = :id');
        $query->execute(['id' => $this->id]);

        echo PHP_EOL . 'club deleted successfully' . PHP_EOL;
    }

    public function getId($name): int
    {
            
        $this->name = $name;
        $conn = $this->db->getConnection();
        $sql = "SELECT * from clubs where nom=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$this->name]);
        $club = $stmt->fetch(PDO::FETCH_ASSOC);
        return $club['id'];
    }

    public function createClub($name, $ville): bool
    {
        $this->name = $name;
        $this->ville = $ville;
        try {
            $conn = $this->db->getConnection();
            $sql = "INSERT INTO clubs (name, ville) values (?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$this->name, $this->ville]);
            echo 'Club created successfully     ' . PHP_EOL;
            return true;
        } catch (PDOException $e) {
            echo 'You have an error : ' . $e->getMessage();
            return false;
        }
    }


    public function getALLClubs()
    {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare('SELECT * FROM clubs');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
