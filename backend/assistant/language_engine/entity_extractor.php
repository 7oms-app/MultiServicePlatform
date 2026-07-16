<?php


class EntityExtractor {



public function extract($text){


$data = [

"service"=>null,

"location"=>null,

"time"=>null,

"urgency"=>"normal"

];



// الخدمات

$services = [

"كهربائي",

"سباك",

"مكيف",

"تنظيف",

"صيانة",

"نجار"

];


foreach($services as $service){

if(
stripos($text,$service)!==false
){

$data["service"]=$service;

}

}



// المواقع

$locations = [

"دمشق",

"حمص",

"حلب",

"اللاذقية"

];


foreach($locations as $location){

if(
stripos($text,$location)!==false
){

$data["location"]=$location;

}

}



// الوقت

if(
stripos($text,"غدا")!==false ||
stripos($text,"غدًا")!==false
){

$data["time"]="tomorrow";

}


if(
stripos($text,"مساء")!==false
){

$data["time"]="evening";

}



// الاستعجال

if(
stripos($text,"بسرعة")!==false ||
stripos($text,"ضروري")!==false
){

$data["urgency"]="high";

}



return $data;


}



}

?>
