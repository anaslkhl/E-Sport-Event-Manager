<?php


require_once "./Connection/connect_db.php";

class tournoi
{
    private $id, $title, $cashprize, $format;
    public $db;

    public function __construct($id, $title, $cashprize, $format)
    {
        $this->db = new Database();
        $this->id = $id;
        $this->title = $title;
        $this->cashprize = $cashprize;
        $this->format = $format;
    }

    public function getAll()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('SELECT * FROM tournoi');
        $query->execute();

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('INSERT INTO tournoi (title, cashprize, format) VALUES (:title, :cashprize, :format)');

        $query->execute([
            'title' => $this->title,
            'cashprize' => $this->cashprize,
            'format' => $this->format
        ]);
        echo 'tournoi created successfully' . PHP_EOL;
        return (int) $conn->lastInsertId();
    }


    public function delete()
    {
        $conn = $this->db->getConnection();
        try{

        $query = $conn->prepare('DELETE FROM matchs WHERE id = :id');
        $query->execute([
            'id' => $this->id
        ]);

        $query = $conn->prepare('DELETE FROM tournoi WHERE id = :id');
        $query->execute([
            'id' => $this->id
        ]);

        echo 'Tournoi deleted successfully' . PHP_EOL;
        }catch(PDOException $er){
            print 'error tzeb : ' . $er->getMessage();
            die;
        }
    }


    public function updateTournoi()
    {
        try {

            $conn = $this->db->getConnection();

            $sql = "UPDATE tournoi set title = :title, cashprize = :cashprize, format = :format  where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'title'   => $this->title,
                'cashprize' => $this->cashprize,
                'format' => $this->format,
                'id' => $this->id,
            ]);

            echo 'Tournoi updated successfully' . PHP_EOL;
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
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

    public function getCashprize($id)
    {
        return $this->cashprize;
    }

    public function getFormat($id)
    {
        return $this->format;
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

    public function setCashprize($cashprize)
    {
        $this->cashprize = $cashprize;
    }

    public function setFormat($format)
    {
        $this->format = $format;
    }
}
