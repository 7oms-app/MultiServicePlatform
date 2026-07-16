<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

$user=checkAuth();

$provider_id=$_POST["provider_id"] ?? null;


if(!$provider_id){
    errorResponse("Provider id required");
}



$check=$db->prepare("
SELECT id FROM favorites
WHERE user_id=? AND provider_id=?
");

$check->execute([
$user,
$provider_id
]);


if($check->fetch()){

successResponse(
[],
"Already in favorites"
);

}



$stmt=$db->prepare("
INSERT INTO favorites
(user_id,provider_id)
VALUES(?,?)
");


$stmt->execute([
$user,
$provider_id
]);


successResponse(
[],
"Provider added to favorites"
);


}catch(Exception $e){

errorResponse(
$e->getMessage(),
500
);

}

?>
