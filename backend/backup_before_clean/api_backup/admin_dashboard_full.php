<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$data=[];


// الإحصائيات الأساسية

$data["overview"]=[

"users"=>$db->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn(),

"providers"=>$db->query(
"SELECT COUNT(*) FROM providers"
)->fetchColumn(),

"services"=>$db->query(
"SELECT COUNT(*) FROM services"
)->fetchColumn(),

"bookings"=>$db->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn(),

"reviews"=>$db->query(
"SELECT COUNT(*) FROM reviews"
)->fetchColumn()

];



// آخر الحجوزات

$data["latest_bookings"]=$db->query("

SELECT *

FROM bookings

ORDER BY id DESC

LIMIT 10

")->fetchAll();



// أفضل مقدمي الخدمة

$data["top_providers"]=$db->query("

SELECT

providers.id,

providers.profession,

COUNT(bookings.id) AS bookings

FROM providers

LEFT JOIN bookings

ON providers.id=bookings.provider_id

GROUP BY providers.id

ORDER BY bookings DESC

LIMIT 5

")->fetchAll();



// آخر نشاطات النظام

$data["activities"]=$db->query("

SELECT *

FROM admin_logs

ORDER BY id DESC

LIMIT 10

")->fetchAll();



// تنبيهات تلقائية

$alerts=[];


if(
$data["overview"]["providers"] < 10
){

$alerts[]="Need more providers";

}


if(
$data["overview"]["bookings"] < 20
){

$alerts[]="Bookings need growth";

}


$data["alerts"]=$alerts;



successResponse(

$data,

"Full admin dashboard loaded"

);



}catch(Exception $e){

errorResponse(
$e->getMessage(),
500
);

}

?>
