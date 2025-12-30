<?php




require_once "./Entities/team.php";
require_once "./Entities/console.php";
require_once "./Entities/club.php";

$id = null;
$name = null;
$game = null;


do {
    echo '********************************' . PHP_EOL;
    echo '-------  Team management   ------' . PHP_EOL;
    echo '********************************' . PHP_EOL;
    echo ' 1-   Show teams table' . PHP_EOL;
    echo ' 2-   create a team ' . PHP_EOL;
    echo ' 3-   Delete a team' . PHP_EOL;
    echo ' 4-   Update a team ' . PHP_EOL;
    echo ' 5-   Menu principal' . PHP_EOL;
    echo ' 0-   Exit' . PHP_EOL;


    $console = new Console();
    $choices_input = $console->input("enter your choice");

    switch ($choices_input) {
        case '1':
            $Team = new Team($id, $name, $game);
            $Teams = $Team->getAll();
            foreach ($Teams as $Team) {
                echo 'Id: ' . $Team['id'] . ' | Name: ' . $Team['name'] . ' | game: ' . $Team['game'] . ' | club_id: ' . $Team['club_id'] . "\n";
            }

            break;
        case '2':
            $create_team = new Team($id, $name, $game);

            $name_input = $console->input("Enter the name of Team");
            $game_input = $console->input("Enter the game name of Team");
            $Clubs = new Club();
            $clubs = $Clubs->getALLClubs();
             foreach ($clubs as $club) {
                echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | ville: ' . $club['ville'] . "\n";
            }
            $clu_id_input = $console->input("Enter the club ID you want");

            $create_team->create($name_input, $game_input, $clu_id_input);
            break;

        case '3':
            $del_team = new Team($id, $name, $game);
            $Teams = $del_team->getAll();
            foreach ($Teams as $Team) {
                echo 'Id: ' . $Team['id'] . ' | Name: ' . $Team['name'] . ' | game: ' . $Team['game'] . "\n";
            }
            $id_input = $console->input("Enter ID of the club you want to delete : ");
            $del_team = new Team($id_input, $name, $game);
            $del_team->delete();
            break;

        case '4':
            $upd_team = new Team($id, $name, $game);
            $Teams = $upd_team->getAll();
            foreach ($Teams as $Team) {
                echo 'Id: ' . $Team['id'] . ' | Name: ' . $Team['name'] . ' | game: ' . $Team['game'] . "\n";
            }
            $upd_id = $console->input("Enter the ID of the club you want to upfate :");
            $upd_name = $console->input("Enter the name to update the club :");
            $upd_game = $console->input("Enter the city to upfate the club :");
            $upd_team = new Team($upd_id, $upd_name, $upd_game);
            $upd_team->updateTeam();

        default:
            break;
    }
} while ($choices_input != 5);
