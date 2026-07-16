<?php

require_once __DIR__."/synonym_engine.php";


class SuggestionEngine {


private $synonym;



public function __construct(){

$this->synonym =
new SynonymEngine();

}



public function suggest($text){


$meanings =
$this->synonym->findMeaning($text);



if(count($meanings) > 0){

return [

"found" => true,

"message" =>
"هل تقصد خدمة ".$meanings[0]."؟",

"keyword" =>
$meanings[0]

];

}



return [

"found"=>false,

"message"=>
"لم أفهم طلبك بالكامل، هل يمكنك التوضيح؟"

];


}



}

?>
