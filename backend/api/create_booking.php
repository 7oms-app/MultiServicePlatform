<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {

    require_once __DIR__.'/analytics_helper.php';

    logAnalytics($db,$user ?? null,"booking_created","new booking");


    $token = getBearerToken();


    if (!$token) {

        errorResponse(
            "Token required",
            401
        );

    }



    // جلب المستخدم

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



    $input = jsonInput();



    $serviceId = $input['service_id'] ?? post('service_id');

    $providerId = $input['provider_id'] ?? post('provider_id');

    $date = $input['booking_date'] ?? post('booking_date');



    if (!$serviceId || !$providerId) {

        errorResponse(
            "Service and provider required"
        );

    }



    // التأكد من الخدمة

    $service = $db->prepare(
        "
        SELECT id

        FROM services

        WHERE id = :id

        AND provider_id = :provider_id

        LIMIT 1
        "
    );


    $service->execute([

        ":id" => $serviceId,

        ":provider_id" => $providerId

    ]);



    if (!$service->fetch()) {

        errorResponse(
            "Service not found",
            404
        );

    }



    $insert = $db->prepare(
        "
        INSERT INTO bookings
        (
            user_id,
            provider_id,
            service_id,
            booking_date,
            status
        )

        VALUES
        (
            :user_id,
            :provider_id,
            :service_id,
            :booking_date,
            :status
        )
        "
    );


    $insert->execute([

        ":user_id" => $userId,

        ":provider_id" => $providerId,

        ":service_id" => $serviceId,

        ":booking_date" => $date,

        ":status" => "pending"

    ]);



    successResponse(

        [
            "booking_id" => $db->lastInsertId()
        ],

        "Booking created"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
