<?php

require_once "./Entities/club.php";

do {
    echo '********************************' . PHP_EOL;
    echo '-------  Club management   ------' . PHP_EOL;
    echo '********************************' . PHP_EOL;
    echo ' 1-   Show club table' . PHP_EOL;
    echo ' 2-   create a club ' . PHP_EOL;
    echo ' 3-   Delete a club' . PHP_EOL;
    echo ' 4-   Update a club ' . PHP_EOL;
    echo ' 5-   Menu principal' . PHP_EOL;
    echo ' 0-   Exit' . PHP_EOL;



    $console = new Console();
    $choices_input = $console->input("enter your choice");

    switch ($choices_input) {
        case '1':
            $club = new Club();
            $clubs = $club->getALLClubs();
            foreach ($clubs as $club) {
                echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
            }

            break;
        case '2':
            $name_input = $console->input("Enter the name of club : ");
            $ville_input = $console->input("Enter the city of club : ");
            $create_club = new Club();
            $create_club->createClub($name_input, $ville_input);

            break;

        case '3':
            $del_club = new Club();
            $clubs = $del_club->getALLClubs();
            foreach ($clubs as $club) {
                echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
            }
            $id_input = $console->input("Enter ID of the club you want to delete : ");
            $del_club->deleteClub($id_input);
            break;

        case '4':
            $upd_club = new Club();
            $clubs = $upd_club->getALLClubs();
            foreach ($clubs as $club) {
                echo 'Id: ' . $club['id'] . ' | Name: ' . $club['name'] . ' | Ville: ' . $club['ville'] . "\n";
            }
            $upd_id = $console->input("Enter the ID of the club you want to upfate :");
            $upd_name = $console->input("Enter the name to update the club :");
            $upd_ville = $console->input("Enter the city to upfate the club :");

            $upd_club->updateClub($upd_id, $upd_name, $upd_ville);

        default:
            break;
    }
} while ($choices_input != 5);