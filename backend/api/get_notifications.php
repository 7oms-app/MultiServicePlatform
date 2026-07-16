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



    $stmt = $db->prepare(
        "
        SELECT user_id

        FROM tokens

        WHERE token = :token

        LIMIT 1
        "
    );


    $stmt->execute([

        ":token"=>$token

    ]);


    $session=$stmt->fetch();



    if(!$session){

        errorResponse(
            "Invalid token",
            401
        );

    }



    $userId=$session['user_id'];



    $notifications=$db->prepare(
        "
        SELECT

            id,

            title,

            message,

            is_read,

            created_at


        FROM notifications


        WHERE user_id = :user_id


        ORDER BY id DESC
        "
    );



    $notifications->execute([

        ":user_id"=>$userId

    ]);



    successResponse(

        [
            "notifications"=>$notifications->fetchAll()
        ],

        "Notifications loaded"

    );



}catch(Exception $e){


    errorResponse(
        $e->getMessage(),
        500
    );

}
