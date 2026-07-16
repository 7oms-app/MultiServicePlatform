<?php

require_once __DIR__ .
"/../context/user_context.php";
require_once __DIR__ .
"/../language_engine/synonym_engine.php";

require_once __DIR__ .
"/../language_engine/intent_detector.php";

require_once __DIR__ .
"/../language_engine/entity_extractor.php";

require_once __DIR__ .
"/../language_engine/response_generator.php";



class AssistantBrain {


private $synonym;
private $intent;
private $entity;
private $response;



public function __construct(){


$this->synonym =
new SynonymEngine();


$this->intent =
new IntentDetector();


$this->entity =
new EntityExtractor();


$this->response =
new ResponseGenerator();

}
public function think($message, $user){
$userContext =
new UserContext($user);

// فهم الكلمات
$meaning =
$this->synonym->findMeaning(
$message
);


// معرفة النية
$intent =
$this->intent->detect(
$message
);


// استخراج التفاصيل
$entities =
$this->entity->extract(
$message
);



// دمج المعلومات

$data = array_merge(
$intent,
$entities
);



// إنشاء الرد

$reply =
$this->response->generate(
$data
);

return [

"user" => [

"name" =>
$userContext->getName(),

"location" =>
$userContext->getLocation(),

"role" =>
$userContext->getRole()

],


"message"=>$message,

"meaning"=>$meaning,

"data"=>$data,

"reply"=>$reply

];
