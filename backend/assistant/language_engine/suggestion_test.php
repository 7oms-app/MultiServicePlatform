<?php

require_once
"suggestion_engine.php";


$engine =
new SuggestionEngine();



$result =
$engine->suggest(
"المبرد عندي لا يبرد"
);



print_r($result);


?>
