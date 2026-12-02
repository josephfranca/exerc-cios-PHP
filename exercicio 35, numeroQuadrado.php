<?php
//Exercicio 35
//Crie uma função que receba um número
//Retorne o valor desse número ao quadrado

function numeroQuadrado($num){
    $numeroQuadrado = pow($num,2);
    return $numeroQuadrado;
}

echo numeroQuadrado(5);