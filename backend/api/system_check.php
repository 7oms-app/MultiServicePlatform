<?php

require_once __DIR__ . '/../config/bootstrap.php';

echo "=== MultiServicePlatform System Check ===\n\n";


echo "1) Database Connection...\n";

try {

$db->query("SELECT 1");

echo "OK Database connected\n\n";

} catch(Exception $e){

echo "FAILED Database\n";
exit;

}



echo "2) Tables...\n";

$tables=[
"users",
"providers",
"services",
"bookings",
"reviews",
"messages",
"notifications",
"vip_subscriptions",
"favorites",
"provider_followers",
"analytics_events",
"admin_logs",
"reports",
"financial_transactions"
];


foreach($tables as $table){

$stmt=$db->query(
"SELECT name FROM sqlite_master WHERE type='table' AND name='$table'"
);

if($stmt->fetch()){

echo "OK $table\n";

}else{

echo "MISSING $table\n";

}

}



echo "\n3) Statistics...\n";


$stats=[

"Users"=>"users",

"Providers"=>"providers",

"Services"=>"services",

"Bookings"=>"bookings",

"Reviews"=>"reviews",

"Messages"=>"messages"

];


foreach($stats as $name=>$table){

$count=$db->query(
"SELECT COUNT(*) FROM $table"
)->fetchColumn();

echo "$name : $count\n";

}



echo "\n4) Analytics...\n";

$count=$db->query(
"SELECT COUNT(*) FROM analytics_events"
)->fetchColumn();

echo "Events : $count\n";



echo "\n5) Finance...\n";

$count=$db->query(
"SELECT COUNT(*) FROM financial_transactions"
)->fetchColumn();

echo "Transactions : $count\n";



echo "\n=== CHECK COMPLETE ===\n";


?>
