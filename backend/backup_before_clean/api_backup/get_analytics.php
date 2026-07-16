<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {

$data=[];


$data["events"]=$db->query("
SELECT event_type,COUNT(*) total
FROM analytics_events
GROUP BY event_type
ORDER BY total DESC
")->fetchAll();


$data["today"]=$db->query("
SELECT COUNT(*) 
FROM analytics_events
WHERE date(created_at)=date('now')
")->fetchColumn();


successResponse(
    $data,
    "Analytics loaded"
);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
