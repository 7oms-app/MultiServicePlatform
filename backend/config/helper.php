<?php


function clean($value)
{
    return htmlspecialchars(
        trim($value),
        ENT_QUOTES,
        'UTF-8'
    );
}



function post($key, $default = null)
{
    return isset($_POST[$key])
        ? clean($_POST[$key])
        : $default;
}



function get($key, $default = null)
{
    return isset($_GET[$key])
        ? clean($_GET[$key])
        : $default;
}



function jsonInput()
{
    $input = json_decode(
        file_get_contents("php://input"),
        true
    );

    return is_array($input)
        ? $input
        : [];
}



function generateToken($length = 64)
{
    return bin2hex(
        random_bytes($length / 2)
    );
}



function currentDate()
{
    return date("Y-m-d H:i:s");
}



function isEmail($email)
{
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    );
}



function getBearerToken()
{

    // دعم الاختبار عبر CLI

    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {

        if (preg_match(
            '/Bearer\s(\S+)/',
            $_SERVER['HTTP_AUTHORIZATION'],
            $matches
        )) {

            return $matches[1];

        }

    }



    // دعم السيرفر الحقيقي

    if (function_exists('getallheaders')) {

        $headers = getallheaders();


        if (isset($headers['Authorization'])) {

            if (preg_match(
                '/Bearer\s(\S+)/',
                $headers['Authorization'],
                $matches
            )) {

                return $matches[1];

            }

        }

    }


    return null;

}
