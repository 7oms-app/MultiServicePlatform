<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$insights=[];



// المستخدمين

$users=$db->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn();


// مقدمي الخدمة

$providers=$db->query(
"SELECT COUNT(*) FROM providers"
)->fetchColumn();


// الحجوزات

$bookings=$db->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn();


// التقييم

$rating=$db->query(
"SELECT AVG(rating) FROM reviews"
)->fetchColumn();



if($providers < 10){

    $insights[]=[
        "type"=>"providers",
        "level"=>"warning",
        "message"=>"عدد مقدمي الخدمة قليل، ينصح بحملة جذب مزودين"
    ];

}



if($bookings < 20){

    $insights[]=[
        "type"=>"bookings",
        "level"=>"info",
        "message"=>"الحجوزات ما زالت في مرحلة النمو"
    ];

}



if($rating >= 4){

    $insights[]=[
        "type"=>"quality",
        "level"=>"success",
        "message"=>"جودة الخدمات ممتازة حسب تقييمات العملاء"
    ];

}




$top=$db->query("

SELECT

services.name,

COUNT(bookings.id) orders

FROM services

LEFT JOIN bookings

ON services.id=bookings.service_id

GROUP BY services.id

ORDER BY orders DESC

LIMIT 3

")->fetchAll();



successResponse(

[

"insights"=>$insights,

"metrics"=>[

"users"=>$users,

"providers"=>$providers,

"bookings"=>$bookings,

"average_rating"=>round($rating,2)

],

"top_services"=>$top

],

"AI business insights generated"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
