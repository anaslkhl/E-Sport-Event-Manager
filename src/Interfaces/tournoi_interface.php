<?php




require_once "./Entities/tournoi.php";
require_once "./Entities/console.php";
require_once "./Entities/matchs.php";

$id = null;
$title = null;
$cashprize = null;
$format = null;

$id = null;
$title = null;
$team_a = null;
$team_b = null;
$score_a = null;
$score_b = null;

$Tournoi = new tournoi($id, $title, $cashprize, $format);
do {

    echo '********************************' . PHP_EOL;
    echo '-------  Tournoi management   ------' . PHP_EOL;
    echo '********************************' . PHP_EOL;
    echo ' 1-   Show match tournoi' . PHP_EOL;
    echo ' 2-   create a tournoi ' . PHP_EOL;
    echo ' 3-   Delete a tournoi' . PHP_EOL;
    echo ' 4-   Update a tournoi ' . PHP_EOL;
    echo ' 5-   Menu principal' . PHP_EOL;
    echo ' 0-   Exit' . PHP_EOL;

    $console = new Console();
    $choices_input = $console->input("enter your choice");

    switch ($choices_input) {
        case '1':
            $Tournoi = new tournoi($id, $title, $cashprize, $format);
            $tournoi = $Tournoi->getAll();
            if(!$tournoi){
                echo PHP_EOL . ' There is no available tournoi !!' . PHP_EOL;
            }
            foreach ($tournoi as $tourn) {
                echo 'Id: ' . $tourn['id'] . ' | title: ' . $tourn['title'] . ' | cashprize: ' . $tourn['cashprize'] . ' | format: ' . $tourn['format'] . "\n";
            }

            break;
        case '2':
            $title_input = $console->input("Enter the title of Tournoi : ");
            $cashprize_input = $console->input("Enter the cashprize of Tournoi : ");
            $format_input = $console->input("Enter the format of Tournoi : ");

            $tournoi = new tournoi(null, $title_input, $cashprize_input, $format_input);
            $tournoiId = $tournoi->create();
            echo PHP_EOL . 'tournoi id => ' . $tournoiId . PHP_EOL;
            $matchs = new Matchs();
            $matchs->generateTournoi($tournoiId);
            $conn = (new Database())->getConnection();
            $stmt = $conn->prepare("UPDATE teams SET tournoi_id = :tournoi_id WHERE id = :id");
            for ($i = 1; $i <= 16; $i++) {
                $stmt->execute([
                    'tournoi_id' => $tournoiId,
                    'id' => $i
                ]);
            }


            break;

        case '3':
            $tournois = $Tournoi->getAll();
            foreach ($tournois as $tourn) {
                echo 'Id: ' . $tourn['id'] . ' | title: ' . $tourn['title'] . ' | cashprize: ' . $tourn['cashprize'] . ' | format: ' . $tourn['format'] . "\n";
            }
            $id_input = $console->input("Enter ID of the club you want to delete : ");
            $Tournoi = new tournoi($id_input, $title, $cashprize, $format);
            $Tournoi->delete();
            break;

        case '4':
            $Tournois = $Tournoi->getAll();
            foreach ($Tournois as $tourn) {
                echo 'Id: ' . $tourn['id'] . ' | title: ' . $tourn['title'] . ' | cashprize: ' . $tourn['cashprize'] . ' | format: ' . $tourn['format'] . "\n";
            }

            $upd_id = $console->input("Enter the ID of the tournoi you want to update ");
            $upd_title = $console->input("Enter the title to update the tournoi ");
            $upd_cashprize = $console->input("Enter the cashprize to upfate the tournoi");
            $upd_format = $console->input("Enter the format of the tournoi");
            $upd_tournoi = new tournoi($upd_id, $upd_title, $upd_cashprize, $upd_format);
            $upd_tournoi->updateTournoi();

        default:
            break;
    }
} while ($choices_input != 5);
