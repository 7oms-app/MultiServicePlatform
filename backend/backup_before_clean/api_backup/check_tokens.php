<?php

require "database.php";

$result = $db->query("
SELECT name 
FROM sqlite_master 
WHERE type='table' 
AND name='tokens'
")->fetch(PDO::FETCH_ASSOC);


print_r($result);

?>
