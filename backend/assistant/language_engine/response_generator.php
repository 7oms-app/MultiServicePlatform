<?php


class ResponseGenerator {



public function generate($data){


$response = "";



// إذا كان هناك طلب خدمة

if(
isset($data["service"]) &&
$data["service"] != null
){


$response .=
"فهمت أنك تحتاج إلى خدمة "
.$data["service"];


}



// إضافة الموقع

if(
isset($data["location"]) &&
$data["location"] != null
){


$response .=
" في "
.$data["location"];


}



// إضافة الوقت

if(
isset($data["time"]) &&
$data["time"] != null
){


if($data["time"]=="tomorrow"){

$response .=
" غداً";

}


if($data["time"]=="evening"){

$response .=
" مساءً";

}


}



// إضافة الاستعجال

if(
isset($data["urgency"]) &&
$data["urgency"]=="high"
){

$response .=
". سأبحث عن خيار سريع ومتاح";

}



$response .= ".";


return $response;


}



}

?>
