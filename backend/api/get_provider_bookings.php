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



    // جلب رقم مقدم الخدمة

    $provider = $db->prepare(
        "
        SELECT id

        FROM providers

        WHERE user_id = :user_id

        LIMIT 1
        "
    );


    $provider->execute([

        ":user_id" => $userId

    ]);



    $providerData = $provider->fetch();



    if (!$providerData) {

        errorResponse(
            "Provider profile not found",
            404
        );

    }



    $providerId = $providerData['id'];



    // جلب الحجوزات

    $bookings = $db->prepare(
        "
        SELECT

            bookings.id,

            bookings.booking_date,

            bookings.status,

            users.name AS customer_name,

            services.name AS service_name


        FROM bookings


        JOIN users

        ON bookings.user_id = users.id


        JOIN services

        ON bookings.service_id = services.id


        WHERE bookings.provider_id = :provider_id


        ORDER BY bookings.id DESC
        "
    );



    $bookings->execute([

        ":provider_id" => $providerId

    ]);



    successResponse(

        [

            "bookings" => $bookings->fetchAll()

        ],

        "Provider bookings loaded"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
