<?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS services (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    provider_id INTEGER NOT NULL,

    category_id INTEGER,

    title TEXT NOT NULL,

    description TEXT,

    price_from REAL DEFAULT 0,

    price_to REAL DEFAULT 0,

    duration TEXT,

    service_area TEXT,

    images TEXT,

    available INTEGER DEFAULT 1,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(provider_id) REFERENCES providers(id),

    FOREIGN KEY(category_id) REFERENCES categories(id)

)

";


$db->exec($sql);


echo "Services table created successfully";


?>
