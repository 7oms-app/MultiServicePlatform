<?php

require "database.php";


// حذف الخدمات المكررة والإبقاء على أول خدمة

$db->exec("

DELETE FROM services

WHERE id NOT IN (

SELECT MIN(id)

FROM services

GROUP BY title, provider_id

)

");


echo "Duplicate services removed successfully";


?>
