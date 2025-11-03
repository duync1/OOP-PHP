<?php

require_once 'Vehicle.php';
require_once 'Car.php';
require_once 'Bike.php';

$vehicle = new Vehicle();
$vehicle->start(); // Output: Vehicle started
echo "<br>";
$car = new Car();
$car->start(); // Output: Car started
echo "<br>";
$car->move(); // Output: Car is moving
echo "<br>";
$bike = new Bike();
$bike->start(); // Output: Bike started
echo "<br>";
$bike->move(); // Output: Bike is moving