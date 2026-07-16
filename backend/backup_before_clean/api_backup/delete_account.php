<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../config/auth.php";

header("Content-Type: application/json");


$user_id = checkAuth();


try {

    $db->beginTransaction();


    // حذف خدمات مقدم الخدمة
    $stmt = $db->prepare(
        "DELETE FROM services 
         WHERE provider_id IN 
         (SELECT id FROM providers WHERE user_id = ?)"
    );

    $stmt->execute([$user_id]);


    // حذف مقدم الخدمة
    $stmt = $db->prepare(
        "DELETE FROM providers WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف الحجوزات
    $stmt = $db->prepare(
        "DELETE FROM bookings 
         WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف الرسائل
    $stmt = $db->prepare(
        "DELETE FROM messages 
         WHERE sender_id = ? OR receiver_id = ?"
    );

    $stmt->execute([
        $user_id,
        $user_id
    ]);


    // حذف الإشعارات
    $stmt = $db->prepare(
        "DELETE FROM notifications WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف التقييمات
    $stmt = $db->prepare(
        "DELETE FROM reviews WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف VIP
    $stmt = $db->prepare(
        "DELETE FROM vip_subscriptions WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف التوكن
    $stmt = $db->prepare(
        "DELETE FROM tokens WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);


    // حذف المستخدم
    $stmt = $db->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $stmt->execute([$user_id]);


    $db->commit();


    echo json_encode([

        "success"=>true,
        "message"=>"Account deleted"

    ]);


} catch(Exception $e) {


    $db->rollBack();


    echo json_encode([

        "success"=>false,
        "message"=>$e->getMessage()

    ]);

}

?>	
