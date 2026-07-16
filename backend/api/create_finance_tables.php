<?php

require "database.php";


$db->exec("

CREATE TABLE IF NOT EXISTS financial_transactions (

id INTEGER PRIMARY KEY AUTOINCREMENT,

user_id INTEGER,

provider_id INTEGER,

booking_id INTEGER,

type TEXT,

amount REAL DEFAULT 0,

platform_fee REAL DEFAULT 0,

provider_amount REAL DEFAULT 0,

status TEXT DEFAULT 'completed',

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE IF NOT EXISTS commissions (

id INTEGER PRIMARY KEY AUTOINCREMENT,

transaction_id INTEGER,

percentage REAL,

amount REAL,

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);

");


echo "Finance tables created\n";

?>
