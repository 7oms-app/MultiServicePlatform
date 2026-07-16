<?php

require "database.php";


if (isset($_GET["user_id"])) {


    $user_id = $_GET["user_id"];


    try {


        $stmt = $db->prepare(

        "SELECT *

        FROM vip_subscriptions
        WHERE user_id = ?

        AND status = 'active'
        ORDER BY id DESC

        LIMIT 1"

        );


        $stmt->execute([$user_id]);


        $subscription = $stmt->fetch(PDO::FETCH_ASSOC);



        if ($subscription) {


            if (strtotime($subscription["end_date"]) > time()) {


                echo json_encode([

                    "status" => true,

                    "vip" => true,

                    "plan" => $subscription["plan"],

                    "expires" => $subscription["end_date"]

                ]);



            } else {


                echo json_encode([

                    "status" => true,

                    "vip" => false,

                    "message" => "VIP expired"

                ]);

            }



        } else {


            echo json_encode([

                "status" => true,

                "vip" => false,

                "message" => "No VIP subscription"

            ]);

        }



    } catch(Exception $e) {


        echo json_encode([

            "status" => false,

            "message" => $e->getMessage()

        ]);

    }



} else {


    echo json_encode([

        "status" => false,

        "message" => "User ID required"

    ]);

}


?>
