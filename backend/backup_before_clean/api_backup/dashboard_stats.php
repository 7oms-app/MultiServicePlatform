<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {

$stmt=$db->query("

SELECT

(SELECT COUNT(*) FROM users) users,

(SELECT COUNT(*) FROM providers) providers,

(SELECT COUNT(*) FROM bookings) bookings

");


successResponse(

[

"stats"=>$stmt->fetch()

],

"Dashboard loaded"

);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
