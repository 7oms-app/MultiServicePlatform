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


    $userId = $session['user_id'];



    // البيانات

    $input = jsonInput();


    $location = $input['location'] ?? post('location');
    $profession = $input['profession'] ?? post('profession');
    $bio = $input['bio'] ?? post('bio');



    if (!$profession) {

        errorResponse(
            "Profession is required"
        );

    }



    // منع تكرار مقدم الخدمة

    $check = $db->prepare(
        "
        SELECT id

        FROM providers

        WHERE user_id = :user_id

        LIMIT 1
        "
    );


    $check->execute([

        ":user_id" => $userId

    ]);



    if ($check->fetch()) {

        errorResponse(
            "Provider already exists",
            409
        );

    }



    // إنشاء مقدم الخدمة

    $insert = $db->prepare(
        "
        INSERT INTO providers
        (
            user_id,
            location,
            profession,
            bio
        )

        VALUES
        (
            :user_id,
            :location,
            :profession,
            :bio
        )
        "
    );



    $insert->execute([

        ":user_id" => $userId,

        ":location" => $location,

        ":profession" => $profession,

        ":bio" => $bio

    ]);



    successResponse(

        [
            "provider_id" => $db->lastInsertId()
        ],

        "Provider registered"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
