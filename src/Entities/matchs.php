<?php

include "../Connection/connect_db.php";

class Matchs
{
    public $id, $score_a, $score_b, $team_a, $team_b, $gagnat_id, $tournoi_id;
    public $db;

    public function __construct()
    {
        $this->db = new Database('mysql:host=localhost;dbname=e_sportdb', 'root', '');
    }

    public function getAll()
    {

        $conn = $this->db->getConnection();
        $result = $conn->prepare('SELECT * FROM Matchs');
        $result->execute();
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }


    public function create()
    {

        $conn = $this->db->getConnection();
        $query = $conn->prepare("INSERT INTO Matchs (score_a, score_b, team_a, team_b, tournoi_id, gagnat_id) VALUES (:score_a, :score_b, :team_a, :team_b, tournoi_id, gagnat_id)");
        $query->execute([
            'score_a' => $this->score_a,
            'score_b' => $this->score_b,
            'team_a' => $this->team_a,
            'team_b' => $this->team_b,
            'tournoi_id' => $this->tournoi_id,
            'gagnat_id' => $this->gagnat_id
        ]);
    }


       public function updatePlayer($id, $score_a, $score_b, $team_a, $team_b, $gagnat_id, $tournoi_id )
    {
        try {

            $conn = $this->db->getConnection();
            $sql = "UPDATE matchs set score_a = :score_b, team_a = :team_a,team_b = :team_b , gagnat_id = :gagnat_id, tournoi_id = :tournoi_id  where id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'score_a'   => $this->score_a,
                'score_b' => $this->score_b,
                'team_a' => $this->team_a,
                'team_b' => $this->team_b,
                'gagnat_id' => $this->gagnat_id,
                'tournoi_id' => $this->tournoi_id
            ]);
        } catch (PDOException $er) {
            echo 'update error : ' . $er->getMessage();
            die;
        }
    }

    public function delete()
    {
        $conn = $this->db->getConnection();
        $query = $conn->prepare('DELETE FROM Matchs WHERE id = :id');
        $query->execute(['id' => $this->id]);
    }
}

