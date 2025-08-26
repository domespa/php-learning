<?php

// PRENDIAMO LE CLASSI
require_once "Models/Brand.php";
require_once "Models/Car.php";


// MARCHE
$ferrari = new Brand("Ferrari", "Italia", 1947);
$bmw = new Brand("BMW", "Germania", 1916);
$toyota = new Brand("Toyota", "Giappone", 1937);
$fiat = new Brand("Fiat", "Italia", 1899);
$ford = new Brand("Ford", "Stati Uniti", 1903);

// IL NOSTRO IPOTETICO DB
$cars = [
    new Car("488 GTB", $ferrari, 2015, "3.9L V8", "Sportiva", "Rosso", 250000),
    new Car("X5", $bmw, 2020, "3.0L", "SUV", "Nero", 65000),
    new Car("Corolla", $toyota, 2019, "1.8L", "Berlina", "Bianco", 22000),
    new Car("Panda", $fiat, 2021, "1.2L", "Citycar", "Azzurro", 15000),
    new Car("Mustang", $ford, 1967, "5.0L V8", "Sportiva", "Giallo", 45000),
    new Car("Serie 3", $bmw, 2022, "2.0L", "Berlina", "Grigio", 42000),
    new Car("Prius", $toyota, 2020, "1.8L Hybrid", "Berlina", "Verde", 28000),
];

// FUNZIONI UTILI
function getAllCars() {
    global $cars;
    return $cars;
}

// OTTIENE AUTO PER CAMRCA
function getCarsByBrand($brandName) {
    global $cars;
    $result = [];

    foreach($cars as $car) {
        if($car->brand->name === $brandName) {
            $result[] = $car;
        }
    }
    return $result;
}

?>