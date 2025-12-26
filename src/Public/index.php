<?php




// do {
//     echo '********************************' . PHP_EOL;
//     echo '-------  Club management   ------' . PHP_EOL;
//     echo '********************************' . PHP_EOL;
//     echo ' 1-   Show club table' . PHP_EOL;
//     echo ' 2-   create a club ' . PHP_EOL;
//     echo ' 3-   Delete a club' . PHP_EOL;
//     echo ' 4-   Update a club ' . PHP_EOL;
//     echo ' 5-   Menu principal' . PHP_EOL;
//     echo ' 0-   Exit' . PHP_EOL;



//     $console = new Console();
//     $choices_input = $console->input("enter your choice");

//     switch ($choices_input) {
//         case '1':
//             $club = new Club();
//             $clubs = $club->getALLClubs();
//             foreach ($clubs as $club) {
//                 echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
//             }

//             break;
//         case '2':
//             $name_input = $console->input("Enter the name of club : ");
//             $ville_input = $console->input("Enter the city of club : ");
//             $create_club = new Club();
//             $create_club->createClub($name_input, $ville_input);

//             break;

//         case '3':
//             $del_club = new Club();
//             $clubs = $del_club->getALLClubs();
//             foreach ($clubs as $club) {
//                 echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
//             }
//             $id_input = $console->input("Enter ID of the club you want to delete : ");
//             $del_club->deleteClub($id_input);
//             break;

//         case '4':
//             $upd_club = new Club();
//             $clubs = $upd_club->getALLClubs();
//             foreach ($clubs as $club) {
//                 echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
//             }
//             $upd_id = $console->input("Enter the ID of the club you want to upfate :");
//             $upd_name = $console->input("Enter the name to update the club :");
//             $upd_ville = $console->input("Enter the city to upfate the club :");

//             $upd_club->updateClub($upd_id, $upd_name, $upd_ville);



//         default:
//             break;
//     }
// } while ($choices_input != 5);

require "./Entities/console.php";
require "./Entities/Player.php";

$id = null;
$pseudonyme = null;
$role = null;
$salaire = null;



do {
    echo PHP_EOL;
    echo '*************************************' . PHP_EOL;
    echo '-------  Players management   ------' . PHP_EOL;
    echo '*************************************' . PHP_EOL;
    echo ' 1-   Show Players table' . PHP_EOL;
    echo ' 2-   create a Player ' . PHP_EOL;
    echo ' 3-   Delete a Player' . PHP_EOL;
    echo ' 4-   Update a Player ' . PHP_EOL;
    echo ' 5-   Menu principal' . PHP_EOL;
    echo ' 0-   Exit' . PHP_EOL;
    echo PHP_EOL;

    $console = new Console();
    $choices_input = $console->input("enter your choice");

    switch ($choices_input) {
        case '1':
            $Player = new Player($id, $pseudonyme, $role, $salaire);
            $Players = $Player->getAll();
            foreach ($Players as $Player) {
                echo 'Id: ' . $Player['id'] . ' | Name: ' . $Player['pseudonyme'] . ' | role: ' . $Player['role'] . ' | Salaire: ' . $Player['salaire'] . "\n";
            }

            break;
        case '2':
            $pseudonyme = $console->input("Enter the pseudonyme of Player : ");
            $role = $console->input("Enter the role of Player : ");
            $salaire = $console->input("Enter the salaire of Player : ");
            $create_club = new Player($id, $pseudonyme, $role, $salaire);
            $create_club->create($pseudonyme, $role, $salaire);

            break;
        case '3':
            $player = new Player($id, $pseudonyme, $role, $salaire);
            $players = $player->getAll();
            foreach ($players as $Player) {
                echo 'Id: ' . $Player['id'] . ' | Name: ' . $Player['pseudonyme'] . ' | role: ' . $Player['role'] . ' | Salaire: ' . $Player['salaire'] . "\n";
            }
            $del_input = $console->input("Enter the ID of the Player you want to delete ");
            // echo $id . PHP_EOL;
            $player->delete($del_input);
                break;

        case '4':
            $player = new Player($id, $pseudonyme, $role, $salaire);
            $players = $player->getAll();
            foreach ($players as $Player) {
                echo 'Id: ' . $Player['id'] . ' | Name: ' . $Player['pseudonyme'] . ' | role: ' . $Player['role'] . ' | Salaire: ' . $Player['salaire'] . "\n";
            }
            $upd_id_input = $console->input("Enter the ID of the Player you want to update");
            $this_player = $player->getPlayer($upd_id_input);
            echo PHP_EOL . 'Id: ' . $this_player['id'] . ' | Name: ' . $this_player['pseudonyme'] . ' | role: ' . $this_player['role'] . ' | Salaire: ' . $this_player['salaire'] . "\n";
            $acceptation = $console->input("Do you want to update this player ? (yes/no)");
            if($acceptation == "yes")
            {
                $upd_name = $console->input("Enter the pseudonyme to update the Player :");
                $upd_role = $console->input("Enter the role to upfate the Player :");
                $upd_salaire = $console->input("Enter the role to upfate the Player :");

                $player->updatePlayer($upd_id_input, $upd_name, $upd_role, $upd_salaire);
                echo PHP_EOL . '<<< Player updated successfully >>>' . PHP_EOL;
            }else{
                echo PHP_EOL . 'Rejected !!' . PHP_EOL;
            }
            break;

            default:
                break;
    }
} while ($choices_input != 5);






















// echo '********************************' . PHP_EOL;
// echo '-------      Choices      ------' . PHP_EOL;
// echo '********************************' . PHP_EOL;
// echo ' 1-    Club management' . PHP_EOL;
// echo ' 2-   Team management ' . PHP_EOL;
// echo ' 3-   Players management ' . PHP_EOL;
// echo ' 4-   Match management' . PHP_EOL;
// echo ' 5-   Tournoi management ' . PHP_EOL;
// echo ' 6-   Match management ' . PHP_EOL;
// echo ' 7-   Sponsor management' . PHP_EOL;
// echo ' 0    Exit' . PHP_EOL;


// echo '********************************' . PHP_EOL;
// echo '-------  Team management   ------' . PHP_EOL;
// echo '********************************' . PHP_EOL;
// echo ' 1-   Show teams table' . PHP_EOL;
// echo ' 2-   create a team ' . PHP_EOL;
// echo ' 3-   Delete a team' . PHP_EOL;
// echo ' 4-   Update a team ' . PHP_EOL;
// echo ' 5-   Menu principal' . PHP_EOL;
// echo ' 0-   Exit' . PHP_EOL;





// echo '********************************' . PHP_EOL;
// echo '-------  Match management   ------' . PHP_EOL;
// echo '********************************' . PHP_EOL;
// echo ' 1-   Show match table' . PHP_EOL;
// echo ' 2-   create a match ' . PHP_EOL;
// echo ' 3-   Delete a match' . PHP_EOL;
// echo ' 4-   Update a match ' . PHP_EOL;
// echo ' 5-   Menu principal' . PHP_EOL;
// echo ' 0-   Exit' . PHP_EOL;



// echo '********************************' . PHP_EOL;
// echo '-------  Tournoi management   ------' . PHP_EOL;
// echo '********************************' . PHP_EOL;
// echo ' 1-   Show match tournoi' . PHP_EOL;
// echo ' 2-   create a tournoi ' . PHP_EOL;
// echo ' 3-   Delete a tournoi' . PHP_EOL;
// echo ' 4-   Update a tournoi ' . PHP_EOL;
// echo ' 5-   Menu principal' . PHP_EOL;
// echo ' 0-   Exit' . PHP_EOL;


// echo '********************************' . PHP_EOL;
// echo '-------  Sponsor management   ------' . PHP_EOL;
// echo '********************************' . PHP_EOL;
// echo ' 1-   Show match sponsor' . PHP_EOL;
// echo ' 2-   create a sponsor ' . PHP_EOL;
// echo ' 3-   Delete a sponsor' . PHP_EOL;
// echo ' 4-   Update a sponsor ' . PHP_EOL;
// echo ' 5-   Menu principal' . PHP_EOL;
// echo ' 0-   Exit' . PHP_EOL;