<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$db->exec("DELETE FROM system_alerts WHERE status='new'");



// عدد المزودين

$providers=$db->query(
"SELECT COUNT(*) FROM providers"
)->fetchColumn();


if($providers < 10){


$stmt=$db->prepare("

INSERT INTO system_alerts

(type,level,message)

VALUES(?,?,?)

");


$stmt->execute([

"providers",

"warning",

"عدد مقدمي الخدمة منخفض"

]);


}




// تقييمات منخفضة

$stmt=$db->query("

SELECT COUNT(*)

FROM reviews

WHERE rating <= 2

");


$badReviews=$stmt->fetchColumn();


if($badReviews > 0){


$stmt=$db->prepare("

INSERT INTO system_alerts

(type,level,message)

VALUES(?,?,?)

");


$stmt->execute([

"quality",

"danger",

"يوجد تقييمات منخفضة تحتاج مراجعة"

]);


}





// حجوزات

$bookings=$db->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn();



if($bookings < 20){


$stmt=$db->prepare("

INSERT INTO system_alerts

(type,level,message)

VALUES(?,?,?)

");


$stmt->execute([

"growth",

"info",

"الحجوزات تحتاج إلى زيادة"

]);


}




successResponse(

[],

"AI alerts generated"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}


?>
