<?php

require_once "user_context.php";


$user = [

"name"=>"أحمد",

"location"=>"حمص",

"role"=>"user"

];


$context = new UserContext($user);


echo "الاسم: ";
echo $context->getName();

echo "\n";


echo "الموقع: ";
echo $context->getLocation();

echo "\n";


echo "نوع الحساب: ";
echo $context->getRole();


?>
