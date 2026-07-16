<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $user = checkAuth();

    $provider_id=$_POST['provider_id'] ?? null;

    $stmt=$db->prepare("
        DELETE FROM provider_followers
        WHERE user_id=?
        AND provider_id=?
    ");

    $stmt->execute([
        $user,
        $provider_id
    ]);

    successResponse([], "Unfollowed");

}catch(Exception $e){

    errorResponse($e->getMessage(),500);

}
?>
