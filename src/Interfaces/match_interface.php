<?php

    require_once "./Entities/matchs.php";
    require_once "./Entities/console.php";

do {
    echo '********************************' . PHP_EOL;
    echo '-------  Club management   ------' . PHP_EOL;
    echo '********************************' . PHP_EOL;
    echo ' 1-   Show Matchs' . PHP_EOL;
    echo ' 2-   create a club ' . PHP_EOL;
    echo ' 3-   Delete a club' . PHP_EOL;
    echo ' 4-   Update a club ' . PHP_EOL;
    echo ' 5-   Menu principal' . PHP_EOL;
    echo ' 0-   Exit' . PHP_EOL;


    $console = new Console();
    $choices_input = $console->input("enter your choice");
    $Matchs = new Matchs();

    switch($choices_input)
    {
        case '1':
            $matchs = $Matchs->getAll();
            if(!$matchs){
                echo PHP_EOL . 'There is no available matchs !!'. PHP_EOL; 
            }
            foreach($matchs as $match)
            {
                echo 'Id: ' . $match['id'] . ' | title: ' . $match['title'] . ' | team_a: ' . $match['team_a'] . '  VS  ' .  ' | team_b: ' . $match['team_b'] .
                ' | score_a: ' . $match['score_a'] . ' | score_b: ' . $match['score_b'] . ' | tournoi_id: ' . $match['tournoi_id'] . "\n";

            }
            break;

            default:
                break;

    }

}while($choices_input != 0);