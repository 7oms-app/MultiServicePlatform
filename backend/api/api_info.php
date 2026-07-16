<?php

header("Content-Type: application/json");

echo json_encode([

"project"=>"MultiServicePlatform",
"version"=>"1.0",
"status"=>"online",

"modules"=>[
"Authentication",
"Users",
"Providers",
"Services",
"Bookings",
"Reviews",
"Messages",
"Notifications",
"Favorites",
"Followers",
"Analytics",
"AI",
"Admin",
"Finance"
]

],JSON_PRETTY_PRINT);

?>
