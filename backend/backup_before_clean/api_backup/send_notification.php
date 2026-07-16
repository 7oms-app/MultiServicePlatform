<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


    $token = getBearerToken();


    if (!$token) {

        errorResponse(
            "Token required",
            401
        );

    }



    // جلب المستخدم من التوكن (المرسل)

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



    $userId = $_POST['user_id'] ?? null;

    $title = $_POST['title'] ?? null;

    $message = $_POST['message'] ?? null;



    if (!$userId || !$title || !$message) {

        errorResponse(
            "User, title and message required"
        );

    }



    // التأكد من وجود المستخدم

    $check = $db->prepare(
        "
        SELECT id

        FROM users

        WHERE id = :id

        LIMIT 1
        "
    );


    $check->execute([

        ":id" => $userId

    ]);



    if (!$check->fetch()) {

        errorResponse(
            "User not found",
            404
        );

    }



    $insert = $db->prepare(
        "
        INSERT INTO notifications
        (
            user_id,
            title,
            message
        )

        VALUES
        (
            :user_id,
            :title,
            :message
        )
        "
    );


    $insert->execute([

        ":user_id" => $userId,

        ":title" => $title,

        ":message" => $message

    ]);



    successResponse(

        [
            "notification_id" => $db->lastInsertId()
        ],

        "Notification sent"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
