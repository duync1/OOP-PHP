<?php
require_once 'Vehicle.php';
require_once 'Movable.php';

class Car extends Vehicle implements Movable {
    public function start(){
        echo "Car started";
    }

    public function move(){
        echo "Car is moving";
    }
}