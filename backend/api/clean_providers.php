<?php

require "database.php";


// حذف مقدم الخدمة المكرر

$db->exec("

DELETE FROM providers

WHERE id = 2

");


echo "Duplicate provider removed successfully";

?>
