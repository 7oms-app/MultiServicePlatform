<?php

require "database.php";


$db->exec("

CREATE TABLE IF NOT EXISTS reports (

id INTEGER PRIMARY KEY AUTOINCREMENT,

report_type TEXT,

period TEXT,

data TEXT,

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);

");


echo "Reports table created\n";

?>
