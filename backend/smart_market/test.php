<?php

require_once
"engine/market_engine.php";


$engine =
new MarketEngine();


$result =
$engine->analyze(
"أريد تنظيف المنزل"
);


foreach($result as $item){

echo 
$item->service
." - "
.$item->reason
."\n";

}

?>
