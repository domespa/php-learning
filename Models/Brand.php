<?php

class Brand
{
    // CREO LE PROPRIETA' DELLA CLASSE CON LE VARIABILI D'ISTANZA
    public $name;
    public $country;
    public $founded;

    // CREO IL COSTRUTTORE
    public function __construct($name, $country = null, $founded = null) //SOLO NAME OBBLIGATORIO
    {
        $this->name = $name;
        $this->country = $country;
        $this->founded = $founded;
    }

    // METODO PER PRENDERE LE INFORMAZIONI
    public function getFullInfo()
    {
        $info = $this->name;
        if($this->country) {
            $info .= " (" . $this->country;
            if($this->founded) {
                $info .= ", fondata nel" . $this->founded;
            }
            $info .= ")";
        }
        return $info;
    }
}

?>