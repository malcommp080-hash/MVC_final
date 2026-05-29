<?php


$host = "localhost";
$usuario = "root";
$password = "";
$base_de_datos = "dav";

$ruta = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$ruta = rtrim($ruta, '/');
$BASE_URL = $ruta . '/index.php';
