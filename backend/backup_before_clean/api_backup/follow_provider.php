<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $user = checkAuth();

    $provider_id = $_POST['provider_id'] ?? null;

    $stmt=$db->prepare("
        INSERT INTO provider_followers
        (user_id,provider_id)
        VALUES (?,?)
    ");

    $stmt->execute([
        $user,
        $provider_id
    ]);

    successResponse([], "Following provider");

}catch(Exception $e){

    errorResponse($e->getMessage(),500);

}
?>
