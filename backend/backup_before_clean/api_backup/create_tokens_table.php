<?php

require "database.php";


try {


    $db->exec("

    CREATE TABLE IF NOT EXISTS tokens (

        id INTEGER PRIMARY KEY AUTOINCREMENT,

        user_id INTEGER NOT NULL,

        token TEXT NOT NULL UNIQUE,

        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

        expires_at DATETIME NOT NULL,

        FOREIGN KEY(user_id) REFERENCES users(id)

    )

    ");



    echo "Tokens table created successfully";


} catch(Exception $e) {


    echo $e->getMessage();


}


?>
