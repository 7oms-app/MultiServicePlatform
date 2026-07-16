<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$logs=$db->query("

SELECT *

FROM admin_logs

ORDER BY id DESC

LIMIT 100

")->fetchAll();



successResponse(

[
"logs"=>$logs
],

"Admin logs loaded"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
