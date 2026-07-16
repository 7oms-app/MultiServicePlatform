<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../config/auth.php";

header("Content-Type: application/json");


$user_id = checkAuth();


if (
    !isset($_POST["service_id"]) ||
    !isset($_POST["name"]) ||
    !isset($_POST["description"]) ||
    !isset($_POST["price"]) ||
    !isset($_POST["duration"])
) {

    echo json_encode([
        "success"=>false,
        "message"=>"Missing data"
    ]);

    exit;
}


// الحصول على مقدم الخدمة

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


// التأكد أن الخدمة تابعة لهذا المقدم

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
        "UPDATE services SET
            name = ?,
            description = ?,
            price = ?,
            duration = ?
        WHERE id = ?
        AND provider_id = ?"
    );


    $stmt->execute([

        $_POST["name"],
        $_POST["description"],
        $_POST["price"],
        $_POST["duration"],
        $_POST["service_id"],
        $provider_id

    ]);



    echo json_encode([

        "success"=>true,
        "message"=>"Service updated",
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
