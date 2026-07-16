<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {


$stmt=$db->query("

SELECT

services.name,

COUNT(bookings.id) total_orders

FROM services

LEFT JOIN bookings

ON services.id = bookings.service_id

GROUP BY services.id

ORDER BY total_orders DESC

");


successResponse(

[

"services"=>$stmt->fetchAll()

],

"Service analytics loaded"

);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
