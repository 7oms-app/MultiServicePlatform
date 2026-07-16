<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();


try {


$stmt=$db->query("

SELECT

event_type,

COUNT(*) total


FROM analytics_events


GROUP BY event_type


ORDER BY total DESC

");


successResponse(

[
"behavior"=>$stmt->fetchAll()
],

"User behavior loaded"

);



}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
