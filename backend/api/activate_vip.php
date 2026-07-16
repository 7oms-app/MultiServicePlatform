<?php

require "database.php";


if (
    isset($_POST["user_id"]) &&
    isset($_POST["plan"]) &&
    isset($_POST["days"])
) {


    $user_id = $_POST["user_id"];

    $plan = $_POST["plan"];

    $days = $_POST["days"];


    $start_date = date("Y-m-d H:i:s");

    $end_date = date(
        "Y-m-d H:i:s",
        strtotime("+".$days." days")
    );


    try {


        $stmt = $db->prepare(

        "INSERT INTO vip_subscriptions
        (

            user_id,

            plan,

            start_date,

            end_date

        )

        VALUES

        (?, ?, ?, ?)"

        );


        $stmt->execute([

            $user_id,

            $plan,

            $start_date,

            $end_date

        ]);



        echo json_encode([

            "status" => true,

            "message" => "VIP activated successfully",

            "end_date" => $end_date

        ]);



    } catch(Exception $e) {


        echo json_encode([

            "status" => false,

            "message" => $e->getMessage()

        ]);

    }



} else {


    echo json_encode([

        "status" => false,

        "message" => "Missing data"

    ]);

}


?>
