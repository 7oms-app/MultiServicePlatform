<?php

require_once
"response_generator.php";


$generator =
new ResponseGenerator();



$data = [

"service"=>"كهربائي",

"location"=>"دمشق",

"time"=>"evening",

"urgency"=>"high"

];


echo
$generator->generate($data);


?>
