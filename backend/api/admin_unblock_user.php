<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {


$user_id=$_POST['user_id'];


$stmt=$db->prepare("

UPDATE user_status

SET status='active'

WHERE user_id=?

");


$stmt->execute([
$user_id
]);


successResponse(
[],
"User activated"
);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
