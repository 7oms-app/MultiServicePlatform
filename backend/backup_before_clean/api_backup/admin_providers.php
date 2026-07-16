<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {


$stmt=$db->query("

SELECT

providers.id,
providers.profession,
providers.bio,

COALESCE(provider_status.status,'active') AS status

FROM providers

LEFT JOIN provider_status

ON providers.id=provider_status.provider_id

ORDER BY providers.id DESC

");


successResponse(
[
"providers"=>$stmt->fetchAll()
],
"Providers loaded"
);


}catch(Exception $e){

errorResponse($e->getMessage(),500);

}

?>
