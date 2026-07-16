<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$data=[];



$data["total_revenue"]=$db->query("

SELECT COALESCE(SUM(amount),0)

FROM financial_transactions

")->fetchColumn();



$data["platform_profit"]=$db->query("

SELECT COALESCE(SUM(platform_fee),0)

FROM financial_transactions

")->fetchColumn();



$data["provider_earnings"]=$db->query("

SELECT COALESCE(SUM(provider_amount),0)

FROM financial_transactions

")->fetchColumn();



$data["transactions"]=$db->query("

SELECT COUNT(*)

FROM financial_transactions

")->fetchColumn();



$data["today_revenue"]=$db->query("

SELECT COALESCE(SUM(amount),0)

FROM financial_transactions

WHERE date(created_at)=date('now')

")->fetchColumn();



successResponse(

$data,

"Finance dashboard loaded"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
