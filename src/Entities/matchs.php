<?php

include_once "./Connection/connect_db.php";

class Matchs
{
    public $id, $title,  $team_a, $team_b, $score_a, $score_b, $gagnat_id, $tournoi_id;
    public $db;

    public function __construct()
    {
        $this->db = new Database();   
        
    }

    public function getAll()
    {

        $conn = $this->db->getConnection();
        $result = $conn->prepare('SELECT * FROM matchs');
        $result->execute();
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTeams()
    {
        try{
        $stmt = $this->db->getConnection();
        $quwery = $stmt->prepare('SELECT * FROM teams');
        $quwery->execute();
        return $quwery->fetchAll();
        }catch(PDOException $er)
        {
            echo 'mochkiil : ' . $er->getMessage();
            die;
        }
    }
    public function generateTournoi($tournoi_id)
    {

        $teams = $this->getTeams();
        print_r($teams);
        
        if(count($teams) != 16){
            echo "❌ Tournament must have exactly 16 teams\n";
            return;
        }

        shuffle($teams);
        try{
        $conn = $this->db->getConnection();
        $query = $conn->prepare("INSERT INTO matchs (title, score_a, score_b, team_a, team_b, tournoi_id, gagnant_id) VALUES (:title, :score_a, :score_b, :team_a, :team_b, :tournoi_id, null)");
        for ($i = 0; $i < 16; $i+=2) {

            $query->execute([

                'title' => $this->title,
                'score_a' => $this->score_a,
                'score_b' => $this->score_b,
                'team_a' => $teams[$i]['id'],
                'team_b' => $teams[$i+1]['id'],
                'tournoi_id' => $tournoi_id,
            ]);
        }
        echo PHP_EOL . 'Tournoi created successfully' . PHP_EOL;
        }catch(PDOException $er)
        {
            echo 'mochkiil tzab : ' . $er->getMessage();
            die;
        }
        
    }




    public function updatePlayer($id, $score_a, $score_b, $team_a, $team_b, $gagnat_id, $tournoi_id)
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
