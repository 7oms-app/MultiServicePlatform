<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


$reports=$db->query("

SELECT *

FROM reports

ORDER BY id DESC

LIMIT 50

")->fetchAll();



successResponse(

[
"reports"=>$reports
],

"Reports loaded"

);



}catch(Exception $e){


errorResponse(
$e->getMessage(),
500
);


}

?>
