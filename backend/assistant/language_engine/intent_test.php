<?php

require_once
"intent_detector.php";


$engine =
new IntentDetector();


$result =
$engine->detect(
"المكيف عندي خربان وما يبرد"
);



print_r($result);


?>
