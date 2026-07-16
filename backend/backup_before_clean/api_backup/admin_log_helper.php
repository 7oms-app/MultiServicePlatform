<?php


function adminLog(
$db,
$admin,
$action,
$type="",
$id=null,
$details=""
){

$stmt=$db->prepare("

INSERT INTO admin_logs

(
admin_id,
action,
target_type,
target_id,
details
)

VALUES(?,?,?,?,?)

");


$stmt->execute([

$admin,

$action,

$type,

$id,

$details

]);


}


?>
