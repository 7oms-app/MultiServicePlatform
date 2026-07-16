<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$type=$_GET["type"] ?? "daily";



$report=[];



// المستخدمين

$report["users"]=$db->query("

SELECT COUNT(*)

FROM users

")->fetchColumn();



// مقدمي الخدمة

$report["providers"]=$db->query("

SELECT COUNT(*)

FROM providers

")->fetchColumn();



// الحجوزات

$report["bookings"]=$db->query("

SELECT COUNT(*)

FROM bookings

")->fetchColumn();



// التقييمات

$report["rating"]=$db->query("

SELECT AVG(rating)

FROM reviews

")->fetchColumn();




// الخدمات الأكثر طلبا

$report["top_services"]=$db->query("

SELECT

services.name,

COUNT(bookings.id) orders

FROM services

LEFT JOIN bookings

ON services.id=bookings.service_id

GROUP BY services.id

ORDER BY orders DESC

LIMIT 5

")->fetchAll();



$stmt=$db->prepare("

INSERT INTO reports

(
report_type,
period,
data
)

VALUES(?,?,?)

");



$stmt->execute([

$type,

date("Y-m-d"),

json_encode($report)

]);




successResponse(

$report,

"Report generated"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
