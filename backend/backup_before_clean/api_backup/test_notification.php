<?php

$_POST["user_id"] = 1;

$_POST["title"] = "طلب جديد";

$_POST["message"] = "لديك طلب خدمة جديد من أحد العملاء";

$_POST["type"] = "booking";


include "send_notification.php";

?>
