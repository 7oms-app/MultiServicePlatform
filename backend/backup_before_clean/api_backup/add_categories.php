<?php

require "database.php";


$categories = [

    [
        "name" => "خدمات المنزل",
        "icon" => "home",
        "description" => "سباكة، كهرباء، صيانة، تنظيف"
    ],

    [
        "name" => "السيارات",
        "icon" => "car",
        "description" => "ميكانيك، غسيل، قطع غيار"
    ],

    [
        "name" => "الطب والصحة",
        "icon" => "medical",
        "description" => "أطباء، صيدليات، علاج"
    ],

    [
        "name" => "التقنية",
        "icon" => "computer",
        "description" => "برمجة، تصميم، صيانة أجهزة"
    ],

    [
        "name" => "التعليم",
        "icon" => "book",
        "description" => "دروس ودورات تدريبية"
    ],

    [
        "name" => "التسوق",
        "icon" => "shop",
        "description" => "متاجر ومنتجات"
    ],

    [
        "name" => "العقارات",
        "icon" => "building",
        "description" => "بيع وتأجير العقارات"
    ]

];


$stmt = $db->prepare(

"INSERT INTO categories
(name, icon, description)
VALUES (?, ?, ?)"

);


foreach($categories as $category){

    $stmt->execute([

        $category["name"],
        $category["icon"],
        $category["description"]

    ]);

}


echo "Categories added successfully";


?>
