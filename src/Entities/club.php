<?php

include "./Connection/connect_db.php";

class Club
{
    public $id;
    public string $name;
    public string $ville;
    public $db;

    public function __construct($id, $name, $ville)
    {
        $database = new Database();
        $this->db = $database;
        $this->id = $id;
        $this->name = $name;
        $this->ville = $ville;
    }



    public function updateClub($id, $name, $ville)
    {

        try {

            $conn = $this->db->getConnection();
            $sql = "UPDATE clubs set name = :name, ville = :ville where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'name'   => $this->name,
                'ville' => $this->ville,
                'id' => $this->id
            ]);

            echo 'club updated successfully';
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
    }

    public function deleteClub(?int $id = null)
    {

        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM clubs WHERE id = :id');
        $query->execute(['id' => $this->id]);

        echo 'club deleted successfully' . PHP_EOL;
    }

    public function getId($name): int
    {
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
            echo 'Club created successfully     ' . $this->name . '  ' . $this->ville;
            return true;
        } catch (PDOException $e) {
            echo 'You have an error : ' . $e->getMessage();
            return false;
        }
    }


    public function getALLClubs()
    {
        $conn = $this->db->getConnection();
        // var_dump($conn);
        $stmt = $conn->prepare('SELECT * FROM clubs');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

// public function getAll()
// {

//     $conn = $this->db->getConnection();
//     $result = $conn->prepare('SELECT * FROM clubs');
//     $result->execute();
//     return $result->fetchAll(PDO::FETCH_ASSOC);
// }