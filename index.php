<?php

require_once 'modelo/motor.php';
require_once 'modelo/auto.php';


$m = new Motor();
$m->Tipo = '3.0';

$m->Potencia = '130 HP';
$m->Combustible = 'nafta';


$a = new Auto();
$a->Marca = 'Toyota';
$a->Modelo = 'Ae86';
$a->Color = 'Blanco';
$a->Motor = $m;

$a->MostrarAuto();