<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {


$user_id = 1;


/* إنشاء دور admin إذا لم يكن موجود */

$db->exec("
INSERT INTO roles(name)
SELECT 'admin'
WHERE NOT EXISTS(
    SELECT 1 FROM roles WHERE name='admin'
)
");



$stmt=$db->prepare("
SELECT id 
FROM roles 
WHERE name='admin'
");

$stmt->execute();

$role_id=$stmt->fetchColumn();



$stmt=$db->prepare("
INSERT INTO user_roles
(
user_id,
role_id
)

VALUES(?,?)
");

$stmt->execute([
$user_id,
$role_id
]);


successResponse(
[],
"User promoted to admin"
);


}catch(Exception $e){

errorResponse(
$e->getMessage(),
500
);

}

?>
