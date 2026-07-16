<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

$user = checkAuth();

$event = $_POST['event_type'] ?? null;

$details = $_POST['details'] ?? "";

$stmt=$db->prepare("

INSERT INTO analytics_events

(user_id,event_type,details)

VALUES(?,?,?)

");

$stmt->execute([

$user,

$event,

$details

]);


successResponse([], "Event recorded");


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
