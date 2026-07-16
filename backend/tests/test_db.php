<?php

require_once "../config/database.php";

$result = $db->query("SELECT * FROM users");

print_r($result->fetchAll(PDO::FETCH_ASSOC));

?>
