<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $data = [];


    $data["new_users_today"] = $db->query("
        SELECT COUNT(*)
        FROM users
        WHERE date(created_at)=date('now')
    ")->fetchColumn();


    $data["new_bookings_today"] = $db->query("
        SELECT COUNT(*)
        FROM bookings
        WHERE date(created_at)=date('now')
    ")->fetchColumn();


    $data["average_rating"] = $db->query("
        SELECT COALESCE(AVG(rating),0)
        FROM reviews
    ")->fetchColumn();


    // التحقق من وجود جدول user_status قبل القراءة
    $tables = $db->query("
        SELECT name 
        FROM sqlite_master 
        WHERE type='table'
    ")->fetchAll(PDO::FETCH_COLUMN);


    if(in_array("user_status",$tables)){

        $data["blocked_users"] = $db->query("
            SELECT COUNT(*)
            FROM user_status
            WHERE status='blocked'
        ")->fetchColumn();

    }else{

        $data["blocked_users"] = 0;

    }



    if(in_array("provider_status",$tables)){

        $data["blocked_providers"] = $db->query("
            SELECT COUNT(*)
            FROM provider_status
            WHERE status='blocked'
        ")->fetchColumn();

    }else{

        $data["blocked_providers"] = 0;

    }



    if(in_array("transactions",$tables)){

        $data["total_revenue"] = $db->query("
            SELECT COALESCE(SUM(amount),0)
            FROM transactions
        ")->fetchColumn();

    }else{

        $data["total_revenue"] = 0;

    }



    successResponse(
        $data,
        "Advanced statistics loaded"
    );


}catch(Exception $e){

    errorResponse(
        $e->getMessage(),
        500
    );

}

?>
