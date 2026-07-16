<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$user=checkAuth();


$provider_id=$_POST["provider_id"] ?? null;

$booking_id=$_POST["booking_id"] ?? null;

$amount=$_POST["amount"] ?? 0;


$fee=$amount * 0.10;

$providerAmount=$amount-$fee;



$stmt=$db->prepare("

INSERT INTO financial_transactions

(
user_id,
provider_id,
booking_id,
type,
amount,
platform_fee,
provider_amount
)

VALUES(?,?,?,?,?,?,?)

");


$stmt->execute([

$user,

$provider_id,

$booking_id,

"booking_payment",

$amount,

$fee,

$providerAmount

]);



successResponse(

[
"transaction_id"=>$db->lastInsertId(),
"platform_fee"=>$fee,
"provider_amount"=>$providerAmount
],

"Transaction created"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}


?>
