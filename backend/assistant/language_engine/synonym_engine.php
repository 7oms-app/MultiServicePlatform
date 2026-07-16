<?php


class SynonymEngine {


private $words;



public function __construct(){

$this->words =
require __DIR__."/data/services_words.php";

}




public function findMeaning($text){


$result=[];


foreach($this->words as $key=>$data){


if(
stripos($text,$key)!==false
){

$result[]=$key;

continue;

}



foreach(
$data["synonyms"] as $word
){

if(
stripos($text,$word)!==false
){

$result[]=$key;

break;

}

}


}



return $result;


}



}

?>
