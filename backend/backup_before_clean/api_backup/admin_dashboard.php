<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {


$data=[];


$data["users"]=$db->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn();


$data["providers"]=$db->query(
"SELECT COUNT(*) FROM providers"
)->fetchColumn();


$data["services"]=$db->query(
"SELECT COUNT(*) FROM services"
)->fetchColumn();


$data["bookings"]=$db->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn();


$data["reviews"]=$db->query(
"SELECT COUNT(*) FROM reviews"
)->fetchColumn();


successResponse(

$data,

"Admin analytics loaded"

);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
