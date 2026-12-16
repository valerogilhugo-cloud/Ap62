<?php

class Animal{
    protected $nombre;
    public function hacersonido(){
        echo "Sonido Generico";
    }

    public function __construct(){
        $this->nombre = "Animal Generico";
    }

    public function presentacion(){
        echo "Hola, soy un " . $this->nombre;
    }
}



