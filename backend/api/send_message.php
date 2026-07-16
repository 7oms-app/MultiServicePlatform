<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {

    require_once __DIR__.'/analytics_helper.php';

    logAnalytics($db,$user,"message_sent","message");


    $token = getBearerToken();


    if (!$token) {

        errorResponse(
            "Token required",
            401
        );

    }



    // جلب المستخدم من التوكن

    $stmt = $db->prepare(
        "
        SELECT user_id

        FROM tokens

        WHERE token = :token

        LIMIT 1
        "
    );


    $stmt->execute([

        ":token" => $token

    ]);


    $session = $stmt->fetch();



    if (!$session) {

        errorResponse(
            "Invalid token",
            401
        );

    }



    $senderId = $session['user_id'];



    $receiverId = $_POST['receiver_id'] ?? null;

    $message = $_POST['message'] ?? null;



    if (!$receiverId || !$message) {

        errorResponse(
            "Receiver and message required"
        );

    }



    // التأكد من وجود المستقبل

    $check = $db->prepare(
        "
        SELECT id

        FROM users

        WHERE id = :id

        LIMIT 1
        "
    );


    $check->execute([

        ":id" => $receiverId

    ]);



    if (!$check->fetch()) {

        errorResponse(
            "Receiver not found",
            404
        );

    }



    $insert = $db->prepare(
        "
        INSERT INTO messages
        (
            sender_id,
            receiver_id,
            message
        )

        VALUES
        (
            :sender_id,
            :receiver_id,
            :message
        )
        "
    );


    $insert->execute([

        ":sender_id" => $senderId,

        ":receiver_id" => $receiverId,

        ":message" => $message

    ]);



    successResponse(

        [
            "message_id" => $db->lastInsertId()
        ],

        "Message sent"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
