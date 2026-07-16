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



    $bookingId = $_POST['booking_id'] ?? null;
    $status = $_POST['status'] ?? null;



    if(!$bookingId || !$status){

        errorResponse(
            "Booking id and status required"
        );

    }



    $allowed = [
        "pending",
        "accepted",
        "rejected",
        "completed"
    ];



    if(!in_array($status,$allowed)){

        errorResponse(
            "Invalid status"
        );

    }



    // التأكد أن مقدم الخدمة يملك الحجز

    $check=$db->prepare(
        "
        SELECT bookings.id

        FROM bookings

        JOIN providers

        ON bookings.provider_id = providers.id

        WHERE bookings.id = :booking_id

        AND providers.user_id = :user_id

        LIMIT 1
        "
    );


    $check->execute([

        ":booking_id"=>$bookingId,

        ":user_id"=>$userId

    ]);



    if(!$check->fetch()){

        errorResponse(
            "Booking not found"
        );

    }



    $update=$db->prepare(
        "
        UPDATE bookings

        SET status=:status

        WHERE id=:id
        "
    );


    $update->execute([

        ":status"=>$status,

        ":id"=>$bookingId

    ]);



    successResponse(

        [
            "booking_id"=>$bookingId,
            "status"=>$status
        ],

        "Booking updated"

    );



}catch(Exception $e){


    errorResponse(
        $e->getMessage(),
        500
    );

}
