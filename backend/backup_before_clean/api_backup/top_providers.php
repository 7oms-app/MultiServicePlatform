<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/admin_auth.php';

checkAdmin();

try {


$stmt=$db->query("

SELECT

providers.id,

providers.profession,

COUNT(bookings.id) bookings,

AVG(reviews.rating) rating,

COUNT(DISTINCT provider_followers.id) followers


FROM providers


LEFT JOIN bookings

ON providers.id = bookings.provider_id


LEFT JOIN reviews

ON providers.id = reviews.provider_id


LEFT JOIN provider_followers

ON providers.id = provider_followers.provider_id


GROUP BY providers.id


ORDER BY bookings DESC, rating DESC


LIMIT 10

");



successResponse(

[
"top_providers"=>$stmt->fetchAll()
],

"Top providers loaded"

);



}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
