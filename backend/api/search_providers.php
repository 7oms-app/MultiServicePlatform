<?php

require "database.php";

header("Content-Type: application/json");


try {

    require_once __DIR__.'/analytics_helper.php';

    logAnalytics($db,$user ?? null,"search","keyword=".($_GET["keyword"] ?? ""));

    $search = isset($_GET["search"]) 
        ? trim($_GET["search"]) 
        : "";

    $category_id = isset($_GET["category_id"])
        ? $_GET["category_id"]
        : null;


    $query = "

    SELECT

        p.id AS provider_id,

        u.id AS user_id,

        u.name,

        u.phone,

        p.profession,

        p.bio,

        p.location,

        COUNT(DISTINCT r.id) AS reviews_count,

        COALESCE(AVG(r.rating),0) AS rating,

        COUNT(DISTINCT s.id) AS services_count


    FROM providers p


    JOIN users u
    ON p.user_id = u.id


    LEFT JOIN services s
    ON s.provider_id = p.id


    LEFT JOIN reviews r
    ON r.provider_id = p.id


    WHERE 1=1

    ";


    $params = [];


    if ($search != "") {

        $query .= "

        AND (

            u.name LIKE ?
            OR
            p.profession LIKE ?
            OR
            p.bio LIKE ?
            OR
            s.name LIKE ?

        )

        ";

        $value = "%".$search."%";

        $params[] = $value;
        $params[] = $value;
        $params[] = $value;
        $params[] = $value;

    }


    if ($category_id != null) {

        $query .= "

        AND s.category_id = ?

        ";

        $params[] = $category_id;

    }


    $query .= "

    GROUP BY p.id

    ORDER BY rating DESC

    ";


    $stmt = $db->prepare($query);

    $stmt->execute($params);


    $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);


    echo json_encode([

        "success"=>true,

        "message"=>"Providers loaded",

        "data"=>[

            "providers"=>$providers

        ]

    ]);


} catch(Exception $e) {


    echo json_encode([

        "success"=>false,

        "message"=>$e->getMessage()

    ]);

}

?>
