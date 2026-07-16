<?php

require "database.php";


$db->exec("

CREATE TABLE IF NOT EXISTS admin_logs (

id INTEGER PRIMARY KEY AUTOINCREMENT,

admin_id INTEGER,

action TEXT,

target_type TEXT,

target_id INTEGER,

details TEXT,

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);

");


echo "Admin logs table created\n";

?>
