<?php

require_once
__DIR__."/../services/database.php";


class ServiceMatcher {


private $db;


public function __construct(){

$database =
new Database();

$this->db =
$database->getConnection();

}



public function search($keyword){


$stmt =
$this->db->prepare(
"
SELECT *
FROM services
WHERE name LIKE ?
LIMIT 10
"
);


$stmt->execute(
[
"%".$keyword."%"
]
);



return
$stmt->fetchAll(
PDO::FETCH_ASSOC
);


}


}

?>
