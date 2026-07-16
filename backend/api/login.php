<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {


    $input = jsonInput();


    $email = $input['email'] ?? post('email');
    $password = $input['password'] ?? post('password');


    if (!$email || !$password) {

        errorResponse(
            "Email and password are required"
        );

    }



    $stmt = $db->prepare(
        "
        SELECT
            id,
            name,
            email,
            phone,
            password,
            role

        FROM users

        WHERE email = :email

        LIMIT 1
        "
    );


    $stmt->execute([
        ":email" => $email
    ]);


    $user = $stmt->fetch();


    if (!$user) {

        errorResponse(
            "User not found",
            404
        );

    }



    // دعم كلمات المرور القديمة والجديدة

    $passwordCorrect = false;


    if (password_verify($password, $user['password'])) {

        $passwordCorrect = true;

    } 
    elseif ($password === $user['password']) {

        $passwordCorrect = true;

    }



    if (!$passwordCorrect) {

        errorResponse(
            "Invalid password",
            401
        );

    }



    $token = generateToken();



    $insert = $db->prepare(
        "
        INSERT INTO tokens
        (
            user_id,
            token,
            expires_at
        )

        VALUES
        (
            :user_id,
            :token,
            :expires_at
        )
        "
    );


    $insert->execute([

        ":user_id" => $user['id'],

        ":token" => $token,

        ":expires_at" => date(
            "Y-m-d H:i:s",
            strtotime("+30 days")
        )

    ]);



    unset($user['password']);



    successResponse(

        [

            "user" => $user,

            "token" => $token

        ],

        "Login successful"

    );



} catch(Exception $e) {


    errorResponse(
        $e->getMessage(),
        500
    );

}
