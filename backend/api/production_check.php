<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

echo "=== Production Check ===\n";

$checks = [

"users",
"providers",
"services",
"bookings",
"reviews",
"messages",
"notifications",
"favorites",
"provider_followers",
"analytics_events",
"admin_logs",
"reports",
"financial_transactions"

];

foreach($checks as $table){

$stmt=$db->query(
"SELECT COUNT(*) FROM $table"
);

$count=$stmt->fetchColumn();

echo "OK $table : $count\n";

}


echo "\nDatabase OK\n";


echo "\nFiles:\n";

echo "API files : ";

echo count(glob(__DIR__."/*.php"));

echo "\n";


echo "\n=== READY ===\n";


}catch(Exception $e){

echo $e->getMessage();

}

?>
