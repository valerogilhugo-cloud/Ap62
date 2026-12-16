<?php

spl_autoload_register(function ($clase) {
 require __DIR__ . "/$clase.php";
});