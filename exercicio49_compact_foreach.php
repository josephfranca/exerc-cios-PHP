<?php
 //Crie variáveis com característica de algum objeto ou animal
 //Depois crie um array com compact com estas mesmas variáveis
 //faça um loop no array e imprima os valores
 
$portas = 4;
$tetoSolar = true;
$cor = "Azul";

$arr = compact("portas","tetoSolar","cor");

 print_r($arr); //usando o print_r para verificar se funcionou

foreach ($arr as $caracteristicas => $valor){
    echo"$caracteristicas: $valor\n";
}
