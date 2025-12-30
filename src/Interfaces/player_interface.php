<?php

require_once "./Entities/console.php";
require_once "./Entities/Player.php";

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
            $Player = new Player();
            $Players = $Player->getAll();
            foreach ($Players as $Player) {
                echo 'Id: ' . $Player['id'] . ' | Name: ' . $Player['pseudonyme'] . ' | role: ' . $Player['role'] . ' | Salaire: ' . $Player['salaire'] . "\n";
            }

            break;
        case '2':
            $pseudonyme = $console->input("Enter the pseudonyme of Player : ");
            $role = $console->input("Enter the role of Player : ");
            $salaire = $console->input("Enter the salaire of Player : ");
            $create_club = new Player();
            $create_club->create($pseudonyme, $role, $salaire);

            break;
        case '3':
            $player = new Player();
            $players = $player->getAll();
            foreach ($players as $Player) {
                echo 'Id: ' . $Player['id'] . ' | Name: ' . $Player['pseudonyme'] . ' | role: ' . $Player['role'] . ' | Salaire: ' . $Player['salaire'] . "\n";
            }
            $del_input = $console->input("Enter the ID of the Player you want to delete ");
            // echo $id . PHP_EOL;
            $player->delete($del_input);
                break;

        case '4':
            $player = new Player();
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
                $upd_salaire = $console->input("Enter the salaire to upfate the Player :");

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