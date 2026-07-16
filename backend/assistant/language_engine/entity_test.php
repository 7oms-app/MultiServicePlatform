<?php

require_once
"entity_extractor.php";


$engine =
new EntityExtractor();



$result =
$engine->extract(
"أريد كهربائي في دمشق غدا مساء بسرعة"
);



print_r($result);


?>
