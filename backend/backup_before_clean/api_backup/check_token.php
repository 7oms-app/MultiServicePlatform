<?php

require "database.php";


if (isset($_POST["token"])) {


    $token = trim($_POST["token"]);


    try {


        $stmt = $db->prepare(

            "SELECT 

                users.id,
                users.name,
                users.phone,
                users.account_type,
                users.city

            FROM tokens

            JOIN users

            ON tokens.user_id = users.id

            WHERE tokens.token = ?

            AND datetime(tokens.expires_at) > datetime('now')"

        );


        $stmt->execute([

            $token

        ]);


        $user = $stmt->fetch(PDO::FETCH_ASSOC);



        if ($user) {


            echo json_encode([

                "status" => true,

                "message" => "Token valid",

                "user" => $user

            ], JSON_UNESCAPED_UNICODE);



        } else {


            echo json_encode([

                "status" => false,

                "message" => "Invalid or expired token"

            ], JSON_UNESCAPED_UNICODE);


        }



    } catch(Exception $e) {


        echo json_encode([

            "status" => false,

            "message" => $e->getMessage()

        ], JSON_UNESCAPED_UNICODE);


    }



} else {


    echo json_encode([

        "status" => false,

        "message" => "Token missing"

    ], JSON_UNESCAPED_UNICODE);


}


?>
