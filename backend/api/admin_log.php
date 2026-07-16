<?php

function adminLog($db,$admin,$action,$target,$details=""){

$stmt=$db->prepare("

INSERT INTO admin_logs

(
admin_id,
action,
target,
details
)

VALUES(?,?,?,?)

");

$stmt->execute([

$admin,
$action,
$target,
$details

]);

}

?>
