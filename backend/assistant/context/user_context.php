<?php

class UserContext {


    private $user;


    public function __construct($user){

        $this->user = $user;

    }


    public function getUser(){

        return $this->user;

    }


    public function getName(){

        return $this->user["name"] ?? null;

    }


    public function getLocation(){

        return $this->user["location"] ?? null;

    }


    public function getRole(){

        return $this->user["role"] ?? "user";

    }


}

?>
