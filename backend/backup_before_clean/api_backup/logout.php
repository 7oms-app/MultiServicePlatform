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



    // حذف التوكن الحالي

    $stmt = $db->prepare(
        "
        DELETE FROM tokens

        WHERE token = :token
        "
    );


    $stmt->execute([

        ":token" => $token

    ]);



    successResponse(
        null,
        "Logout successful"
    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
