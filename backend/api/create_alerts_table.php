<?php

require "database.php";


$db->exec("

CREATE TABLE IF NOT EXISTS system_alerts (

id INTEGER PRIMARY KEY AUTOINCREMENT,

type TEXT,

level TEXT,

message TEXT,

status TEXT DEFAULT 'new',

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);

");


echo "Alerts table created\n";

?>
