<?php

class Gato extends Animal{
    public function hacersonido(){
        echo "Miau";
    }

    public function __construct(){
        parent::__construct();
        $this->nombre = "Michi";
    }

    public function presentacion(){
        echo "Hola, soy un gato llamado: " . $this->nombre . "<br>";
    }
}