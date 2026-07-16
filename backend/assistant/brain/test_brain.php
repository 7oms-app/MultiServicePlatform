<?php

require_once "assistant_brain.php";


$brain =
new AssistantBrain();


$user = [

"name"=>"أحمد",

"location"=>"حمص",

"role"=>"user"

];


$result =
$brain->think(
"أريد كهربائي",
$user
);


print_r($result);

?>
