<?php
require_once 'Vehicle.php';
require_once 'Movable.php';

class Bike extends Vehicle implements Movable {
    public function start(){
        echo "Bike started";
    }

    public function move(){
        echo "Bike is moving";
    }
}