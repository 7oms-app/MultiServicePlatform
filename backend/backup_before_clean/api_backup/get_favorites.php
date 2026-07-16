<?php

require_once __DIR__ . '/../config/bootstrap.php';

try {

    $user = checkAuth();

    $stmt = $db->prepare("
        SELECT
        providers.*
        FROM favorites

        JOIN providers
        ON favorites.provider_id = providers.id

        WHERE favorites.user_id = ?

        ORDER BY favorites.id DESC
    ");

    $stmt->execute([$user]);

    successResponse(
        [
            "favorites"=>$stmt->fetchAll()
        ],
        "Favorites loaded"
    );

} catch(Exception $e){

    errorResponse($e->getMessage(),500);

}
?>
