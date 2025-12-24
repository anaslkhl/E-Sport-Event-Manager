<?php

echo '--------------------------------' . PHP_EOL;
echo '********************************' . PHP_EOL;
echo 'hello world' . PHP_EOL;

include "../Entities/club.php";

$club = new Club();



echo 'ksdbchk' . PHP_EOL;

print_r($club->getAll());
// $club->create();

echo 'Course created successfully' . PHP_EOL;

