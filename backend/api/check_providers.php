<?php

require "database.php";

$data = $db->query("SELECT * FROM providers")
->fetchAll(PDO::FETCH_ASSOC);

print_r($data);

?>
