<?php


class IntentDetector {


public function detect($text){


$intent = "unknown";


$problem = "none";



/*
طلبات الصيانة
*/

if(
$this->containsAny(
$text,
[
"يصلح",
"تصليح",
"خربان",
"عطل",
"لا يعمل",
"مشكلة"
]
)
){

$intent = "maintenance";

}



/*
طلبات الحجز
*/

if(
$this->containsAny(
$text,
[
"احجز",
"اريد موعد",
"حجز"
]
)
){

$intent = "booking";

}



/*
مشاكل
*/

if(
$this->containsAny(
$text,
[
"لا يبرد",
"يسرب",
"صوت",
"لا يعمل"
]
)
){

$problem = "fault";

}



return [

"intent"=>$intent,

"problem"=>$problem

];


}




private function containsAny(
$text,
$words
){


foreach($words as $word){

if(
stripos($text,$word)!==false
){

return true;

}

}


return false;


}



}

?>
