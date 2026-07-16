<?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS reviews (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL,

    provider_id INTEGER NOT NULL,

    rating INTEGER NOT NULL,

    comment TEXT,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id) REFERENCES users(id),

    FOREIGN KEY(provider_id) REFERENCES providers(id)

)

";


$db->exec($sql);


echo "Reviews table created successfully";


?>
