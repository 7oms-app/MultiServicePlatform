<?php

require "database.php";

$row = $db->query(
"SELECT token FROM tokens ORDER BY id DESC LIMIT 1"
)->fetch(PDO::FETCH_ASSOC);

print_r($row);

?>
