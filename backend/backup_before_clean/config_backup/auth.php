<?php

require_once __DIR__ . "/../api/database.php";


function getToken()
{

    // Web server
    if (function_exists("getallheaders")) {

        $headers = getallheaders();

        if (isset($headers["Authorization"])) {

            $auth = $headers["Authorization"];

            if (strpos($auth, "Bearer ") === 0) {
                return trim(substr($auth, 7));
            }
        }
    }


    // CLI / Termux
    if (isset($_SERVER["HTTP_AUTHORIZATION"])) {

        $auth = $_SERVER["HTTP_AUTHORIZATION"];

        if (strpos($auth, "Bearer ") === 0) {
            return trim(substr($auth, 7));
        }
    }


    return null;
}



function checkAuth()
{

    global $db;


    $token = getToken();


    if (!$token) {

        echo json_encode([
            "success"=>false,
            "message"=>"Token required"
        ]);

        exit;
    }



    $stmt = $db->prepare(
        "SELECT user_id FROM tokens WHERE token = ?"
    );


    $stmt->execute([$token]);


    $user = $stmt->fetch(PDO::FETCH_ASSOC);



    if (!$user) {

        echo json_encode([
            "success"=>false,
            "message"=>"Invalid token"
        ]);

        exit;
    }


    return $user["user_id"];

}

?>
