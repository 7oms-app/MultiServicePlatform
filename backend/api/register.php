<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $input = jsonInput();

    $name = $input['name'] ?? post('name');
    $email = $input['email'] ?? post('email');
    $phone = $input['phone'] ?? post('phone');
    $password = $input['password'] ?? post('password');


    if (!$name || !$password) {

        errorResponse("Name and password are required");

    }


    $check = $db->prepare(
        "
        SELECT id
        FROM users
        WHERE email = :email
        OR phone = :phone
        LIMIT 1
        "
    );


    $check->execute([
        ":email" => $email,
        ":phone" => $phone
    ]);


    if ($check->fetch()) {

        errorResponse(
            "Email or phone already exists",
            409
        );

    }


    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    $stmt = $db->prepare(
        "
        INSERT INTO users
        (
            name,
            email,
            phone,
            password
        )
        VALUES
        (
            :name,
            :email,
            :phone,
            :password
        )
        "
    );


    $stmt->execute([

        ":name" => $name,
        ":email" => $email ?: null,
        ":phone" => $phone ?: null,
        ":password" => $hashedPassword

    ]);


    successResponse(
        [
            "id" => $db->lastInsertId(),
            "name" => $name,
            "email" => $email,
            "phone" => $phone
        ],
        "Registration successful"
    );


} catch(Exception $e) {

    errorResponse(
        $e->getMessage(),
        500
    );

}
