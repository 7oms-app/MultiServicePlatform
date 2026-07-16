<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../config/auth.php";

header("Content-Type: application/json");


$user_id = checkAuth();


if (!isset($_POST["service_id"])) {

    echo json_encode([
        "success"=>false,
        "message"=>"Service ID required"
    ]);

    exit;

}


// جلب مقدم الخدمة

$stmt = $db->prepare(
    "SELECT id FROM providers WHERE user_id = ?"
);

$stmt->execute([$user_id]);

$provider = $stmt->fetch(PDO::FETCH_ASSOC);



if (!$provider) {

    echo json_encode([
        "success"=>false,
        "message"=>"Provider account required"
    ]);

    exit;

}


$provider_id = $provider["id"];



// التأكد من ملكية الخدمة

$stmt = $db->prepare(
    "SELECT id FROM services 
     WHERE id = ? AND provider_id = ?"
);

$stmt->execute([
    $_POST["service_id"],
    $provider_id
]);


if (!$stmt->fetch()) {

    echo json_encode([
        "success"=>false,
        "message"=>"Service not found"
    ]);

    exit;

}



try {


    $stmt = $db->prepare(
        "DELETE FROM services
         WHERE id = ?
         AND provider_id = ?"
    );


    $stmt->execute([

        $_POST["service_id"],
        $provider_id

    ]);



    echo json_encode([

        "success"=>true,
        "message"=>"Service deleted",
        "data"=>[
            "service_id"=>$_POST["service_id"]
        ]

    ]);



} catch(Exception $e) {


    echo json_encode([

        "success"=>false,
        "message"=>$e->getMessage()

    ]);

}


?>
