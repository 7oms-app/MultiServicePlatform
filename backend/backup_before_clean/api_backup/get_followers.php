<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $provider_id = $_GET['provider_id'] ?? null;

    if (!$provider_id) {
        errorResponse("Provider id required");
    }

    $stmt = $db->prepare("
        SELECT COUNT(*) AS followers
        FROM provider_followers
        WHERE provider_id = ?
    ");

    $stmt->execute([
        $provider_id
    ]);

    successResponse(
        [
            "followers"=>$stmt->fetch()
        ],
        "Followers loaded"
    );

} catch(Exception $e){

    errorResponse($e->getMessage(),500);

}

?>
