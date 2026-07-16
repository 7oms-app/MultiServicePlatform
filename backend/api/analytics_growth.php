<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {


$data=[];


$data["daily_users"]=$db->query("
SELECT 
date(created_at) day,
COUNT(DISTINCT user_id) users
FROM analytics_events
GROUP BY day
ORDER BY day DESC
LIMIT 30
")->fetchAll();



$data["daily_events"]=$db->query("
SELECT
date(created_at) day,
COUNT(*) events
FROM analytics_events
GROUP BY day
ORDER BY day DESC
LIMIT 30
")->fetchAll();



successResponse(
    $data,
    "Growth analytics loaded"
);



}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
