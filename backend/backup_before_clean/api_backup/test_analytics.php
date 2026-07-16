<?php

$_SERVER["HTTP_AUTHORIZATION"] =
"Bearer 40d1db08203b86e1549e15b416f31402d39124484097de95fe8b764f997d3f14";

$_POST["event_type"]="test_event";

$_POST["details"]="Analytics system test";

include "add_analytics_event.php";

?>
