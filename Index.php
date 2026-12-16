<?php
require_once 'autoload.php';

$perro = new Perro();
$gato = new Gato();
$perro->presentacion();
echo "El perro hace: ";
$perro->hacersonido(); 
echo "<br>";
$gato->presentacion();
echo "El gato hace: ";
$gato->hacersonido(); 