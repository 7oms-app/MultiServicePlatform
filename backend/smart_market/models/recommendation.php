<?php

class Recommendation {

    public $service;
    public $reason;
    public $priority;


    public function __construct(
        $service,
        $reason,
        $priority
    ){

        $this->service = $service;
        $this->reason = $reason;
        $this->priority = $priority;

    }

}

?>
