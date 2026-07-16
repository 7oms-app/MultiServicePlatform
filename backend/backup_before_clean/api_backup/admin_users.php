<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

$stmt=$db->query("

SELECT

users.id,
users.name,
users.email,

COALESCE(user_status.status,'active') AS status

FROM users

LEFT JOIN user_status

ON users.id=user_status.user_id

ORDER BY users.id DESC

");


successResponse(
[
"users"=>$stmt->fetchAll()
],
"Users loaded"
);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
