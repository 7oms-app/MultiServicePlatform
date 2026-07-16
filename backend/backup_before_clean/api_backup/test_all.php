<?php


echo "1) Database connection...\n";

require_once __DIR__ . "/../config/database.php";
echo "=== MultiServicePlatform API Test ===\n\n";
if ($db) {
    echo "OK - Database connected\n\n";
} else {
    echo "FAILED - Database\n\n";
}



echo "2) Tables check...\n";

$tables = $db->query(
    "SELECT name FROM sqlite_master WHERE type='table'"
)->fetchAll(PDO::FETCH_COLUMN);


foreach($tables as $table){

    echo " - ".$table."\n";

}


echo "\n3) Users count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

echo " users\n\n";



echo "4) Providers count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM providers"
)->fetchColumn();

echo " providers\n\n";



echo "5) Services count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM services"
)->fetchColumn();

echo " services\n\n";



echo "6) Bookings count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM bookings"
)->fetchColumn();

echo " bookings\n\n";



echo "7) Messages count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM messages"
)->fetchColumn();

echo " messages\n\n";



echo "8) Notifications count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM notifications"
)->fetchColumn();

echo " notifications\n\n";



echo "9) VIP subscriptions count...\n";

echo $db->query(
    "SELECT COUNT(*) FROM vip_subscriptions"
)->fetchColumn();

echo " VIP subscriptions\n\n";


echo "=== Test Finished ===\n";
