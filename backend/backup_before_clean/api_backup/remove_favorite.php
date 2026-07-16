<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $user = checkAuth();

    $provider_id = $_POST['provider_id'] ?? null;

    $stmt = $db->prepare("
        DELETE FROM favorites
        WHERE user_id = ?
        AND provider_id = ?
    ");

    $stmt->execute([
        $user,
        $provider_id
    ]);

    successResponse([], "Removed from favorites");

} catch(Exception $e) {

    errorResponse($e->getMessage(),500);

}
?>
