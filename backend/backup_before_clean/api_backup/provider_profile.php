<?php

require "database.php";

header("Content-Type: application/json");


try {

    require_once __DIR__.'/analytics_helper.php';

    logAnalytics($db,$user ?? null,"provider_view","provider=".$providerId);


    if (!isset($_GET["provider_id"])) {

        echo json_encode([
            "success"=>false,
            "message"=>"Provider ID required"
        ]);

        exit;
    }


    $provider_id = $_GET["provider_id"];



    // بيانات مقدم الخدمة

    $stmt = $db->prepare("

    SELECT

        p.id AS provider_id,

        u.id AS user_id,

        u.name,

        u.phone,

        p.profession,

        p.bio,

        p.location


    FROM providers p


    JOIN users u

    ON p.user_id = u.id


    WHERE p.id = ?

    ");


    $stmt->execute([$provider_id]);


    $provider = $stmt->fetch(PDO::FETCH_ASSOC);



    if (!$provider) {


        echo json_encode([

            "success"=>false,

            "message"=>"Provider not found"

        ]);

        exit;

    }



    // الخدمات

    $stmt = $db->prepare("

    SELECT

        id,

        category_id,

        name,

        description,

        price,

        duration


    FROM services


    WHERE provider_id = ?


    ORDER BY id DESC

    ");


    $stmt->execute([$provider_id]);


    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);




    // التقييمات

    $stmt = $db->prepare("

    SELECT

        r.id,

        r.rating,

r.comment,
u.name AS user_name

    FROM reviews r


    JOIN users u

    ON r.user_id = u.id


    WHERE r.provider_id = ?


    ORDER BY r.id DESC

    ");


    $stmt->execute([$provider_id]);


    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);



    // متوسط التقييم

    $stmt = $db->prepare("

    SELECT

    COALESCE(AVG(rating),0)


    FROM reviews


    WHERE provider_id = ?

    ");


    $stmt->execute([$provider_id]);


    $rating = $stmt->fetchColumn();




    echo json_encode([


        "success"=>true,


        "message"=>"Provider profile loaded",


        "data"=>[


            "provider"=>$provider,


            "rating"=>round($rating,1),


            "services"=>$services,


            "reviews"=>$reviews


        ]


    ]);



} catch(Exception $e) {


    echo json_encode([

        "success"=>false,

        "message"=>$e->getMessage()

    ]);

}


?>
