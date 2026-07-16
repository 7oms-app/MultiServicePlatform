<?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS subscriptions (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL,

    plan TEXT NOT NULL,

    start_date TEXT,

    end_date TEXT,

    status INTEGER DEFAULT 1,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP

)

";


$db->exec($sql);


echo "Subscriptions table created successfully";


?>
