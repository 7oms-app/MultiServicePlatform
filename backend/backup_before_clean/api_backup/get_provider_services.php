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

            services.id,

            services.name AS title,

            services.description,

            services.price,

            services.category_id


        FROM services


        WHERE services.provider_id = :provider_id


        ORDER BY services.id DESC
        "
    );


    $stmt->execute([

        ":provider_id" => $providerId

    ]);



    $services = $stmt->fetchAll();



    successResponse(

        [

            "services" => $services

        ],

        "Services loaded"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
