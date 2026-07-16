<?php

require "database.php";

$db->exec("

CREATE TABLE IF NOT EXISTS admin_logs (

id INTEGER PRIMARY KEY AUTOINCREMENT,

admin_id INTEGER,

action TEXT,

target TEXT,

details TEXT,

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE IF NOT EXISTS user_status (

id INTEGER PRIMARY KEY AUTOINCREMENT,

user_id INTEGER UNIQUE,

status TEXT DEFAULT 'active',

reason TEXT

);


CREATE TABLE IF NOT EXISTS provider_status (

id INTEGER PRIMARY KEY AUTOINCREMENT,

provider_id INTEGER UNIQUE,

status TEXT DEFAULT 'active',

reason TEXT

);

");

echo "Admin tables created\n";

?>
