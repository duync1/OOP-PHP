<?php

class Car{
    private $color;
    private $brand;

    function __construct($color, $brand){
        $this->color = $color;
        $this->brand = $brand;
    }

    function drive(){
        return "The {$this->color} {$this->brand} is driving.";
    }
}