<?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS categories (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    name TEXT NOT NULL,

    icon TEXT,

    description TEXT,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP

)

";


$db->exec($sql);


echo "Categories table created successfully";


?>
