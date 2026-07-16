<?php

require "database.php";


echo "USERS\n";

$users = $db->query("SELECT * FROM users");

foreach($users as $user){

    print_r($user);

}


echo "\nSERVICES\n";

$services = $db->query("SELECT * FROM services");

foreach($services as $service){

    print_r($service);

}


?>
