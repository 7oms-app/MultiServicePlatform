<?php

header("Content-Type: application/json; charset=UTF-8");

function successResponse($data = [], $message = "Success")
{
    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => $message,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

function errorResponse($message = "Error", $code = 400)
{
    http_response_code($code);

    echo json_encode([
        "success" => false,
        "message" => $message
    ], JSON_UNESCAPED_UNICODE);

    exit;
}
