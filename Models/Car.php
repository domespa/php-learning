<?php

// PRENDIAMO IL BRAND PRIMA
require_once "Brand.php";

class Car 
{
    // CREO LE PROPRIETA' DELLA CLASSE CON LE VARIABILI D'ISTANZA
    public $model;
    public $brand;
    public $year;
    public $engine;
    public $category;
    public $color;
    public $price;

    // CREO IL COSTRUTTORE
    public function __construct($model, $brand, $year = null, $engine = null, $category = null, $color = null, $price)
    {
        $this->model = $model;
        $this->brand = $brand;
        $this->year = $year;
        $this->engine = $engine;
        $this->category = $category;
        $this->price = $price;
    }

    // METODO PER PRENDERE BRAND + MODEL
    public function getFullName()
    {
        return $this->brand->name . " " . $this->model;
    }

    // METODO PER CALCOLARE QUANTI ANNI HA LA MACCHINA
    public function getAge() 
    {
        if($this->year) {
            return date("Y") - $this->year;
        }
        return "Età auto non specificata";
    }

    // METODO PER OTTENERE TUTTE LE INFORMAZIONI DELLA MACCHINA
    public function getCarInfo() 
    {
        $info = "<div class='car-card'>";
        $info .= "<h3>" . $this->getFullName() . "</h3>";

        if($this->year) {
            $info .= "<p><strong>Anno:</strong> " . $this->year . " (età : " . $this->getAge() . " anni)</p>";
        }

        if ($this->engine) {
            $info .= "<p><strong>Motore:</strong> " . $this->engine . "</p>";
        }

        if ($this->category) {
            $info .= "<p><strong>Categoria:</strong> " . $this->category . "</p>";
        }

        if ($this->color) {
            $info .= "<p><strong>Colore:</strong> " . $this->color . "</p>";
        }

        if ($this->price) {
            $info .= "<p><strong>Prezzo:</strong> €" . number_format($this->price, 0, ',', '.') . "</p>";
        }

        $info .= "<p><strong>Marca:</strong> " . $this->brand->getFullInfo() . "</p>";

        $info .= "</div>";

        return $info;
    }
}



?>