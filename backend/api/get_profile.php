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
        SELECT

            users.id,
            users.name,
            users.email,
            users.phone,
            users.role

        FROM tokens

        JOIN users

        ON tokens.user_id = users.id

        WHERE tokens.token = :token

        LIMIT 1
        "
    );


    $stmt->execute([
        ":token" => $token
    ]);


    $user = $stmt->fetch();


    if (!$user) {

        errorResponse(
            "Invalid token",
            401
        );

    }


    successResponse(
        [
            "user" => $user
        ],
        "Profile loaded"
    );


} catch(Exception $e) {

    errorResponse(
        $e->getMessage(),
        500
    );

}
