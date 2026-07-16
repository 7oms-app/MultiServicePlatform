<?php

require_once __DIR__ . '/../config/bootstrap.php';


function checkAdmin(){

    global $db;


    $user = checkAuth();


    $stmt=$db->prepare("
        SELECT roles.name

        FROM user_roles

        JOIN roles

        ON user_roles.role_id = roles.id

        WHERE user_roles.user_id = ?

    ");


    $stmt->execute([$user]);


    $role=$stmt->fetchColumn();


    if($role !== "admin"){

        errorResponse(
            "Admin access required",
            403
        );

    }


    return $user;

}

?>
