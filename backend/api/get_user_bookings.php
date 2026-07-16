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



    $bookings = $db->prepare(
        "
        SELECT

            bookings.id,

            bookings.booking_date,

            bookings.status,

            users.name AS provider_name,

            services.name AS service_name


        FROM bookings


        JOIN providers

        ON bookings.provider_id = providers.id


        JOIN users

        ON providers.user_id = users.id


        JOIN services

        ON bookings.service_id = services.id


        WHERE bookings.user_id = :user_id


        ORDER BY bookings.id DESC
        "
    );



    $bookings->execute([

        ":user_id" => $userId

    ]);



    successResponse(

        [

            "bookings" => $bookings->fetchAll()

        ],

        "User bookings loaded"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
