<?php

require_once __DIR__ .
"/../models/recommendation.php";


class MarketEngine {


public function analyze($request){


$results=[];


// تنظيف المنزل
if(
strpos($request,"تنظيف") !== false
){

$results[] =
new Recommendation(
"شراء مواد تنظيف",
"مساعدة لإكمال الخدمة",
90
);


$results[] =
new Recommendation(
"خدمة صيانة منزلية",
"قد تحتاج صيانة بعد التنظيف",
70
);


}


// صيانة
if(
strpos($request,"صيانة") !== false
){

$results[] =
new Recommendation(
"قطع غيار",
"لتسريع إنجاز العمل",
85
);

}



return $results;


}


}


?>
