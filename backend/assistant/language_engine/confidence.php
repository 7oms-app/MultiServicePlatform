<?php


class Confidence {


public function calculate(
$text,
$keyword
){


$score = 0;



if(
stripos($text,$keyword)!==false
){

$score += 90;

}



if(strlen($text)>20){

$score += 5;

}



if($score>100){

$score=100;

}



return $score;


}



}

?>
