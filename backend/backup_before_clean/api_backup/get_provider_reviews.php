<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


    $providerId = $_GET['provider_id'] ?? post('provider_id');


    if (!$providerId) {

        errorResponse(
            "Provider id required"
        );

    }



    $stmt = $db->prepare(
        "
        SELECT

            reviews.id,

            reviews.rating,

            reviews.comment,

            users.name AS user_name


        FROM reviews


        JOIN users

        ON reviews.user_id = users.id


        WHERE reviews.provider_id = :provider_id


        ORDER BY reviews.id DESC
        "
    );


    $stmt->execute([

        ":provider_id" => $providerId

    ]);



    $reviews = $stmt->fetchAll();



    successResponse(

        [

            "reviews" => $reviews

        ],

        "Reviews loaded"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
