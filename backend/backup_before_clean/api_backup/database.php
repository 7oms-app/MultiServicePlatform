<?php

// الاتصال بقاعدة البيانات الرئيسية للمشروع

$db_path = __DIR__ . "/../database.db";


try {


    $db = new PDO(
        "sqlite:" . $db_path
    );


    $db->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );


    $db->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );


    $db->exec(
        "PRAGMA foreign_keys = ON"
    );


} catch (PDOException $e) {


    echo json_encode([

        "status" => false,

        "message" => $e->getMessage()

    ], JSON_UNESCAPED_UNICODE);


    exit;

}

?>
