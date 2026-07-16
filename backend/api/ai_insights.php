<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {


$insights=[];


$users=$db->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn();


$providers=$db->query(
"SELECT COUNT(*) FROM providers"
)->fetchColumn();


$bookings=$db->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn();



if($providers < 10){

    $insights[]="Need more service providers";

}



if($bookings > ($providers * 5)){

    $insights[]="Demand is higher than available providers";

}



if(empty($insights)){

    $insights[]="System performance is stable";

}



successResponse(

[
    "insights"=>$insights,

    "metrics"=>[
        "users"=>$users,
        "providers"=>$providers,
        "bookings"=>$bookings
    ]
],

"AI insights generated"

);



}catch(Exception $e){


errorResponse(
    $e->getMessage(),
    500
);


}

?>
