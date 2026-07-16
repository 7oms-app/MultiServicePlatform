<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_log.php';


try {


$provider_id=$_POST['provider_id'] ?? null;

$reason=$_POST['reason'] ?? "Blocked by admin";


$stmt=$db->prepare("

INSERT INTO provider_status

(provider_id,status,reason)

VALUES(?,?,?)

ON CONFLICT(provider_id)

DO UPDATE SET

status='blocked',
reason=excluded.reason

");


$stmt->execute([

$provider_id,
"blocked",
$reason

]);



adminLog(
$db,
1,
"block_provider",
$provider_id,
$reason
);



successResponse(

[],
"Provider blocked"

);



}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
