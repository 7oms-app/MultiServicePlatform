<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../config/auth.php";

header("Content-Type: application/json");


$user_id = checkAuth();


if (
    !isset($_POST["category_id"]) ||
    !isset($_POST["name"]) ||
    !isset($_POST["description"]) ||
    !isset($_POST["price"]) ||
    !isset($_POST["duration"])
) {

    echo json_encode([
        "success" => false,
        "message" => "Missing data"
    ]);

    exit;
}


// التأكد أن المستخدم مقدم خدمة

$stmt = $db->prepare(
    "SELECT id FROM providers WHERE user_id = ?"
);

$stmt->execute([$user_id]);

$provider = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$provider) {

    echo json_encode([
        "success" => false,
        "message" => "Provider account required"
    ]);

    exit;
}


$provider_id = $provider["id"];



try {


    $stmt = $db->prepare(
        "INSERT INTO services
        (
            category_id,
            provider_id,
            name,
            description,
            price,
            duration
        )
        VALUES
        (?, ?, ?, ?, ?, ?)"
    );


    $stmt->execute([

        $_POST["category_id"],
        $provider_id,
        $_POST["name"],
        $_POST["description"],
        $_POST["price"],
        $_POST["duration"]

    ]);


    echo json_encode([

        "success" => true,
        "message" => "Service added",
        "data" => [
            "service_id" => $db->lastInsertId()
        ]

    ]);



} catch(Exception $e) {


    echo json_encode([

        "success" => false,
        "message" => $e->getMessage()

    ]);

}

?>
