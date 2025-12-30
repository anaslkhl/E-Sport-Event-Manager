<?php

require "./Entities/console.php";

while (1) {
    echo '********************************' . PHP_EOL;
    echo '-------  Menu management  ------' . PHP_EOL;
    echo '********************************' . PHP_EOL;
    echo '` 1-   Club management' . PHP_EOL;
    echo '` 2-   Tournoi management' . PHP_EOL;
    echo '` 3-   team management' . PHP_EOL;
    echo '` 4-   players management ' . PHP_EOL;
    echo '` 5-   Match management' . PHP_EOL;
    echo '` 6-   Sponsor management' . PHP_EOL;
    echo '` 0-   Exit' . PHP_EOL;

    $console = new Console();
    $choices_input = $console->input("enter your choice");


    switch ($choices_input) {
        case '0':
            return;
        case '1':
            include "./Interfaces/club_interface.php";
            break;
        case '2':
            include "./Interfaces/tournoi_interface.php";
            break;
        case '3':
            include "./Interfaces/team_interface.php";
            break;
        case '4':
            include "./Interfaces/player_interface.php";
            break;
        case '5':
            include "./Interfaces/match_interface.php";
            break;
        case '6':
            include "./Interfaces/sponsor_interface.php";
    }
}
