<?php

require "database.php";
require "config/auth.php";

header("Content-Type: application/json");

try {

    require_once __DIR__.'/analytics_helper.php';

    logAnalytics($db,$user,"review_added","provider=".$provider_id);

    $user = checkAuth();

    if (
        !isset($_POST["provider_id"]) ||
        !isset($_POST["rating"]) ||
        !isset($_POST["comment"])
    ) {

        echo json_encode([
            "success"=>false,
            "message"=>"Missing data"
        ]);
        exit;
    }

    $provider_id = $_POST["provider_id"];
    $rating = $_POST["rating"];
    $comment = $_POST["comment"];

    if ($rating < 1 || $rating > 5) {

        echo json_encode([
            "success"=>false,
            "message"=>"Rating must be between 1 and 5"
        ]);
        exit;
    }

    $stmt = $db->prepare("
        SELECT id
        FROM providers
        WHERE id = ?
    ");

    $stmt->execute([$provider_id]);

    if (!$stmt->fetch()) {

        echo json_encode([
            "success"=>false,
            "message"=>"Provider not found"
        ]);
        exit;
    }

    $stmt = $db->prepare("
        SELECT id
        FROM reviews
        WHERE user_id = ?
        AND provider_id = ?
    ");

    $stmt->execute([
        $user,
        $provider_id
    ]);

    if ($stmt->fetch()) {

        echo json_encode([
            "success"=>false,
            "message"=>"You already reviewed this provider"
        ]);
        exit;
    }

    $stmt = $db->prepare("
        INSERT INTO reviews
        (
            user_id,
            provider_id,
            rating,
            comment
        )
        VALUES
        (?, ?, ?, ?)
    ");

    $stmt->execute([
        $user,
        $provider_id,
        $rating,
        $comment
    ]);

    echo json_encode([
        "success"=>true,
        "message"=>"Review added successfully",
        "data"=>[
            "review_id"=>$db->lastInsertId()
        ]
    ]);

} catch(Exception $e) {

    echo json_encode([
        "success"=>false,
        "message"=>$e->getMessage()
    ]);

}

?>
