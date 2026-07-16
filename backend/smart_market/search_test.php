<?php

require_once
"engine/service_matcher.php";


$matcher =
new ServiceMatcher();


$result =
$matcher->search(
"Internet");



foreach($result as $service){

echo
$service["name"]
."\n";

}

?>
