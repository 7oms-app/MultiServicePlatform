<?php

require "database.php";

$sql = "
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    phone TEXT UNIQUE NOT NULL,
    email TEXT,
    password TEXT NOT NULL,
    account_type TEXT NOT NULL,
    profile_image TEXT,
    city TEXT,
    address TEXT,
    bio TEXT,
    is_verified INTEGER DEFAULT 0,
    vip_status INTEGER DEFAULT 0,
    rating REAL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)
";

$db->exec($sql);

echo "Users table created successfully";

?>

