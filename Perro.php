<?php

class Perro extends Animal{
    public function hacersonido(){
        echo "Guau";
    }

    public function __construct(){
        parent::__construct();
        $this->nombre = "Juan";
    }

    public function presentacion(){
        echo "Hola, soy un perro llamado: " . $this->nombre . "<br>";
    }
}
