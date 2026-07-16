<?php

require "database.php";


$sql = "

CREATE TABLE IF NOT EXISTS bookings (

    id INTEGER PRIMARY KEY AUTOINCREMENT,

    user_id INTEGER NOT NULL,

    provider_id INTEGER NOT NULL,

    service_id INTEGER NOT NULL,

    booking_date TEXT,

    status TEXT DEFAULT 'pending',

    note TEXT,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(user_id) REFERENCES users(id),

    FOREIGN KEY(provider_id) REFERENCES providers(id),

    FOREIGN KEY(service_id) REFERENCES services(id)

)

";


$db->exec($sql);


echo "Bookings table created successfully";


?>
