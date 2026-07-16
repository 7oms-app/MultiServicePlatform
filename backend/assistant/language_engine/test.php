<?php

require_once
"synonym_engine.php";


$engine =
new SynonymEngine();


$result =
$engine->findMeaning(
"المبرد عندي خربان"
);


print_r($result);

?>
