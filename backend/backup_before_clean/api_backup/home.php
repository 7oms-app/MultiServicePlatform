<?php

require_once __DIR__ . '/../config/bootstrap.php';


try {

    $categories = $db->query(
        "SELECT *
         FROM categories
         ORDER BY id DESC
         LIMIT 10"
    )->fetchAll();


    $providers = $db->query(
        "SELECT
            providers.id,
            users.name,
            providers.location AS city,
            providers.profession,
            providers.bio AS description
         FROM providers
         JOIN users
         ON providers.user_id = users.id
         JOIN vip_subscriptions
         ON users.id = vip_subscriptions.user_id
         WHERE vip_subscriptions.status = 1
         ORDER BY providers.id DESC
         LIMIT 10"
    )->fetchAll();


    $services = $db->query(
        "SELECT
            services.id,
            services.name AS title,
            services.description,
            services.price AS price_from,
            services.price AS price_to,
            users.name AS provider_name
         FROM services
         JOIN providers
         ON services.provider_id = providers.id
         JOIN users
         ON providers.user_id = users.id
         ORDER BY services.id DESC
         LIMIT 20"
    )->fetchAll();



    successResponse(
        [
            "categories" => $categories,
            "vip_providers" => $providers,
            "services" => $services
        ],
        "Home loaded"
    );


} catch(Exception $e) {

    errorResponse(
        $e->getMessage(),
        500
    );

}
