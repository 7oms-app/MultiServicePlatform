<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$data=[];



$data["users_growth"]=$db->query("

SELECT

date(created_at) AS day,

COUNT(*) AS total

FROM users

WHERE created_at >= date('now','-30 day')

GROUP BY day

ORDER BY day ASC

")->fetchAll();



$data["bookings_growth"]=$db->query("

SELECT

date(created_at) AS day,

COUNT(*) AS total

FROM bookings

WHERE created_at >= date('now','-30 day')

GROUP BY day

ORDER BY day ASC

")->fetchAll();



$data["top_services"]=$db->query("

SELECT

services.name,

COUNT(bookings.id) AS orders

FROM services

LEFT JOIN bookings

ON services.id = bookings.service_id

GROUP BY services.id

ORDER BY orders DESC

LIMIT 10

")->fetchAll();



$data["top_categories"]=$db->query("

SELECT

categories.name,

COUNT(services.id) AS services

FROM categories

LEFT JOIN services

ON categories.id = services.category_id

GROUP BY categories.id

ORDER BY services DESC

")->fetchAll();



successResponse(

$data,

"Admin reports loaded"

);



}catch(Exception $e){

errorResponse(
$e->getMessage(),
500
);

}

?>
