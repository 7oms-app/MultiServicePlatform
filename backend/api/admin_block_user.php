<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {


$user_id=$_POST['user_id'] ?? null;

$reason=$_POST['reason'] ?? "Blocked by admin";


$stmt=$db->prepare("

INSERT INTO user_status
(user_id,status,reason)

VALUES(?,?,?)

ON CONFLICT(user_id)

DO UPDATE SET

status='blocked',
reason=excluded.reason

");


$stmt->execute([

$user_id,
"blocked",
$reason

]);


successResponse(
[],
"User blocked"
);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
