<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$alerts=$db->query("

SELECT *

FROM system_alerts

ORDER BY id DESC

LIMIT 50

")->fetchAll();



successResponse(

[
"alerts"=>$alerts
],

"Alerts loaded"

);


}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
