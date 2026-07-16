<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


    $token = getBearerToken();


    if (!$token) {

        errorResponse("Token required",401);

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

        errorResponse("Invalid token",401);

    }



    $userId=$session['user_id'];



    $otherUser = $_GET['user_id'] ?? post('user_id');



    if(!$otherUser){

        errorResponse(
            "User id required"
        );

    }



    $messages=$db->prepare(
        "
        SELECT

            messages.id,

            messages.message,

            messages.created_at,

            users.name AS sender_name


        FROM messages


        JOIN users

        ON messages.sender_id = users.id


        WHERE

        (messages.sender_id = :me AND messages.receiver_id = :other)

        OR

        (messages.sender_id = :other2 AND messages.receiver_id = :me2)


        ORDER BY messages.id ASC
        "
    );


    $messages->execute([

        ":me"=>$userId,

        ":other"=>$otherUser,

        ":other2"=>$otherUser,

        ":me2"=>$userId

    ]);



    successResponse(

        [
            "messages"=>$messages->fetchAll()
        ],

        "Messages loaded"

    );



}catch(Exception $e){


    errorResponse(
        $e->getMessage(),
        500
    );

}
