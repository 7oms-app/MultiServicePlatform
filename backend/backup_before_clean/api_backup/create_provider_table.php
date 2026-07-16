<?php

require "database.php";

$sql = "

CREATE TABLE IF NOT EXISTS providers (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL,

    profession TEXT NOT NULL,

    description TEXT,

    experience_years INTEGER DEFAULT 0,

    address TEXT,

    work_hours TEXT,

    price_range TEXT,

    profile_image TEXT,

    cover_image TEXT,

    verified INTEGER DEFAULT 0,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id) REFERENCES users(id)

)

";

$db->exec($sql);

echo "Providers table created successfully";

?><?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS providers (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL,

    profession TEXT NOT NULL,

    description TEXT,

    experience_years INTEGER DEFAULT 0,

    address TEXT,

    work_hours TEXT,

    price_range TEXT,

    profile_image TEXT,

    cover_image TEXT,

    verified INTEGER DEFAULT 0,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id) REFERENCES users(id)

)

";


$db->exec($sql);


echo "Providers table created successfully";


?>
