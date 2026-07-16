<?php

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../config/auth.php";

header("Content-Type: application/json");


$user_id = checkAuth();


if (
    !isset($_POST["name"]) &&
    !isset($_POST["phone"]) &&
    !isset($_POST["email"])
) {

    echo json_encode([
        "success" => false,
        "message" => "No data to update"
    ]);

    exit;
}


try {

    $fields = [];
    $values = [];


    if (isset($_POST["name"])) {
        $fields[] = "name = ?";
        $values[] = $_POST["name"];
    }


    if (isset($_POST["phone"])) {
        $fields[] = "phone = ?";
        $values[] = $_POST["phone"];
    }


    if (isset($_POST["email"])) {
        $fields[] = "email = ?";
        $values[] = $_POST["email"];
    }


    $values[] = $user_id;


    $sql = "UPDATE users SET "
        . implode(", ", $fields)
        . " WHERE id = ?";


    $stmt = $db->prepare($sql);

    $stmt->execute($values);


    echo json_encode([

        "success" => true,
        "message" => "Profile updated",
        "data" => [
            "user_id" => $user_id
        ]

    ]);


} catch (Exception $e) {


    if (strpos($e->getMessage(), "UNIQUE constraint failed") !== false) {

        echo json_encode([
            "success" => false,
            "message" => "Phone or email already exists"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => $e->getMessage()
        ]);

    }

}

?>
