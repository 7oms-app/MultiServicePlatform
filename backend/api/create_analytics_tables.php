<?php

require "database.php";

$db->exec("

CREATE TABLE IF NOT EXISTS analytics_events (

id INTEGER PRIMARY KEY AUTOINCREMENT,

user_id INTEGER,

event_type TEXT,

details TEXT,

created_at DATETIME DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE IF NOT EXISTS analytics_daily (

id INTEGER PRIMARY KEY AUTOINCREMENT,

date TEXT UNIQUE,

users_count INTEGER DEFAULT 0,

providers_count INTEGER DEFAULT 0,

bookings_count INTEGER DEFAULT 0,

revenue REAL DEFAULT 0

);


CREATE TABLE IF NOT EXISTS provider_metrics (

id INTEGER PRIMARY KEY AUTOINCREMENT,

provider_id INTEGER UNIQUE,

views INTEGER DEFAULT 0,

bookings INTEGER DEFAULT 0,

completed INTEGER DEFAULT 0,

rating REAL DEFAULT 0,

success_rate REAL DEFAULT 0

);

");

echo "Analytics tables created\n";

?>
